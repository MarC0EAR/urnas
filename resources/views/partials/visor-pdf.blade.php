{{-- Incluir una vez en el layout HTML, antes de </body>. --}}
@once
    @php
        // Lee las rutas existentes; no crea rutas ni cambia sus permisos.
        $accionesPdfFlotantes = [
            'App\\Http\\Controllers\\VotacionController@generarPdfActa' => 'Acta de apertura',
            'App\\Http\\Controllers\\VotacionController@generarPdfResultados' => 'Resultados finales',
            'App\\Http\\Controllers\\VotacionController@generarPdfJornada' => 'Acta de jornada',
            'App\\Http\\Controllers\\VotacionController@generarPdfResultadosBlanco' => 'Resultados en blanco',
        ];
        $rutasPdfFlotantes = [];

        foreach (app('router')->getRoutes() as $rutaPdfFlotante) {
            $accionPdfFlotante = ltrim($rutaPdfFlotante->getActionName(), '\\');
            if (isset($accionesPdfFlotantes[$accionPdfFlotante])
                && in_array('GET', $rutaPdfFlotante->methods(), true)) {
                $rutasPdfFlotantes[] = [
                    'uri' => $rutaPdfFlotante->uri(),
                    'titulo' => $accionesPdfFlotantes[$accionPdfFlotante],
                ];
            }
        }
    @endphp

    <link rel="stylesheet" href="{{ asset('css/ieelige-pdf-modal.css') }}">

    <dialog id="ieelige-pdf-modal"
            aria-labelledby="ieelige-pdf-titulo"
            data-base-path="{{ request()->getBaseUrl() }}"
            data-rutas-pdf="{{ json_encode($rutasPdfFlotantes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}">
        <div class="ieelige-pdf-contenido">
            <header class="ieelige-pdf-barra">
                <h2 id="ieelige-pdf-titulo">Vista previa del PDF</h2>
                <div class="ieelige-pdf-acciones">
                    <a id="ieelige-pdf-descargar" class="ieelige-pdf-boton" hidden download>
                        Descargar
                    </a>
                    <button id="ieelige-pdf-cerrar" class="ieelige-pdf-boton"
                            type="button" autofocus>Cerrar</button>
                </div>
            </header>

            <div class="ieelige-pdf-area">
                <p id="ieelige-pdf-estado" class="ieelige-pdf-mensaje" role="status" hidden>
                    Generando PDF…
                </p>
                <div id="ieelige-pdf-error" class="ieelige-pdf-mensaje" role="alert" hidden>
                    <p id="ieelige-pdf-error-texto"></p>
                    <button id="ieelige-pdf-reintentar" class="ieelige-pdf-boton"
                            type="button">Reintentar</button>
                </div>
                <iframe id="ieelige-pdf-visor" title="Vista previa del PDF" hidden></iframe>
            </div>
            <p class="ieelige-pdf-ayuda">
                Puedes imprimir desde la barra del visor. Si no se muestra el documento, usa Descargar.
            </p>
        </div>
    </dialog>

    <script src="{{ asset('js/ieelige-pdf-modal.js') }}" defer></script>
@endonce
