<?php
/**
 * Vista Principal del Módulo de Préstamos
 * 
 * Presenta una tabla de datos (Data Grid) con el historial y estado 
 * de todas las solicitudes y préstamos activos.
 */
require_once 'views/layout/header.php'; 
?>

<!-- Cabecera del Módulo y Acciones Principales -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
    <div>
        <h3 class="text-xl font-bold text-gray-800">Historial de Préstamos</h3>
        <p class="text-sm text-gray-500">Administra las solicitudes, entregas y devoluciones de equipos.</p>
    </div>
    
    <!-- Botón de Acción Principal que llama al JavaScript -->
    <button onclick="toggleModal('modalNuevaSolicitud')" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg shadow-sm flex items-center gap-2 transition-colors">
        <i class="ti ti-plus"></i> Nueva Solicitud
    </button>
</div>

<!-- Tabla de Datos (Data Grid) -->
<div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden mb-6">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Equipo</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Solicitante</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#1024</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">Cámara Canon EOS</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Angie (Estudiante)</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Activo</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- ==========================================
     MODAL: NUEVA SOLICITUD DE PRÉSTAMO
     (Aquí es donde el JS busca el ID 'modalNuevaSolicitud')
     ========================================== -->
<div id="modalNuevaSolicitud" class="hidden fixed inset-0 z-50 overflow-y-auto bg-gray-900 bg-opacity-50 flex items-center justify-center backdrop-blur-sm transition-all">
    
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4 overflow-hidden">
        
        <!-- Cabecera del Modal -->
        <div class="flex justify-between items-center bg-gray-50 border-b border-gray-200 px-6 py-4">
            <h3 class="text-lg font-bold text-gray-800">Registrar Solicitud</h3>
            <!-- Botón para cerrar el modal -->
            <button onclick="toggleModal('modalNuevaSolicitud')" class="text-gray-400 hover:text-red-500 transition-colors">
                <i class="ti ti-x text-xl"></i>
            </button>
        </div>

        <!-- Cuerpo del Formulario -->
        <form id="formSolicitud" class="p-6">
            
            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-700 mb-2">Seleccionar Equipo</label>
                <select class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    <option value="" disabled selected>Elige un equipo disponible...</option>
                    <option value="1">Laptop Dell XPS 15 (INV-001)</option>
                    <option value="2">Cámara Sony Alpha (INV-012)</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">Motivo del Préstamo</label>
                <textarea rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" placeholder="Ej: Proyecto de titulación..."></textarea>
            </div>

            <!-- Pie del Modal (Acciones) -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="toggleModal('modalNuevaSolicitud')" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Cancelar
                </button>
                <button type="button" onclick="mostrarAlerta('success', 'Solicitud enviada correctamente al administrador.'); toggleModal('modalNuevaSolicitud');" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2">
                    <i class="ti ti-send"></i> Enviar Solicitud
                </button>
            </div>
        </form>
    </div>
</div>

<?php 
// El pie de página siempre debe ir al final
require_once 'views/layout/footer.php'; 
?>