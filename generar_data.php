<?php
// Script automático para generar data.json del revistero
// Escanea la carpeta /revistas y crea JSON con portadas y fechas

$baseUrl = 'https://netlogyc.co/revistero';
$revistasDir = __DIR__ . '/revistas';
$dataFile = __DIR__ . '/data.json';

if (!is_dir($revistasDir)) {
    die("❌ No existe la carpeta 'revistas/'");
}

$archivos = glob($revistasDir . '/*.pdf');
$revistas = [];

foreach ($archivos as $pdfPath) {
    $fileName = basename($pdfPath); // ejemplo: revista-policia-nacional-edicion-1.pdf
    $titulo = ucwords(str_replace(['-', '_', '.pdf'], [' ', ' ', ''], $fileName));
    $fecha = date("Y-m-d", filemtime($pdfPath)); // fecha del archivo
    $portada = str_replace('.pdf', '.png', "$baseUrl/covers/$fileName");

    $revistas[] = [
        'titulo'  => $titulo,
        'archivo' => "$baseUrl/revistas/$fileName",
        'fecha'   => $fecha,
        'portada' => $portada
    ];
}

// Ordenar por fecha descendente
usort($revistas, fn($a, $b) => strcmp($b['fecha'], $a['fecha']));

// Guardar JSON
file_put_contents($dataFile, json_encode($revistas, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

echo "✅ data.json actualizado con " . count($revistas) . " revistas.\n";
