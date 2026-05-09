<?php
/**
 * Vista del Panel de Control (Dashboard)
 *
 * Interfaz de resumen gerencial. Presenta tarjetas con KPIs (Key Performance Indicators)
 * relacionados con el inventario de los laboratorios y el flujo de los préstamos.
 * Incluye representación gráfica de estadísticas utilizando Chart.js.
 *
 * @package PrestamosEquipos\Views\Reportes
 */

// Se define el título semántico para esta vista antes de cargar el layout
$pageTitle = "Dashboard General";
require_once 'views/layout/header.php'; 
?>

<!-- 
  Sección 1: Tarjetas de Indicadores Clave (KPIs)
  Utiliza un sistema de grillas CSS (CSS Grid) para asegurar responsividad:
  1 columna en móviles, 2 en tablets, 4 en pantallas grandes.
-->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <!-- KPI: Total de Equipos -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4 transition-transform hover:-translate-y-1 duration-300">
        <div class="w-14 h-14 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-2xl">
            <i class="ti ti-devices"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Equipos Totales</p>
            <h3 class="text-2xl font-bold text-gray-800">142</h3>
        </div>
    </div>

    <!-- KPI: Préstamos Activos -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4 transition-transform hover:-translate-y-1 duration-300">
        <div class="w-14 h-14 rounded-lg bg-green-50 text-green-600 flex items-center justify-center text-2xl">
            <i class="ti ti-calendar-check"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Préstamos Activos</p>
            <h3 class="text-2xl font-bold text-gray-800">28</h3>
        </div>
    </div>

    <!-- KPI: Equipos en Mantenimiento -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4 transition-transform hover:-translate-y-1 duration-300">
        <div class="w-14 h-14 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-2xl">
            <i class="ti ti-tool"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">En Mantenimiento</p>
            <h3 class="text-2xl font-bold text-gray-800">5</h3>
        </div>
    </div>

    <!-- KPI: Sanciones por Retraso/Daño -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center gap-4 transition-transform hover:-translate-y-1 duration-300">
        <div class="w-14 h-14 rounded-lg bg-red-50 text-red-600 flex items-center justify-center text-2xl">
            <i class="ti ti-alert-triangle"></i>
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Sanciones Activas</p>
            <h3 class="text-2xl font-bold text-gray-800">12</h3>
        </div>
    </div>
</div>

<!-- 
  Sección 2: Visualización de Datos y Actividad Reciente
  Divide la pantalla en 3 fracciones lógicas para pantallas grandes.
-->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Contenedor del Gráfico Estadístico (Ocupa 2/3 del espacio) -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Demanda Histórica por Categoría</h3>
        <div class="relative h-72 w-full">
            <!-- El lienzo (canvas) donde Chart.js renderizará el gráfico -->
            <canvas id="prestamosChart"></canvas>
        </div>
    </div>

    <!-- Contenedor de Flujo de Trabajo (Últimas Solicitudes) -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Últimas Solicitudes</h3>
        
        <div class="space-y-4">
            <!-- Fila de Solicitud: Estado Pendiente -->
            <div class="flex items-center justify-between pb-3 border-b border-gray-50">
                <div>
                    <p class="text-sm font-medium text-gray-800">Proyector Epson X10</p>
                    <p class="text-xs text-gray-500">Solicitante: Docente C.S.</p>
                </div>
                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs font-medium border border-yellow-200">
                    Pendiente
                </span>
            </div>
            
            <!-- Fila de Solicitud: Estado Aprobado -->
            <div class="flex items-center justify-between pb-3 border-b border-gray-50">
                <div>
                    <p class="text-sm font-medium text-gray-800">Laptop Dell Latitude</p>
                    <p class="text-xs text-gray-500">Solicitante: Estudiante Ing.</p>
                </div>
                <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-medium border border-green-200">
                    Aprobado
                </span>
            </div>

            <!-- Fila de Solicitud: Estado Activo (Entregado) -->
            <div class="flex items-center justify-between pb-3 border-b border-gray-50">
                <div>
                    <p class="text-sm font-medium text-gray-800">Cámara Canon EOS Rebel</p>
                    <p class="text-xs text-gray-500">Solicitante: Estudiante Diseño</p>
                </div>
                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs font-medium border border-blue-200">
                    Activo
                </span>
            </div>
        </div>
        
        <!-- Llamada a la acción (CTA) para redirigir al módulo completo -->
        <a href="index.php?action=prestamos" class="block mt-4 w-full text-center text-sm text-blue-600 hover:text-blue-800 font-medium transition-colors">
            Gestionar todas las solicitudes &rarr;
        </a>
    </div>
</div>

<!-- 
  Lógica de inicialización para Chart.js
  Se aisla dentro de un bloque script para este módulo en específico.
-->
<script>
    /**
     * Inicializa el gráfico de barras cuando el DOM está completamente cargado.
     * Muestra la distribución de equipos prestados agrupados por su categoría.
     */
    document.addEventListener("DOMContentLoaded", () => {
        const chartContext = document.getElementById('prestamosChart').getContext('2d');
        
        new Chart(chartContext, {
            type: 'bar',
            data: {
                labels: ['Laptops', 'Proyectores', 'Cámaras', 'Tablets', 'Cables HDMI'],
                datasets: [{
                    label: 'Préstamos procesados (Mes actual)',
                    data: [45, 30, 15, 22, 10], // Data de prueba temporal (Mock Data)
                    backgroundColor: 'rgba(37, 99, 235, 0.85)', // Tailwind Blue-600 con opacidad
                    hoverBackgroundColor: 'rgba(29, 78, 216, 1)', // Tailwind Blue-700
                    borderRadius: 6,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)', // Tooltips oscuros
                        titleFont: { size: 13 },
                        bodyFont: { size: 14 }
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        grid: { borderDash: [4, 4] } // Líneas punteadas elegantes
                    },
                    x: {
                        grid: { display: false } // Oculta guías verticales para mayor limpieza visual
                    }
                }
            }
        });
    });
</script>

<?php 
// Requerimos el cierre estructural del layout
require_once 'views/layout/footer.php'; 
?>