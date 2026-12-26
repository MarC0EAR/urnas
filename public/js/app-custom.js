document.addEventListener('DOMContentLoaded', function () {

    // =========================================================================
    // 1. MÓDULO ELECTORAL: PITIDO DE CONFIRMACIÓN DE VOTO (Audio Local)
    // =========================================================================
    const rutaAudioVoto = window.AudioConfig?.votoUrl || '/audio/pitido.mp3';
    const audioVoto = new Audio(rutaAudioVoto);
    audioVoto.preload = 'auto';

    window.emitirPitido = function () {
        try {
            audioVoto.currentTime = 0;
            const promesa = audioVoto.play();

            if (promesa !== undefined) {
                promesa.catch(function (err) {
                    console.warn('No se pudo reproducir el archivo de audio:', err);
                });
            }
        } catch (e) {
            console.warn('Error al reproducir sonido de voto:', e);
        }
    };

    // =========================================================================
    // 2. MÓDULO DE LOGIN: REAPERTURA AUTOMÁTICA EN CASO DE ERRORES
    // =========================================================================
    const loginModalEl = document.getElementById('loginModal');
    if (loginModalEl && window.LaravelErrors && window.LaravelErrors.hasLoginErrors) {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            new bootstrap.Modal(loginModalEl).show();
        }
    }

    // =========================================================================
    // 3. MÓDULO DE USUARIOS: EDICIÓN, DESACTIVACIÓN Y GESTIÓN DE MODALES
    // =========================================================================
    const usuariosConfig = window.UsuariosConfig || {};

    // 3.1 Poblar Modal de Edición de Usuario
    const editarUsuarioModal = document.getElementById('editarUsuarioModal');
    if (editarUsuarioModal) {
        editarUsuarioModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (button) {
                const id = button.getAttribute('data-id');
                const name = button.getAttribute('data-name');
                const email = button.getAttribute('data-email');
                const type = button.getAttribute('data-type');

                const inputId = document.getElementById('edit_user_id');
                const inputName = document.getElementById('edit_name');
                const inputEmail = document.getElementById('edit_email');
                const inputType = document.getElementById('edit_fk_user_type');

                if (inputId) inputId.value = id;
                if (inputName) inputName.value = name;
                if (inputEmail) inputEmail.value = email;
                if (inputType) inputType.value = type;

                const form = document.getElementById('formEditarUsuario');
                if (form && usuariosConfig.routes && usuariosConfig.routes.update) {
                    form.action = usuariosConfig.routes.update.replace(':id', id);
                }
            }
        });
    }

    // 3.2 Poblar Modal de Desactivación de Usuario
    const desactivarUsuarioModal = document.getElementById('desactivarUsuarioModal');
    if (desactivarUsuarioModal) {
        desactivarUsuarioModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (button) {
                const id = button.getAttribute('data-id');
                const name = button.getAttribute('data-name');

                const namePlaceholder = document.getElementById('desactivar_usuario_nombre');
                if (namePlaceholder) {
                    namePlaceholder.textContent = name;
                }

                const inputId = document.getElementById('desactivar_user_id');
                if (inputId) {
                    inputId.value = id;
                }

                const form = document.getElementById('formDesactivarUsuario');
                if (form && usuariosConfig.routes && usuariosConfig.routes.destroy) {
                    form.action = usuariosConfig.routes.destroy.replace(':id', id);
                }
            }
        });
    }

    // 3.3 Reapertura de modales de usuarios por validación fallida
    if (usuariosConfig.hasErrors) {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            if (usuariosConfig.oldMethod === 'PUT') {
                if (usuariosConfig.oldData) {
                    const inputId = document.getElementById('edit_user_id');
                    const inputName = document.getElementById('edit_name');
                    const inputEmail = document.getElementById('edit_email');
                    const inputType = document.getElementById('edit_fk_user_type');

                    if (inputId) inputId.value = usuariosConfig.oldData.user_id || '';
                    if (inputName) inputName.value = usuariosConfig.oldData.name || '';
                    if (inputEmail) inputEmail.value = usuariosConfig.oldData.email || '';
                    if (inputType) inputType.value = usuariosConfig.oldData.fk_user_type || '';

                    const form = document.getElementById('formEditarUsuario');
                    if (form && usuariosConfig.routes && usuariosConfig.routes.update && usuariosConfig.oldData.user_id) {
                        form.action = usuariosConfig.routes.update.replace(':id', usuariosConfig.oldData.user_id);
                    }
                }
                if (editarUsuarioModal) new bootstrap.Modal(editarUsuarioModal).show();
                
            } else if (usuariosConfig.oldMethod === 'DELETE') {
                if (usuariosConfig.oldData && usuariosConfig.oldData.user_id) {
                    const form = document.getElementById('formDesactivarUsuario');
                    if (form && usuariosConfig.routes && usuariosConfig.routes.destroy) {
                        form.action = usuariosConfig.routes.destroy.replace(':id', usuariosConfig.oldData.user_id);
                    }
                }
                if (desactivarUsuarioModal) new bootstrap.Modal(desactivarUsuarioModal).show();
                
            } else {
                const crearModal = document.getElementById('crearUsuarioModal');
                if (crearModal) new bootstrap.Modal(crearModal).show();
            }
        }
    }

    // 3.4 Limpieza de formularios y estilos de error al cerrar modales de usuarios
    const modalesUsuariosIds = ['crearUsuarioModal', 'editarUsuarioModal', 'desactivarUsuarioModal'];
    modalesUsuariosIds.forEach(function (modalId) {
        const modalEl = document.getElementById(modalId);
        if (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', function () {
                const form = modalEl.querySelector('form');
                if (form) form.reset();

                const errores = modalEl.querySelectorAll('.error-msg');
                errores.forEach(function (el) {
                    el.style.display = 'none';
                });

                const inputsConError = modalEl.querySelectorAll('.input-error');
                inputsConError.forEach(function (input) {
                    input.classList.remove('border-red-500', 'bg-red-50', 'input-error');
                    if (modalId === 'editarUsuarioModal') {
                        input.style.borderColor = 'var(--iee-gold)';
                    } else if (modalId === 'desactivarUsuarioModal') {
                        input.style.borderColor = 'var(--iee-black)';
                    }
                });
            });
        }
    });

    // =========================================================================
    // 4. MÓDULO DE INSTITUCIONES: EDICIÓN
    // =========================================================================
    const institucionesConfig = window.InstitucionesConfig || {};
    const editarInstitucionModal = document.getElementById('editarInstitucionModal');

    if (editarInstitucionModal) {
        editarInstitucionModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const id = button.getAttribute('data-id');
            const nameInput = document.getElementById('edit_name');
            const addressInput = document.getElementById('edit_address');
            const municipalityInput = document.getElementById('edit_fk_municipality');
            const form = document.getElementById('formEditarInstitucion');

            if (nameInput) nameInput.value = button.getAttribute('data-name') || '';
            if (addressInput) addressInput.value = button.getAttribute('data-address') || '';
            if (municipalityInput) municipalityInput.value = button.getAttribute('data-municipality') || '';

            if (form && institucionesConfig.routes && institucionesConfig.routes.update) {
                form.action = institucionesConfig.routes.update.replace(':id', id);
            }
        });
    }

    // =========================================================================
    // 5. MÓDULO DE ELECCIONES (URNAS): EDICIÓN
    // =========================================================================
    const eleccionesConfig = window.EleccionesConfig || {};
    const editarUrnaModal = document.getElementById('editarUrnaModal');

    if (editarUrnaModal) {
        editarUrnaModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const id = button.getAttribute('data-id');

            const inputInst = document.getElementById('edit_institution');
            const inputLevel = document.getElementById('edit_academic_level');
            const inputShift = document.getElementById('edit_shift');
            const inputGroups = document.getElementById('edit_groups');
            const inputStartDate = document.getElementById('edit_start_date');
            const inputStartTime = document.getElementById('edit_start_time');
            const checkPrinter = document.getElementById('edit_printer');

            if (inputInst) inputInst.value = button.getAttribute('data-institution') || '';
            if (inputLevel) inputLevel.value = button.getAttribute('data-academic-level') || '';
            if (inputShift) inputShift.value = button.getAttribute('data-shift') || '';
            if (inputGroups) inputGroups.value = button.getAttribute('data-groups') || '';
            if (inputStartDate) inputStartDate.value = button.getAttribute('data-start-date') || '';
            if (inputStartTime) inputStartTime.value = button.getAttribute('data-start-time') || '';

            if (checkPrinter) {
                checkPrinter.checked = button.getAttribute('data-printer') == '1';
            }

            const form = document.getElementById('formEditarUrna');
            if (form) {
                if (eleccionesConfig.routes && eleccionesConfig.routes.update) {
                    form.action = eleccionesConfig.routes.update.replace(':id', id);
                } else {
                    form.action = '/elecciones/' + id;
                }
            }
        });
    }

    // =========================================================================
    // 6. MÓDULO DE PLANILLAS: TOGGLES DE IMAGEN Y EDICIÓN
    // =========================================================================
    const planillasConfig = window.PlanillasConfig || {};

    function alternarImagenCrearPlanilla() {
        const checkedRadio = document.querySelector('input[name="tipo_imagen"]:checked');
        if (!checkedRadio) return;

        const tipo = checkedRadio.value;
        const divPrecargada = document.getElementById('div_precargada');
        const divSubir = document.getElementById('div_subir');
        const inputSubir = document.getElementById('input_foto_subida');

        if (tipo === 'precargada') {
            if (divPrecargada) divPrecargada.classList.remove('hidden');
            if (divSubir) divSubir.classList.add('hidden');
            if (inputSubir) {
                inputSubir.removeAttribute('required');
                inputSubir.value = '';
            }
        } else {
            if (divPrecargada) divPrecargada.classList.add('hidden');
            if (divSubir) divSubir.classList.remove('hidden');
            if (inputSubir) inputSubir.setAttribute('required', 'required');
        }
    }

    document.querySelectorAll('input[name="tipo_imagen"]').forEach(function (radio) {
        radio.addEventListener('change', alternarImagenCrearPlanilla);
    });

    window.alternarImagenEditarPlanilla = function () {
        const checkedRadio = document.querySelector('input[name="tipo_imagen_edit"]:checked');
        if (!checkedRadio) return;

        const tipo = checkedRadio.value;
        const divPrecargada = document.getElementById('div_precargada_edit');
        const divSubir = document.getElementById('div_subir_edit');
        const inputSubir = document.getElementById('input_foto_edit');

        if (tipo === 'mantener') {
            if (divPrecargada) divPrecargada.classList.add('hidden');
            if (divSubir) divSubir.classList.add('hidden');
            if (inputSubir) inputSubir.removeAttribute('required');
        } else if (tipo === 'precargada') {
            if (divPrecargada) divPrecargada.classList.remove('hidden');
            if (divSubir) divSubir.classList.add('hidden');
            if (inputSubir) inputSubir.removeAttribute('required');
        } else if (tipo === 'subir') {
            if (divPrecargada) divPrecargada.classList.add('hidden');
            if (divSubir) divSubir.classList.remove('hidden');
            if (inputSubir) inputSubir.setAttribute('required', 'required');
        }
    };

    document.querySelectorAll('input[name="tipo_imagen_edit"]').forEach(function (radio) {
        radio.addEventListener('change', window.alternarImagenEditarPlanilla);
    });

    const editarPlanillaModal = document.getElementById('editarPlanillaModal');
    if (editarPlanillaModal) {
        editarPlanillaModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const id = button.getAttribute('data-id');
            const nameInput = document.getElementById('edit_name');
            if (nameInput) nameInput.value = button.getAttribute('data-name') || '';

            const mantenerRadio = document.querySelector('input[name="tipo_imagen_edit"][value="mantener"]');
            if (mantenerRadio) {
                mantenerRadio.checked = true;
                window.alternarImagenEditarPlanilla();
            }

            const form = document.getElementById('formEditarPlanilla');
            if (form) {
                if (planillasConfig.routes && planillasConfig.routes.update) {
                    form.action = planillasConfig.routes.update.replace(':id', id);
                } else {
                    form.action = '/planillas/' + id;
                }
            }
        });
    }

    // =========================================================================
    // 7. MÓDULO DE MIEMBROS/CANDIDATOS: FOTOS, AVATARES Y EDICIÓN
    // =========================================================================
    const miembrosConfig = window.MiembrosConfig || {};

    function actualizarAvatarPorGenero() {
        const genderSelect = document.getElementById('genderSelect');
        const icono = document.getElementById('icono_genero');
        const texto = document.getElementById('texto_genero');

        if (!genderSelect || !icono || !texto) return;

        const genero = genderSelect.value;
        if (genero === 'Mujer') {
            icono.className = 'bi bi-person-standing-dress text-4xl text-[var(--iee-purple)] mb-2';
            texto.textContent = 'Avatar femenino automático asignado.';
        } else if (genero === 'Hombre') {
            icono.className = 'bi bi-person-standing text-4xl text-blue-600 mb-2';
            texto.textContent = 'Avatar masculino automático asignado.';
        } else {
            icono.className = 'bi bi-person-circle text-4xl text-gray-400 mb-2';
            texto.textContent = 'Selecciona un género para asignar el avatar predeterminado.';
        }
    }

    const genderSelectEl = document.getElementById('genderSelect');
    if (genderSelectEl) {
        genderSelectEl.addEventListener('change', actualizarAvatarPorGenero);
    }

    function alternarFotoCrearMiembro() {
        const checkedRadio = document.querySelector('input[name="tipo_foto"]:checked');
        if (!checkedRadio) return;

        const tipo = checkedRadio.value;
        const divDefault = document.getElementById('div_foto_default');
        const divSubir = document.getElementById('div_foto_subir');
        const inputSubir = document.getElementById('input_foto_candidato');

        if (tipo === 'default') {
            if (divDefault) divDefault.classList.remove('hidden');
            if (divSubir) divSubir.classList.add('hidden');
            if (inputSubir) {
                inputSubir.removeAttribute('required');
                inputSubir.value = '';
            }
        } else {
            if (divDefault) divDefault.classList.add('hidden');
            if (divSubir) divSubir.classList.remove('hidden');
            if (inputSubir) inputSubir.setAttribute('required', 'required');
        }
    }

    document.querySelectorAll('input[name="tipo_foto"]').forEach(function (radio) {
        radio.addEventListener('change', alternarFotoCrearMiembro);
    });

    window.alternarFotoEditarMiembro = function () {
        const checkedRadio = document.querySelector('input[name="tipo_foto_edit"]:checked');
        if (!checkedRadio) return;

        const tipo = checkedRadio.value;
        const divSubir = document.getElementById('div_foto_subir_edit');
        const inputSubir = document.getElementById('input_foto_edit');

        if (tipo === 'subir') {
            if (divSubir) divSubir.classList.remove('hidden');
            if (inputSubir) inputSubir.setAttribute('required', 'required');
        } else {
            if (divSubir) divSubir.classList.add('hidden');
            if (inputSubir) {
                inputSubir.removeAttribute('required');
                inputSubir.value = '';
            }
        }
    };

    document.querySelectorAll('input[name="tipo_foto_edit"]').forEach(function (radio) {
        radio.addEventListener('change', window.alternarFotoEditarMiembro);
    });

    const editarMiembroModal = document.getElementById('editarMiembroModal');
    if (editarMiembroModal) {
        editarMiembroModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;

            const id = button.getAttribute('data-id');
            const nameInput = document.getElementById('edit_name');
            const positionInput = document.getElementById('edit_position');
            const genderInput = document.getElementById('edit_gender');

            if (nameInput) nameInput.value = button.getAttribute('data-name') || '';
            if (positionInput) positionInput.value = button.getAttribute('data-position') || '';
            if (genderInput) genderInput.value = button.getAttribute('data-gender') || '';

            const mantenerRadio = document.querySelector('input[name="tipo_foto_edit"][value="mantener"]');
            if (mantenerRadio) {
                mantenerRadio.checked = true;
                window.alternarFotoEditarMiembro();
            }

            const form = document.getElementById('formEditarMiembro');
            if (form) {
                if (miembrosConfig.routes && miembrosConfig.routes.update) {
                    form.action = miembrosConfig.routes.update.replace(':id', id);
                } else {
                    form.action = '/miembros/' + id;
                }
            }
        });
    }

    // =========================================================================
    // 8. MÓDULO GLOBAL: CONFIRMACIONES CON SWEETALERT2
    // =========================================================================
    if (typeof Swal !== 'undefined') {
        document.querySelectorAll('.form-desactivar').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (form.dataset.enviando === 'true') return;
                const tipo = form.getAttribute('data-tipo') || 'registro';
                Swal.fire({
                    title: `¿Desactivar ${tipo}?`,
                    text: `El estado cambiará a inactivo en el sistema.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#070107',
                    confirmButtonText: 'Sí, desactivar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.enviando = 'true';
                        form.submit();
                    }
                });
            });
        });

        document.querySelectorAll('.form-reactivar').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (form.dataset.enviando === 'true') return;
                const tipo = form.getAttribute('data-tipo') || 'registro';
                Swal.fire({
                    title: `¿Reactivar ${tipo}?`,
                    text: `El estado volverá a estar activo en el sistema.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#2e7d32',
                    cancelButtonColor: '#070107',
                    confirmButtonText: 'Sí, reactivar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.enviando = 'true';
                        form.submit();
                    }
                });
            });
        });

        document.querySelectorAll('.form-eliminar-sweet').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                if (form.dataset.enviando === 'true') return;
                const mensaje = form.getAttribute('data-mensaje') || 'Esta acción no se puede deshacer.';
                Swal.fire({
                    title: '¿Eliminar definitivamente?',
                    text: mensaje,
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#070107',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.enviando = 'true';
                        form.submit();
                    }
                });
            });
        });
    }

    // =========================================================================
    // 9. MÓDULO DE IMPRESIÓN (MINIPRINTER TÉRMICA)
    // =========================================================================
    const btnImprimirActa = document.getElementById('btn-imprimir-acta');
    if (btnImprimirActa) {
        btnImprimirActa.addEventListener('click', function () {
            const url = this.getAttribute('data-url');
            if (!url) return;

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Imprimiendo...',
                    text: 'Enviando el acta a la miniprinter...',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
            }

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (typeof Swal !== 'undefined') {
                        if (data.success) {
                            Swal.fire({
                                title: '¡Impresión Exitosa!',
                                text: data.message,
                                icon: 'success',
                                confirmButtonColor: '#2e7d32',
                                confirmButtonText: 'Aceptar'
                            });
                        } else {
                            Swal.fire({
                                title: 'Error de Impresión',
                                text: data.error || 'No se pudo procesar la impresión en el dispositivo.',
                                icon: 'error',
                                confirmButtonColor: '#dc2626',
                                confirmButtonText: 'Cerrar'
                            });
                        }
                    }
                })
                .catch(error => {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Error de Conexión',
                            text: 'No se logró establecer comunicación con la miniprinter local. Verifique que esté encendida y conectada.',
                            icon: 'error',
                            confirmButtonColor: '#dc2626',
                            confirmButtonText: 'Cerrar'
                        });
                    }
                });
        });
    }

    // =========================================================================
    // 10. MÓDULO DE CONFIGURACIÓN DE DISPOSITIVO (ACTA APERTURA)
    // =========================================================================
    const btnEntrarBoleta = document.getElementById('btn-entrar-boleta');
    if (btnEntrarBoleta) {
        btnEntrarBoleta.addEventListener('click', function () {
            const url = this.getAttribute('data-url');
            if (url) {
                window.location.href = url;
            }
        });
    }

    // =========================================================================
    // 12. ACTUALIZACIÓN EN TIEMPO REAL DE DISPOSITIVOS (PANEL ADMIN)
    // =========================================================================
    const contenedorDispositivos = document.getElementById('contenedor-dispositivos');
    if (contenedorDispositivos) {
        setInterval(function () {
            if (contenedorDispositivos.contains(document.activeElement)) {
                return;
            }

            fetch(window.location.href)
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    const contenedorNuevo = doc.getElementById('contenedor-dispositivos');
                    if (contenedorNuevo) {
                        contenedorDispositivos.innerHTML = contenedorNuevo.innerHTML;
                    }
                })
                .catch(error => console.error('Fallo al actualizar dispositivos:', error));
        }, 5000); 
    }

    // =========================================================================
    // 13. MÓDULO DE BITÁCORA: VISUALIZACIÓN DE JSON EN MODAL
    // =========================================================================
    const modalDetallesEl = document.getElementById('modalDetalles');
    
    if (modalDetallesEl && typeof bootstrap !== 'undefined') {
        const modalDetalles = new bootstrap.Modal(modalDetallesEl);
        const botonesVerDetalles = document.querySelectorAll('.btn-ver-detalles');
        
        botonesVerDetalles.forEach(boton => {
            boton.addEventListener('click', function () {
                const rawOld = this.getAttribute('data-old');
                const rawNew = this.getAttribute('data-new');
                
                let oldText = 'Sin datos previos';
                let newText = 'Sin datos nuevos';

                if (rawOld && rawOld !== 'null' && rawOld.trim() !== '') {
                    try {
                        let obj = JSON.parse(rawOld);
                        if (typeof obj === 'string') obj = JSON.parse(obj); 
                        oldText = JSON.stringify(obj, null, 4);
                    } catch (e) {
                        oldText = rawOld;
                    }
                }

                if (rawNew && rawNew !== 'null' && rawNew.trim() !== '') {
                    try {
                        let obj = JSON.parse(rawNew);
                        if (typeof obj === 'string') obj = JSON.parse(obj); 
                        newText = JSON.stringify(obj, null, 4);
                    } catch (e) {
                        newText = rawNew; 
                    }
                }

                const jsonOldEl = document.getElementById('jsonOld');
                const jsonNewEl = document.getElementById('jsonNew');
                
                if (jsonOldEl) jsonOldEl.textContent = oldText;
                if (jsonNewEl) jsonNewEl.textContent = newText;
                
                modalDetalles.show();
            });
        });
    }

    // =========================================================================
    // 14. MÓDULO DE CONSULTAS: PREGUNTAS Y OPCIONES DINÁMICAS (CON IMÁGENES)
    // =========================================================================
    const configPreguntas = window.QuizPreguntasConfig || null;
    const optionsContainer = document.getElementById('options-container');
    const editModalPregunta = document.getElementById('edit-modal');

    if (optionsContainer || editModalPregunta) {
        
        function buildOptionRow(value, checked, imageUrl = null, imagePath = '') {
            const row = document.createElement('div');
            row.className = 'flex flex-col md:flex-row items-center gap-3 option-row bg-gray-50 p-2 border-2 border-black rounded shadow-[2px_2px_0px_black]';

            const label = document.createElement('label');
            label.className = 'correct-wrapper flex items-center gap-2 bg-green-200 border-2 border-black rounded px-2 py-2 cursor-pointer whitespace-nowrap';
            label.title = 'Marcar como respuesta correcta';
            
            const check = document.createElement('input');
            check.type = 'checkbox';
            check.name = 'correct_options[]';
            check.className = 'correct-check w-5 h-5 accent-green-600';
            check.checked = !!checked;
            
            const span = document.createElement('span');
            span.className = 'text-xs font-black uppercase';
            span.textContent = 'Correcta';
            
            label.appendChild(check);
            label.appendChild(span);

            const inputsDiv = document.createElement('div');
            inputsDiv.className = 'flex flex-col w-full gap-2';

            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'options_text[]';
            input.value = value || '';
            input.className = 'w-full font-calibri border-2 border-black rounded p-2 focus:ring-0';

            const fileDiv = document.createElement('div');
            fileDiv.className = 'flex items-center gap-2 w-full';

            const fileInput = document.createElement('input');
            fileInput.type = 'file';
            fileInput.name = 'options_image[]';
            fileInput.accept = 'image/*';
            fileInput.className = 'w-full font-calibri text-xs';

            const hiddenOldImg = document.createElement('input');
            hiddenOldImg.type = 'hidden';
            hiddenOldImg.name = 'old_options_image[]';
            hiddenOldImg.value = imagePath || '';

            fileDiv.appendChild(fileInput);
            fileDiv.appendChild(hiddenOldImg);

            if (imageUrl) {
                const imgPreview = document.createElement('img');
                imgPreview.src = imageUrl;
                imgPreview.className = 'h-8 w-8 border border-black rounded object-cover shadow-[1px_1px_0px_black]';
                fileDiv.appendChild(imgPreview);
            }

            inputsDiv.appendChild(input);
            inputsDiv.appendChild(fileDiv);

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'remove-btn bg-red-400 hover:bg-red-500 text-black border-2 border-black px-3 py-2 font-black text-sm shadow-[2px_2px_0px_black] transition-transform active:translate-y-0.5';
            remove.title = 'Eliminar opción';
            remove.innerHTML = '<i class="bi bi-trash-fill"></i>';
            remove.addEventListener('click', function () {
                const parentContainer = row.parentElement;
                row.remove();
                if (parentContainer) {
                    const toggleEl = parentContainer.id === 'edit-options-container'
                        ? document.getElementById('edit-has-correct-toggle')
                        : document.getElementById('has-correct-toggle');
                    if (toggleEl) refreshOptions(parentContainer, toggleEl);
                }
            });

            row.appendChild(label);
            row.appendChild(inputsDiv);
            row.appendChild(remove);
            return row;
        }

        function refreshOptions(container, toggleEl) {
            const on = toggleEl.checked;
            const rows = container.querySelectorAll('.option-row');
            
            rows.forEach(function (row, i) {
                const input = row.querySelector('input[type="text"]');
                if (input) {
                    input.placeholder = i < 2 ? 'Opción ' + (i + 1) + ' *' : 'Opción ' + (i + 1) + ' (Opcional)';
                    input.required = i < 2;
                }

                const fileInput = row.querySelector('input[type="file"]');
                if (fileInput) {
                    fileInput.name = 'options_image[' + i + ']';
                }

                const hiddenOldImg = row.querySelector('input[type="hidden"]');
                if (hiddenOldImg) {
                    hiddenOldImg.name = 'old_options_image[' + i + ']';
                }

                const check = row.querySelector('.correct-check');
                if (check) {
                    check.value = i;
                    check.disabled = !on;
                }

                const wrapper = row.querySelector('.correct-wrapper');
                if (wrapper) wrapper.style.display = on ? 'flex' : 'none';
                
                const removeBtn = row.querySelector('.remove-btn');
                if (removeBtn) removeBtn.style.display = i < 2 ? 'none' : '';
            });
        }

        function setupOptionsUI(containerId, toggleId, addBtnId) {
            const container = document.getElementById(containerId);
            const toggle = document.getElementById(toggleId);
            const addBtn = document.getElementById(addBtnId);

            if (!container || !toggle || !addBtn) return null;

            function refresh() { refreshOptions(container, toggle); }

            function load(options) {
                container.innerHTML = '';
                options.forEach(function (opt) {
                    container.appendChild(buildOptionRow(opt.text, opt.is_correct, opt.image_url, opt.image_path));
                });
                refresh();
            }

            addBtn.addEventListener('click', function () {
                container.appendChild(buildOptionRow('', false));
                refresh();
            });

            toggle.addEventListener('change', refresh);

            return { load: load, refresh: refresh };
        }

        if (optionsContainer) {
            const createUI = setupOptionsUI('options-container', 'has-correct-toggle', 'add-option-btn');
            if (createUI && configPreguntas) {
                const oldOptionsText = configPreguntas.oldOptionsText || ['', ''];
                const oldCorrectIdx = configPreguntas.oldCorrectIdx || [];
                createUI.load(oldOptionsText.map(function (text, i) {
                    return { text: text, is_correct: oldCorrectIdx.indexOf(i) !== -1, image_url: null, image_path: '' };
                }));
            }
        }

        if (editModalPregunta) {
            const editForm = document.getElementById('edit-form');
            const editText = document.getElementById('edit-question-text');
            const editImgWrapper = document.getElementById('edit-current-image-wrapper');
            const editImg = document.getElementById('edit-current-image');
            const editToggle = document.getElementById('edit-has-correct-toggle');
            const editUI = setupOptionsUI('edit-options-container', 'edit-has-correct-toggle', 'edit-add-option-btn');

            function openEditModal(data) {
                if (editForm && configPreguntas && configPreguntas.editUpdateUrlTemplate) {
                    editForm.action = configPreguntas.editUpdateUrlTemplate.replace('QUESTION_ID', data.id);
                }
                
                if (editText) editText.value = data.question_text || '';

                if (data.question_image_url) {
                    if (editImg) editImg.src = data.question_image_url;
                    if (editImgWrapper) editImgWrapper.style.display = 'block';
                } else {
                    if (editImg) editImg.src = '';
                    if (editImgWrapper) editImgWrapper.style.display = 'none';
                }

                if (editToggle) editToggle.checked = !!data.has_correct;
                
                if (editUI) {
                    editUI.load(data.options && data.options.length ? data.options : [{ text: '', is_correct: false }, { text: '', is_correct: false }]);
                }

                editModalPregunta.classList.remove('hidden');
                editModalPregunta.classList.add('flex');
            }

            function closeEditModal() {
                editModalPregunta.classList.add('hidden');
                editModalPregunta.classList.remove('flex');
            }

            document.querySelectorAll('.edit-question-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    openEditModal(JSON.parse(btn.dataset.question));
                });
            });

            const closeBtn = document.getElementById('edit-modal-close');
            const cancelBtn = document.getElementById('edit-modal-cancel');
            
            if (closeBtn) closeBtn.addEventListener('click', closeEditModal);
            if (cancelBtn) cancelBtn.addEventListener('click', closeEditModal);
            
            editModalPregunta.addEventListener('click', function (e) {
                if (e.target === editModalPregunta) closeEditModal();
            });
        }
    }

    // =========================================================================
    // 15. PROTECCIÓN GLOBAL CONTRA DOBLE ENVÍO DE FORMULARIOS
    // =========================================================================
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (e.defaultPrevented) return;

            if (form.dataset.enviando === 'true') {
                e.preventDefault();
                e.stopImmediatePropagation();
                return false;
            }

            form.dataset.enviando = 'true';

            const btnSubmit = form.querySelector('button[type="submit"], input[type="submit"]');
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.style.pointerEvents = 'none';
                btnSubmit.style.opacity = '0.6';

                if (btnSubmit.tagName === 'BUTTON') {
                    btnSubmit.dataset.originalHtml = btnSubmit.innerHTML;
                    btnSubmit.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Procesando...';
                }
            }
        });
    });

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            document.querySelectorAll('form[data-enviando="true"]').forEach(function (form) {
                delete form.dataset.enviando;
                const btn = form.querySelector('button[type="submit"], input[type="submit"]');
                if (btn) {
                    btn.disabled = false;
                    btn.style.pointerEvents = '';
                    btn.style.opacity = '';
                    if (btn.dataset.originalHtml) {
                        btn.innerHTML = btn.dataset.originalHtml;
                    }
                }
            });
        }
    });
});