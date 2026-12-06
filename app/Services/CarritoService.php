<?php

namespace App\Services;

use App\Exceptions\CarritoException;
use App\Models\Carrito;
use App\Models\Carrito_Items;
use App\Models\Curso;
use App\Models\Matricula;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CarritoService
{
    public function __construct(private CuponService $cupones)
    {
    }
    
    /** Carrito abierto del usuario (el más reciente sin orden). Con $crear, lo crea si no existe. */
    public function carritoAbierto(User $usuario, bool $crear = false): ?Carrito
    {
        $carrito = Carrito::where('user_id', $usuario->id)->first();

        if (! $carrito && $crear) {
            $carrito = Carrito::createOrFirst(['user_id' => $usuario->id]);
        }

        return $carrito;
    }

    /**
     * Cursos que el usuario ya tiene (matrícula activa o finalizada).
     *
     * @param  array<int>|null  $cursoIds  Limita la consulta a estos cursos.
     * @return array<int, string>  curso_id => 'activo' | 'finalizado'
     */
    public function cursosAdquiridos(User $usuario, ?array $cursoIds = null): array
    {
        return Matricula::adquiridas()
            ->where('user_id', $usuario->id)
            ->when($cursoIds !== null, fn ($q) => $q->whereIn('curso_id', $cursoIds))
            ->pluck('estado', 'curso_id')
            ->all();
    }

    public function estadoMatricula(User $usuario, int $cursoId): ?string
    {
        return $this->cursosAdquiridos($usuario, [$cursoId])[$cursoId] ?? null;
    }

    /** @return array<int> ids de los cursos que están en el carrito abierto */
    public function idsCursosEnCarrito(User $usuario): array
    {
        return Carrito_Items::query()
            ->whereHas('carrito', fn ($q) => $q->where('user_id', $usuario->id))
            ->pluck('curso_id')
            ->all();
    }

    public function estaEnCarrito(User $usuario, int $cursoId): bool
    {
        return in_array($cursoId, $this->idsCursosEnCarrito($usuario), true);
    }

    public function cantidadItems(User $usuario): int
    {
        return Carrito_Items::query()
            ->whereHas('carrito', fn ($q) => $q->where('user_id', $usuario->id))
            ->count();
    }

    /**
     * Totales de compra. Los precios de los cursos NO incluyen ISV: el 15% se suma sobre el importe gravado.
     * Es la única fórmula de totales: el checkout la muestra y la creación de la orden debe reutilizarla.
     *
     * @param  iterable<Carrito_Items>  $items
     * @return array{cantidad:int, subtotal:float, descuento:float, gravado_15:float, isv_15:float, total:float}
     */
    public function resumen(iterable $items, float $descuento = 0.0): array
    {
        $items = collect($items);

        $subtotal = round((float) $items->sum('precio_unitario'), 2);
        $descuento = min(round(max(0, $descuento), 2), $subtotal);
        $gravado = round($subtotal - $descuento, 2);
        $isv = round($gravado * FacturacionService::TASA_ISV / 100, 2);

        return [
            'cantidad' => $items->count(),
            'subtotal' => $subtotal,
            'descuento' => $descuento,
            'gravado_15' => $gravado,
            'isv_15' => $isv,
            'total' => round($gravado + $isv, 2),
        ];
    }

    public function resumenDelCarrito(Carrito $carrito): array
    {
        $carrito->loadMissing('items');

        $subtotal = round((float) $carrito->items->sum('precio_unitario'), 2);
        $cupon = $this->cupones->evaluar($carrito, $subtotal);

        return $this->resumen($carrito->items, $cupon['descuento']) + [
            'cupon' => $cupon['cupon'],
            'aviso' => $cupon['aviso'],
        ];
    }

    /**
     * Agrega un curso al carrito. Si ya estaba, devuelve el ítem existente (wasRecentlyCreated = false).
     *
     * @throws CarritoException si el curso no está publicado o el usuario ya lo tiene.
     */
    public function agregar(User $usuario, Curso $curso): Carrito_Items
    {
        $publicado = Curso::whereKey($curso->id)
            ->whereNotNull('fecha_publicacion')
            ->where('fecha_publicacion', '<=', now())
            ->exists();

        if (! $publicado) {
            throw new CarritoException('Este curso no está disponible para la compra.');
        }

        $estado = $this->estadoMatricula($usuario, $curso->id);

        if ($estado === 'finalizado') {
            throw new CarritoException('Ya completaste este curso, no necesitas comprarlo de nuevo.');
        }

        if ($estado === 'activo') {
            throw new CarritoException('Ya estás matriculado en este curso. Lo encuentras en Mis cursos.');
        }

        return DB::transaction(function () use ($usuario, $curso) {
            $carrito = $this->carritoAbierto($usuario, true);

            return Carrito_Items::firstOrCreate(
                ['carrito_id' => $carrito->id, 'curso_id' => $curso->id],
                ['precio_unitario' => (float) $curso->precio]
            );
        });
    }

    /**
     * Deja el carrito consistente antes de mostrarlo o de cobrar:
     * saca los cursos que el usuario ya tiene y actualiza precios cambiados.
     *
     * @return Collection<int, string> títulos de los cursos que se quitaron
     */
    public function sincronizar(Carrito $carrito): Collection
    {
        $items = $carrito->items()->with('curso')->get();

        $adquiridos = $this->cursosAdquiridos($carrito->user, $items->pluck('curso_id')->all());

        // Cursos ya adquiridos o que dejaron de existir.
        $quitar = $items->filter(fn ($i) => ! $i->curso || isset($adquiridos[$i->curso_id]));

        if ($quitar->isNotEmpty()) {
            Carrito_Items::whereIn('id', $quitar->pluck('id'))->delete();
        }

        // El precio que se muestra es siempre el vigente del curso.
        $items->diff($quitar)->each(function ($item) {
            if ((float) $item->precio_unitario !== (float) $item->curso->precio) {
                $item->update(['precio_unitario' => (float) $item->curso->precio]);
            }
        });

        return $quitar
            ->filter(fn ($i) => $i->curso)
            ->map(fn ($i) => $i->curso->titulo)
            ->values();
    }
}
