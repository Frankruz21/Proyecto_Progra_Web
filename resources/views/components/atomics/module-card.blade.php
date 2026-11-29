<div class="relative w-full bg-[#1e1e2d] border border-gray-700 rounded-xl overflow-hidden group cursor-pointer hover:border-red-500 transition-colors duration-300">
    
    <!-- Contenedor Flex: Imagen + Texto -->
    <div class="flex items-center p-3 gap-4">
        
        <!-- Imagen (Miniatura izquierda) -->
        <div class="relative w-16 h-16 rounded-lg overflow-hidden flex-shrink-0">
            <img src="{{ $imagen }}" alt="{{ $titulo }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            <!-- Play flotante -->
            <div class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity">
                <i class="bi bi-play-fill text-white text-xl"></i>
            </div>
        </div>

        <!-- Título y Flecha (Lista desplegable) -->
        <div class="flex-1 min-w-0">
            <h3 class="text-white font-bold text-sm leading-tight truncate">{{ $titulo }}</h3>
            <!-- Indicador visual de desplegable -->
            <span class="text-xs text-gray-400 flex items-center gap-1 mt-1">
                <i class="bi bi-chevron-down text-[10px]"></i> Ver lecciones
            </span>
        </div>

    </div>
</div>