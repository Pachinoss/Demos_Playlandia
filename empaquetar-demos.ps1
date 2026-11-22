$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem
$raiz = $PSScriptRoot
$destino = Join-Path $raiz 'Playlandia-demos-publicacion.zip'
$flujo = [IO.File]::Open($destino, [IO.FileMode]::Create)
$zip = [IO.Compression.ZipArchive]::new($flujo, [IO.Compression.ZipArchiveMode]::Create)
function AgregarArchivo($ruta, $nombre) {
    [IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $ruta, $nombre.Replace('\','/'), [IO.Compression.CompressionLevel]::Optimal) | Out-Null
}
try {
    foreach ($nombre in @('index.html', '.htaccess', 'PUBLICAR.txt', 'VERIFICACION.txt')) {
        AgregarArchivo (Join-Path $raiz $nombre) $nombre
    }
    foreach ($archivo in Get-ChildItem -LiteralPath (Join-Path $raiz 'assets') -Recurse -File) {
        AgregarArchivo $archivo.FullName ('assets/' + $archivo.FullName.Substring((Join-Path $raiz 'assets').Length + 1))
    }
    foreach ($demo in @('PlaylandiaCafe','PlaylandiaCafe2')) {
        $origen = Join-Path $raiz $demo
        foreach ($nombre in @('.htaccess','index.php','iniciar.php')) {
            AgregarArchivo (Join-Path $origen $nombre) "$demo/$nombre"
        }
        foreach ($carpeta in @('assets','controllers','core','data','models','public','repositories','services','views')) {
            foreach ($archivo in Get-ChildItem -LiteralPath (Join-Path $origen $carpeta) -Recurse -File -Force) {
                if ($archivo.Extension -in @('.zip','.url','.bak','.log')) { continue }
                AgregarArchivo $archivo.FullName ("$demo/" + $archivo.FullName.Substring($origen.Length + 1))
            }
        }
        $config = [IO.File]::ReadAllText((Join-Path $origen 'config/aplicacion.php'))
        if ($config -notmatch "'almacen' => 'json'" -or $config -notmatch "'entorno' => 'demo'") {
            throw "Configuracion incompatible con la publicacion de demos: $demo"
        }
        $config = $config.Replace("'demo_local_automatica' => true", "'demo_local_automatica' => false")
        $entrada = $zip.CreateEntry("$demo/config/aplicacion.php")
        $escritor = [IO.StreamWriter]::new($entrada.Open(), [Text.UTF8Encoding]::new($false))
        try { $escritor.Write($config) } finally { $escritor.Dispose() }
        $zip.CreateEntry("$demo/storage/data/") | Out-Null
        $zip.CreateEntry("$demo/storage/sessions/") | Out-Null
    }
} finally { $zip.Dispose(); $flujo.Dispose() }
$lectura = [IO.Compression.ZipFile]::OpenRead($destino)
try {
    foreach ($entrada in $lectura.Entries) {
        if ($entrada.FullName -match '(?:^|/)(?:node_modules|tests|tools|resources)/|/config/local\.php$|/storage/.+[^/]$|\.(?:zip|url|bak|log)$') {
            throw "Archivo excluido encontrado: $($entrada.FullName)"
        }
        $contenido = $entrada.Open()
        try { $contenido.CopyTo([IO.Stream]::Null) } finally { $contenido.Dispose() }
    }
    Write-Output "ZIP revisado: $($lectura.Entries.Count) entradas."
} finally { $lectura.Dispose() }
Get-Item -LiteralPath $destino | Select-Object Name, Length
