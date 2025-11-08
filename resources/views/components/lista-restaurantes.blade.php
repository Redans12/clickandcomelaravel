@props([
    'restaurantes' => []
])

<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">

    @foreach($restaurantes as $restaurante)
        <x-restaurante-card
            :imagen="asset($restaurante->imagen_url)"
            :nombre="$restaurante->nombre"
            :tipoComida="$restaurante->tipo_comida"
            :precio="$restaurante->rango_precio"
            :ciudad="$restaurante->ciudad"
            :horarios="['11:00 AM', '11:15 AM']"
        />
    @endforeach

</div>
