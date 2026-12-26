# 1. Comprobar si el servicio MySQL está activo; si no, intentar iniciarlo
$servicioMySQL = Get-Service -Name "MySQL*", "wampmysqld*", "xampp-mysql*" -ErrorAction SilentlyContinue | Select-Object -First 1
if ($servicioMySQL -and $servicioMySQL.Status -ne 'Running') {
    Start-Service -Name $servicioMySQL.Name -ErrorAction SilentlyContinue
}

# 2. Esperar hasta 10 segundos a que el puerto 3306 responda
$intentos = 0
$mysqlListo = $false
while ($intentos -lt 10 -and -not $mysqlListo) {
    if (Test-NetConnection -ComputerName 127.0.0.1 -Port 3306 -InformationLevel Quiet) {
        $mysqlListo = $true
        break
    }
    Start-Sleep -Seconds 1
    $intentos++
}

# 3. Comprobar si Laravel ya está atendiendo en el puerto 8000
$puerto8000Ocupado = Test-NetConnection -ComputerName 127.0.0.1 -Port 8000 -InformationLevel Quiet

# Si no está activo, compilar assets y levantar 'php artisan serve' en segundo plano
if (-not $puerto8000Ocupado) {
    # Compilar los recursos de frontend y esperar a que termine (-Wait)
    Start-Process -FilePath "npm.cmd" `
                  -ArgumentList "run build" `
                  -WorkingDirectory "C:\urnas" `
                  -WindowStyle Hidden `
                  -Wait

    # Levantar el servidor de Laravel
    Start-Process -FilePath "php" `
                  -ArgumentList "artisan serve --host=0.0.0.0 --port=8000" `
                  -WorkingDirectory "C:\urnas" `
                  -WindowStyle Hidden
    
    # Pausa breve para permitir la inicialización del socket
    Start-Sleep -Seconds 2
}