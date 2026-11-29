<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recurso extends Model
{
    use HasFactory;

    protected $table = 'recursos';

    // Cómo se presenta cada formato al estudiante (etiqueta, ícono y clases CSS de la vista)
    public const FORMATOS = [
        'pdf' => ['etiqueta' => 'PDF', 'icono' => 'file-earmark-pdf', 'clase' => 'pdf-icon', 'badge' => 'badge-pdf'],
        'documento' => ['etiqueta' => 'Documento', 'icono' => 'file-earmark-text', 'clase' => 'document-icon', 'badge' => 'badge-document'],
        'video' => ['etiqueta' => 'Video', 'icono' => 'play-circle', 'clase' => 'video-icon', 'badge' => 'badge-video'],
        'enlace' => ['etiqueta' => 'Enlace', 'icono' => 'link-45deg', 'clase' => 'link-icon', 'badge' => 'badge-link'],
        'ejercicio' => ['etiqueta' => 'Ejercicio', 'icono' => 'code-slash', 'clase' => 'exercise-icon', 'badge' => 'badge-exercise'],
    ];

    protected $fillable = [
        'curso_id',
        'leccion_id',
        'titulo',
        'descripcion',
        'tipo',
        'formato',
        'nombre_original',
        'nombre_almacenado',
        'extension',
        'mime_type',
        'tamano_bytes',
        'ruta',
        'url',
        'duracion_min',
        'subido_por',
    ];

    protected function casts(): array
    {
        return [
            'tamano_bytes' => 'integer',
            'duracion_min' => 'integer',
        ];
    }

    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class, 'curso_id');
    }

    public function leccion(): BelongsTo
    {
        return $this->belongsTo(Leccion::class, 'leccion_id');
    }

    public function autor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'subido_por');
    }

    // Solo se acepta http o https (evita enlaces tipo "javascript:" guardados por error o mala fe)
    protected function urlSegura(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->url) {
                return null;
            }

            $esquema = strtolower((string) parse_url($this->url, PHP_URL_SCHEME));

            return in_array($esquema, ['http', 'https'], true) ? $this->url : null;
        });
    }

    protected function tamanoLegible(): Attribute
    {
        return Attribute::get(function () {
            $bytes = (int) $this->tamano_bytes;

            return match (true) {
                $bytes >= 1048576 => round($bytes / 1048576, 1) . ' MB',
                $bytes >= 1024 => round($bytes / 1024) . ' KB',
                default => $bytes . ' B',
            };
        });
    }
}
