/**
 * AppSalon - Dashboard Charts
 * Gráficas con Chart.js para el panel de administración
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Verificar que Chart.js está cargado
    if (typeof Chart === 'undefined') {
        console.error('Chart.js no está cargado');
        return;
    }

    // Verificar que los datos estén disponibles
    if (typeof dashboardData === 'undefined') {
        console.error('dashboardData no está definido');
        return;
    }

    // Configuración global de Chart.js
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.font.size = 12;
    Chart.defaults.color = '#64748b';

    // Nombres de meses en español
    const MONTHS = [
        '', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
    ];

    // Paleta de colores
    const COLORS = {
        primary: '#6366f1',
        primaryLight: 'rgba(99, 102, 241, 0.1)',
        secondary: '#8b5cf6',
        success: '#10b981',
        danger: '#ef4444',
        warning: '#f59e0b',
        info: '#3b82f6',
        gray: '#94a3b8'
    };

    // ===== Gráfica de Ingresos Mensuales =====
    const revenueChartEl = document.getElementById('revenueChart');
    if (revenueChartEl) {
        const revenueData = dashboardData.revenueByMonth;
        
        // Preparar datos para todos los meses
        const allMonths = [];
        const allRevenue = [];
        const allCitas = [];
        
        for (let i = 1; i <= 12; i++) {
            allMonths.push(MONTHS[i].substring(0, 3));
            const monthData = revenueData.find(item => parseInt(item.mes) === i);
            allRevenue.push(monthData ? parseFloat(monthData.ingresos) : 0);
            allCitas.push(monthData ? parseInt(monthData.total_citas) : 0);
        }

        new Chart(revenueChartEl.getContext('2d'), {
            type: 'line',
            data: {
                labels: allMonths,
                datasets: [
                    {
                        label: 'Ingresos ($)',
                        data: allRevenue,
                        borderColor: COLORS.primary,
                        backgroundColor: COLORS.primaryLight,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: COLORS.primary,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 8
                    },
                    {
                        label: 'Citas',
                        data: allCitas,
                        borderColor: COLORS.info,
                        backgroundColor: 'rgba(59, 130, 246, 0.08)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: COLORS.info,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 7,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleColor: '#fff',
                        bodyColor: '#cbd5e1',
                        padding: 12,
                        borderColor: 'rgba(255,255,255,0.1)',
                        borderWidth: 1,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                if (context.datasetIndex === 0) {
                                    return 'Ingresos: $' + context.parsed.y.toLocaleString();
                                }
                                return 'Citas: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        position: 'left',
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: {
                            stepSize: 1
                        }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // ===== Gráfica de Estados de Citas =====
    const statusChartEl = document.getElementById('statusChart');
    if (statusChartEl) {
        const statusData = dashboardData.countByStatus;

        const statusColors = {
            'pendiente': COLORS.warning,
            'confirmada': COLORS.info,
            'completada': COLORS.success,
            'cancelada': COLORS.danger
        };

        const statusLabels = {
            'pendiente': 'Pendientes',
            'confirmada': 'Confirmadas',
            'completada': 'Completadas',
            'cancelada': 'Canceladas'
        };

        new Chart(statusChartEl.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: statusData.map(item => statusLabels[item.estado] || item.estado),
                datasets: [{
                    data: statusData.map(item => parseInt(item.total)),
                    backgroundColor: statusData.map(item => statusColors[item.estado] || COLORS.gray),
                    borderWidth: 0,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 15,
                            font: { size: 11 }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed / total) * 100).toFixed(1);
                                return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // ===== Gráfica de Servicios Populares =====
    const popularServicesChartEl = document.getElementById('popularServicesChart');
    if (popularServicesChartEl) {
        const servicesData = dashboardData.popularServices;

        const barColors = [
            COLORS.primary,
            COLORS.secondary,
            'rgba(167, 139, 250, 0.9)',
            'rgba(196, 181, 253, 0.9)',
            'rgba(221, 214, 254, 0.9)'
        ];

        new Chart(popularServicesChartEl.getContext('2d'), {
            type: 'bar',
            data: {
                labels: servicesData.map(item => {
                    // Truncar nombres largos
                    return item.nombre.length > 18 ? item.nombre.substring(0, 18) + '...' : item.nombre;
                }),
                datasets: [{
                    label: 'Reservaciones',
                    data: servicesData.map(item => parseInt(item.total)),
                    backgroundColor: barColors.slice(0, servicesData.length),
                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 50
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            title: function(items) {
                                const index = items[0].dataIndex;
                                return servicesData[index].nombre;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: { stepSize: 1 }
                    },
                    y: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
});
