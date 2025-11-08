<div
    id="modal-restaurante"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
>
    <!-- Contenido del modal -->
    <div
        class="bg-white rounded-2xl shadow-lg p-6 w-11/12 max-w-md relative animate-fadeIn"
    >
        <!-- Botón para cerrar -->
        <button
            id="cerrarModal"
            class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-2xl leading-none"
        >
            &times;
        </button>

        <!-- Contenido dinámico -->
        <h2 class="text-xl font-bold mb-4 text-gray-800">Detalles del restaurante</h2>
        <p class="text-gray-600 mb-4">
            Aquí puedes mostrar la información del restaurante seleccionado, su descripción,
            horarios, calificación, etc.
        </p>

        <div class="flex justify-end">
            <button
                id="cerrarModalBtn"
                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition"
            >
                Cerrar
            </button>
        </div>
    </div>
</div>

<!-- Script para abrir/cerrar -->
<script>
    // Abrir modal al recibir el evento global
    window.addEventListener('open-modal', () => {
        const modal = document.getElementById('modal-restaurante');
        if (modal) {
            console.log('✅ Modal abierto');
            modal.classList.remove('hidden');
        } else {
            console.error('❌ No se encontró el modal');
        }
    });

    // Cerrar modal al hacer clic fuera o en botón de cerrar
    document.addEventListener('click', (e) => {
        if (
            e.target.id === 'modal-restaurante' ||
            e.target.id === 'cerrarModal' ||
            e.target.id === 'cerrarModalBtn'
        ) {
            const modal = document.getElementById('modal-restaurante');
            if (modal) {
                console.log('❎ Modal cerrado');
                modal.classList.add('hidden');
            }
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
