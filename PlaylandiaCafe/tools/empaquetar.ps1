$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$raizProyecto = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '..'))
$destinoZip = Join-Path $raizProyecto 'PlaylandiaCafe-produccion.zip'
$carpetas = @('assets', 'config', 'controllers', 'core', 'data', 'docs', 'models', 'public', 'repositories', 'resources', 'services', 'views')
$archivosRaiz = @('.htaccess', 'index.php', 'iniciar.php', 'enrutador.php', 'README.md')
$utf8 = [Text.UTF8Encoding]::new($false)
$salida = [IO.File]::Open($destinoZip, [IO.FileMode]::Create)
try {
    $zip = [IO.Compression.ZipArchive]::new($salida, [IO.Compression.ZipArchiveMode]::Create, $true)
    try {
        $archivos = @($archivosRaiz | ForEach-Object { Get-Item -LiteralPath (Join-Path $raizProyecto $_) -Force })
        foreach ($carpeta in $carpetas) {
            $archivos += @(Get-ChildItem -LiteralPath (Join-Path $raizProyecto $carpeta) -Recurse -File -Force)
        }
        foreach ($archivo in $archivos) {
            $relativa = [IO.Path]::GetRelativePath($raizProyecto, $archivo.FullName).Replace('\', '/')
            if ($archivo.Extension -eq '.zip' -or $archivo.Extension -eq '.url') { continue }
            if ($relativa -eq 'config/aplicacion.php') {
                $contenido = [IO.File]::ReadAllText($archivo.FullName)
                $contenido = $contenido.Replace("'almacen' => 'json'", "'almacen' => 'mysql'")
                $contenido = $contenido.Replace("'demo_local_automatica' => true", "'demo_local_automatica' => false")
                $entrada = $zip.CreateEntry($relativa, [IO.Compression.CompressionLevel]::Optimal)
                $flujo = $entrada.Open()
                try {
                    $bytes = $utf8.GetBytes($contenido)
                    $flujo.Write($bytes, 0, $bytes.Length)
                } finally { $flujo.Dispose() }
            } else {
                [IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $archivo.FullName, $relativa, [IO.Compression.CompressionLevel]::Optimal) | Out-Null
            }
        }
        $zip.CreateEntry('storage/sessions/') | Out-Null
        $zip.CreateEntry('storage/data/') | Out-Null
    } finally { $zip.Dispose() }
} finally { $salida.Dispose() }

$lectura = [IO.Compression.ZipFile]::OpenRead($destinoZip)
try {
    $nombres = @($lectura.Entries | ForEach-Object { $_.FullName })
    foreach ($necesario in @('.htaccess', 'index.php', 'iniciar.php', 'config/local.php', 'config/aplicacion.php', 'public/vendor/qr.js', 'assets/css/aplicacion.css', 'assets/css/mejoras.css', 'docs/DESPLIEGUE.md', 'storage/sessions/')) {
        if ($necesario -notin $nombres) { throw "Falta un archivo necesario: $necesario" }
    }
    if ($nombres | Where-Object { $_ -match '^(node_modules|tests|tools)/|^storage/.+\S+$' -and $_ -notin @('storage/sessions/', 'storage/data/') }) {
        throw 'El paquete contiene archivos de desarrollo o almacenamiento local.'
    }
    foreach ($entrada in $lectura.Entries) {
        $flujo = $entrada.Open()
        try { $flujo.CopyTo([IO.Stream]::Null) } finally { $flujo.Dispose() }
    }
    $privado = $lectura.GetEntry('config/local.php').Open()
    $copia = [IO.MemoryStream]::new()
    try {
        $privado.CopyTo($copia)
        $original = [IO.File]::ReadAllBytes((Join-Path $raizProyecto 'config/local.php'))
        if ([Convert]::ToBase64String($original) -ne [Convert]::ToBase64String($copia.ToArray())) { throw 'La configuración privada no coincide con la guardada.' }
    } finally { $privado.Dispose(); $copia.Dispose() }
    Write-Output "ZIP verificado: $($lectura.Entries.Count) entradas. Configuración privada incluida sin cambios."
} finally { $lectura.Dispose() }
Get-Item -LiteralPath $destinoZip | Select-Object Name, Length, LastWriteTime
