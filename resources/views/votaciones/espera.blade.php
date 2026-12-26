<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Esperando Asignación - IEElige</title>

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/neo-brutalismo.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#fbfbfb] bg-pattern min-h-screen d-flex align-items-center justify-content-center p-4">

    <div class="bg-white border-4 border-black rounded-xl p-8 md:p-12 shadow-[8px_8px_0px_black] text-center max-w-xl w-full transition-all" id="kiosk-card">
        <div class="mb-4">
            <div class="spinner-border text-[#C126B8]" style="width: 4rem; height: 4rem; border-width: 6px;" role="status"></div>
        </div>

        <h2 id="status-title" class="font-montserrat font-black text-2xl md:text-3xl text-gray-800 uppercase tracking-wider mb-2">
            Dispositivo Conectado
        </h2>

        <p id="status-message" class="font-calibri text-gray-600 font-bold text-lg mb-4">
            Esperando que la <strong>PC Central</strong> asigne la casilla correspondiente a esta terminal.
        </p>

        <div class="bg-yellow-200 border-2 border-black rounded p-2 font-mono text-xs text-gray-700 font-bold shadow-[2px_2px_0px_black] mb-2">
            ID de Sesión: {{ Str::limit(session()->getId(), 16) }}...
        </div>
        <p class="text-muted text-xs font-semibold">Esta pantalla avanzará automáticamente una vez autorizada.</p>
    </div>

    <script>
        const checkUrl = "{{ route('votacion.estado_asignacion') }}";

        const interval = setInterval(async () => {
            try {
                const response = await fetch(checkUrl, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();

                if (data.asignada) {
                    if (data.redirect_url) {
                        // ¡La urna fue abierta! Saltamos a la boleta
                        clearInterval(interval);
                        window.location.href = data.redirect_url;
                    } else if (data.esperando_apertura) {
                        // Urna vinculada, pero falta abrir la casilla
                        document.getElementById('status-title').innerText = "CASILLA VINCULADA";
                        document.getElementById('status-title').classList.replace('text-gray-800', 'text-green-600');
                        document.getElementById('kiosk-card').classList.add('border-green-500');
                        document.getElementById('status-message').innerHTML = "La PC Central ha reconocido y asignado esta terminal.<br><br>Esperando a que el Supervisor realice la <strong>Apertura Formal</strong> de la Urna...";
                    }
                }
            } catch (error) {
                console.error("Error al consultar estado:", error);
            }
        }, 3000);
    </script>
</body>
</html>