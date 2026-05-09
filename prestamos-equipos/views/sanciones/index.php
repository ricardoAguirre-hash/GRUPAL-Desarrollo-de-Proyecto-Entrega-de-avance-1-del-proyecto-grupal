<?php
/**
 * Vista de Control de Sanciones
 * 
 * Despliega el registro de bloqueos aplicados a usuarios por infracciones
 * (retrasos, daños, pérdidas).
 */
require_once 'views/layout/header.php'; 
?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h3 class="text-xl font-bold text-gray-800">Registro de Infracciones</h3>
        <p class="text-sm text-gray-500">Usuarios inhabilitados para solicitar nuevos equipos.</p>
    </div>
</div>

<div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-red-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-red-800 uppercase tracking-wider">Usuario Sancionado</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-red-800 uppercase tracking-wider">Motivo</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-red-800 uppercase tracking-wider">Periodo de Bloqueo</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-red-800 uppercase tracking-wider">Estado</th>
                    <th scope="col" class="relative px-6 py-3"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">John (Estudiante)</div>
                        <div class="text-sm text-gray-500">john.doe@ug.edu.ec</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">Devolución con Retraso</div>
                        <div class="text-xs text-gray-500">Préstamo #1015 (3 días tarde)</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">Desde: 05 May 2026</div>
                        <div class="text-sm font-medium text-red-600">Hasta: 11 May 2026</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                            Activa
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <button class="text-gray-600 hover:text-green-600 font-medium border border-gray-300 rounded px-3 py-1 hover:border-green-600 transition" title="Levantar sanción manualmente">
                            Absolver
                        </button>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>
</div>

<?php require_once 'views/layout/footer.php'; ?>