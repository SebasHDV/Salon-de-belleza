/**
 * AppSalon - Appointments JavaScript
 * Lógica para reserva y edición de citas
 */

document.addEventListener('DOMContentLoaded', function() {
    const BASE_URL = '/appsalon/public';
    const fechaInput = document.getElementById('fecha');
    const horaSelect = document.getElementById('hora');
    const horaLoading = document.getElementById('horaLoading');
    const checkboxes = document.querySelectorAll('.service-checkbox');
    const totalPrice = document.getElementById('totalPrice');
    const summaryContent = document.getElementById('summaryContent');
    
    // ===== Cargar horarios disponibles al cambiar la fecha =====
    if (fechaInput) {
        fechaInput.addEventListener('change', function() {
            const fecha = this.value;
            if (!fecha) return;

            // Mostrar loading
            if (horaLoading) horaLoading.classList.remove('d-none');
            horaSelect.disabled = true;
            horaSelect.innerHTML = '<option value="">Cargando...</option>';

            // Llamar a la API de disponibilidad
            fetch(`${BASE_URL}/appointments/checkAvailability?fecha=${fecha}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    horaSelect.innerHTML = '<option value="">Selecciona una hora</option>';
                    
                    const selectedHora = horaSelect.dataset.selected || '';
                    
                    data.data.forEach(slot => {
                        const option = document.createElement('option');
                        option.value = slot.hora.substring(0, 5); // HH:MM
                        option.textContent = slot.hora_formateada;
                        
                        if (!slot.disponible) {
                            option.disabled = true;
                            option.textContent += ' (Ocupado)';
                            option.style.color = '#dc3545';
                        }

                        if (slot.hora.substring(0, 5) === selectedHora) {
                            option.selected = true;
                        }
                        
                        horaSelect.appendChild(option);
                    });
                } else {
                    horaSelect.innerHTML = '<option value="">Error al cargar horarios</option>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                horaSelect.innerHTML = '<option value="">Error de conexión</option>';
            })
            .finally(() => {
                horaSelect.disabled = false;
                if (horaLoading) horaLoading.classList.add('d-none');
            });
        });

        // Si hay una fecha preseleccionada, cargar horarios
        if (fechaInput.value) {
            fechaInput.dispatchEvent(new Event('change'));
        }
    }

    // ===== Cálculo dinámico del total =====
    function updateSummary() {
        let total = 0;
        const selectedServices = [];

        checkboxes.forEach(function(cb) {
            const card = document.getElementById('serviceCard_' + cb.value);
            
            if (cb.checked) {
                total += parseFloat(cb.dataset.precio);
                selectedServices.push({
                    nombre: cb.dataset.nombre,
                    precio: parseFloat(cb.dataset.precio)
                });
                
                // Visual feedback
                if (card) {
                    card.style.borderColor = '#6366f1';
                    card.style.background = 'linear-gradient(135deg, rgba(99,102,241,0.05), rgba(139,92,246,0.05))';
                    card.style.boxShadow = '0 0 0 2px #c7d2fe';
                }
            } else {
                if (card) {
                    card.style.borderColor = '#e2e8f0';
                    card.style.background = '';
                    card.style.boxShadow = '';
                }
            }
        });

        // Actualizar total
        if (totalPrice) {
            totalPrice.textContent = '$' + total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            
            // Animación del precio
            totalPrice.style.transform = 'scale(1.1)';
            setTimeout(() => {
                totalPrice.style.transform = 'scale(1)';
            }, 200);
        }

        // Actualizar resumen
        if (summaryContent) {
            if (selectedServices.length === 0) {
                summaryContent.innerHTML = '<p class="text-muted mb-0">Selecciona servicios para ver el resumen</p>';
            } else {
                let html = '<ul class="list-unstyled mb-0">';
                selectedServices.forEach(function(service) {
                    html += `<li class="d-flex justify-content-between py-1">
                        <span><i class="bi bi-check-circle-fill text-primary me-2"></i>${service.nombre}</span>
                        <span class="fw-semibold">$${service.precio.toFixed(2)}</span>
                    </li>`;
                });
                html += '</ul>';
                summaryContent.innerHTML = html;
            }
        }
    }

    // Event listeners para checkboxes de servicio
    checkboxes.forEach(function(cb) {
        cb.addEventListener('change', updateSummary);
    });

    // Ejecutar al cargar (por si hay servicios preseleccionados)
    if (checkboxes.length > 0) {
        updateSummary();
    }

    // ===== Validación de formulario de cita =====
    const appointmentForm = document.getElementById('appointmentForm');
    if (appointmentForm) {
        appointmentForm.addEventListener('submit', function(e) {
            let errors = [];

            // Validar fecha
            if (!fechaInput || !fechaInput.value) {
                errors.push('Selecciona una fecha');
                if (fechaInput) fechaInput.classList.add('is-invalid');
            }

            // Validar hora
            if (!horaSelect || !horaSelect.value) {
                errors.push('Selecciona una hora');
                if (horaSelect) horaSelect.classList.add('is-invalid');
            }

            // Validar servicios
            const hasServices = Array.from(checkboxes).some(cb => cb.checked);
            if (!hasServices) {
                errors.push('Selecciona al menos un servicio');
            }

            if (errors.length > 0) {
                e.preventDefault();
                
                // Mostrar errores
                let alertHtml = '<div class="alert alert-danger alert-dismissible fade show" role="alert">';
                alertHtml += '<i class="bi bi-exclamation-triangle-fill me-2"></i>';
                alertHtml += '<ul class="mb-0">';
                errors.forEach(err => {
                    alertHtml += '<li>' + err + '</li>';
                });
                alertHtml += '</ul>';
                alertHtml += '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                alertHtml += '</div>';

                // Insertar alerta al inicio del formulario
                const existingAlert = appointmentForm.querySelector('.alert');
                if (existingAlert) existingAlert.remove();
                
                appointmentForm.insertAdjacentHTML('afterbegin', alertHtml);
                appointmentForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    }
});
