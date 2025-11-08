@props([
    'imagen',
    'nombre',
    'tipoComida' => 'N/A',
    'precio' => '$$',
    'ciudad' => 'N/A',
    'horarios' => []
])

<div class="bg-white rounded-lg shadow-md overflow-hidden group">

    <div class="relative h-48 bg-cover bg-center" style="background-image: url('{{ $imagen }}')">

        <x-boton-like />

    </div>

    <div class="p-4">
        <h3 class="text-lg font-bold text-gray-900 truncate">{{ $nombre }}</h3>

        <div class="flex items-center mt-1 space-x-2 text-sm text-gray-600">
            <span>{{ $tipoComida }}</span>
            <span>·</span>
            <span>{{ $precio }}</span>
            <span>·</span>
            <span>{{ $ciudad }}</span>
        </div>

        <x-horarios :horarios="$horarios" color="blue" />
    </div>
</div>
