<div class="grid grid-cols-12 items-center gap-3 px-4 py-3 border-b border-gray-800 hover:bg-white/5 transition group cursor-pointer">
    
    <!-- Miniatura + Título (Izquierda) -->
    <div class="col-span-6 flex items-center gap-3">
        <div class="w-10 h-8 rounded overflow-hidden flex-shrink-0 relative bg-gray-800">
            <img src="{{ $imagen }}" alt="{{ $titulo }}" class="w-full h-full object-cover">
            <!-- Play sutil -->
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                <i class="bi bi-play-fill text-white text-xs"></i>
            </div>
        </div>
        <div class="min-w-0">
            <h4 class="text-gray-200 text-xs font-semibold leading-tight truncate group-hover:text-amber-400 transition-colors">{{ $titulo }}</h4>
        </div>
    </div>

    <!-- Progreso / Estado (Centro) -->
    <div class="col-span-3 text-gray-400 text-[11px]">
        {{ $progreso }}
    </div>

    <!-- Precio/Botón de acción (Derecha, como en la tabla) -->
    <div class="col-span-3 flex items-center justify-end gap-2">
        <span class="text-emerald-400 text-xs font-bold">Ver</span>
        <div class="w-7 h-7 rounded-full bg-amber-500/20 flex items-center justify-center group-hover:bg-amber-500/40 transition border border-amber-500/30">
            <i class="bi bi-play-fill text-amber-400 text-sm ml-0.5"></i>
        </div>
    </div>
</div>