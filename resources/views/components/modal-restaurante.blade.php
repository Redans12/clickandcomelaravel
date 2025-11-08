<div x-data="{ open: false, restaurante: {} }"
     x-on:open-modal.window="open = true; restaurante = $event.detail"
     x-show="open"
     x-transition
     class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
>
    <div class="bg-white rounded-lg shadow-lg p-6 w-96">
        <button @click="open = false" class="absolute top-2 right-3 text-gray-400 hover:text-gray-600">✕</button>

        <img :src="restaurante.imagen" alt="Imagen del restaurante" class="w-full h-48 object-cover rounded-md mb-4">

        <h2 class="text-2xl font-bold text-gray-800 mb-2" x-text="restaurante.nombre"></h2>
        <p class="text-gray-600" x-text="restaurante.tipo"></p>
        <p class="text-gray-600" x-text="restaurante.rango"></p>
        <p class="text-gray-600 mb-2" x-text="restaurante.ciudad"></p>

        <!-- 🆕 Agregamos los nuevos campos -->
        <p class="text-gray-700 font-semibold mt-2">Dirección:</p>
        <p class="text-gray-600 mb-2" x-text="restaurante.direccion"></p>

        <p class="text-gray-700 font-semibold mt-2">Descripción:</p>
        <p class="text-gray-600" x-text="restaurante.descripcion"></p>
    </div>
</div>

<!-- Script para abrir/cerrar -->
<script>
    const modal = document.getElementById('modal-restaurante');
    const modalTitulo = modal.querySelector('.modal-nombre');
    const modalInfo = modal.querySelector('.modal-info');
    const modalImg = modal.querySelector('.modal-img');

    // Abrir modal con datos
    window.addEventListener('open-modal', (e) => {
        if (!modal) return;
        const data = e.detail;
        console.log('✅ Datos recibidos:', data);

        // Mostrar información
        if (data) {
            modalTitulo.textContent = data.nombre || 'Restaurante';
            modalInfo.textContent = `${data.tipo} · ${data.rango} · ${data.ciudad}`;
            modalImg.src = data.imagen || '';
        }

        modal.classList.remove('hidden');
    });

    // Cerrar modal
    document.addEventListener('click', (e) => {
        if (
            e.target.id === 'modal-restaurante' ||
            e.target.id === 'cerrarModal' ||
            e.target.id === 'cerrarModalBtn'
        ) {
            modal.classList.add('hidden');
        }
    });
</script>


<!-- Animación opcional -->
<style>
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
.animate-fadeIn {
    animation: fadeIn 0.2s ease-out;
}
</style>
