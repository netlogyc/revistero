REVISTERO-MEDIA - Paquete para subir a /revistero-media

Qué contiene:
- index.php          -> Página principal (lista, filtros, visor inline)
- generate_json.php  -> Escanea /revistas y /covers y genera data.json
- data.json          -> Índice de revistas (puede generarse ejecutando generate_json.php)
- assets/            -> CSS, JS y default-cover.jpg
- revistas/          -> Carpeta donde debes subir tus archivos .pdf
- covers/            -> Carpeta donde puedes subir portadas .jpg (mismo nombre que el pdf)

Pasos para poner en producción:
1) Sube la carpeta 'revistero-media' a la raíz pública de tu Drupal (ej: /var/www/html/drupal/revistero-media)
2) Ajustes (sólo si cambias la estructura):
   - generate_json.php: modificar $dir o $coverDir si no usas 'revistas' o 'covers'
   - index.php: comprueba rutas a assets (por defecto './assets/')
3) Subir PDFs a revistero-media/revistas/
   - Recomendado: nombrar archivos con formato legible, p.ej: "2021-01_revista-enero.pdf"
   - Si quieres, sube portadas con el mismo nombre y extensión .jpg en carpeta covers
4) Generar índice:
   - Desde línea de comandos (recomendado): php /ruta/a/revistero-media/generate_json.php
   - O desde navegador: https://tusitio.com/revistero-media/generate_json.php
5) Visitar: https://tusitio.com/revistero-media/index.php

Integración en Drupal:
- Crea una subpágina (ruta /revistero) y embebe con un iframe:
  <iframe src="/revistero-media/index.php" style="width:100%; height:100vh; border:none;"></iframe>

Notas de compatibilidad:
- Tailwind se carga por CDN en index.php (https://cdn.tailwindcss.com). Si tu Drupal no permite CDN, compila Tailwind y coloca el CSS en assets/style.css y quita el script CDN.
- Si el sitio utiliza CSP estricto, autoriza la carga del CDN o sirve Tailwind localmente.
- Para mejorar rendimiento en producción, ejecuta generate_json.php cada vez que subas archivos (o crea un cron).

Seguridad:
- Asegúrate de permisos correctos en carpetas: webserver user debe poder leer archivos y ejecutar generate_json.php si lo usas vía CLI.
- Si algunos PDFs deben ser privados, agrega control en index.php o mueve PDFs fuera del docroot y crea un endpoint con autorización.

Cambios rápidos de rutas:
- generate_json.php: $dir y $coverDir
- index.php: rutas en <link> y <script> si cambias assets/

Contacto:
- Si quieres, te adapto el diseño, añado paginación y un visor PDF.js profesional.
