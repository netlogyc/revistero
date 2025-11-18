<?php
// Revistero Digital Moderno (versión Drupal compatible)
// ---------------------------------------------

$dataFile = __DIR__ . '/data.json';
$revistas = [];

if (file_exists($dataFile)) {
    $revistas = json_decode(file_get_contents($dataFile), true);
    if (!is_array($revistas)) $revistas = [];
}

// Ordenar por fecha descendente
usort($revistas, fn($a, $b) => strcmp($b['fecha'] ?? '', $a['fecha'] ?? ''));
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Revistero Digital</title>

<!-- Tailwind CSS vía CDN (válido para Drupal) -->
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/style.css">

<style>
  .fade-enter { opacity: 0; transition: opacity 0.3s ease-in; }
  .fade-enter-active { opacity: 1; }
</style>
</head>

<body class="bg-gray-50 text-gray-900">
  <div class="max-w-7xl mx-auto p-6">
    <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
      <h1 class="text-3xl font-bold">Revistero Digital</h1>
      <p class="text-sm text-gray-600 mt-2 sm:mt-0">Explora las ediciones anteriores y descárgalas fácilmente</p>
    </header>

    <!-- Controles -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
      <div class="flex items-center gap-3 w-full md:w-1/2">
        <input id="search" type="search" placeholder="Buscar por título..." class="w-full p-3 border rounded shadow-sm" />
      </div>
      <div class="flex items-center gap-3">
        <select id="yearFilter" class="p-3 border rounded shadow-sm">
          <option value="">Todos los años</option>
        </select>
        <button id="refreshBtn" class="px-4 py-2 bg-blue-600 text-white rounded shadow hover:bg-blue-700">Refrescar índice</button>
      </div>
    </div>

    <!-- Grid -->
    <main>
      <div id="grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"></div>
    </main>

    <!-- Modal PDF -->
    <div id="pdfModal" class="fixed inset-0 bg-black bg-opacity-60 hidden items-center justify-center z-50">
      <div class="bg-white max-w-5xl w-full h-[80vh] rounded overflow-hidden flex flex-col">
        <div class="flex items-center justify-between p-3 border-b bg-gray-100">
          <span class="font-semibold">Visor PDF</span>
          <button id="closeModal" class="px-3 py-1 bg-red-500 text-white rounded">Cerrar</button>
        </div>
        <iframe id="pdfFrame" src="" class="w-full h-full border-0 flex-1"></iframe>
      </div>
    </div>
  </div>

  <script>
  // --- CONFIGURACIÓN ---
  const BASE_URL = window.location.origin + window.location.pathname.replace(/\/$/, '');
  const REVISTAS = <?php echo json_encode($revistas, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>;
  const grid = document.getElementById("grid");
  const searchInput = document.getElementById("search");
  const yearFilter = document.getElementById("yearFilter");
  const refreshBtn = document.getElementById("refreshBtn");
  const modal = document.getElementById("pdfModal");
  const pdfFrame = document.getElementById("pdfFrame");
  const closeModal = document.getElementById("closeModal");

  const DEFAULT_COVER = "assets/default-cover.jpg";

  // --- Render principal ---
  function renderRevistas(list) {
      grid.innerHTML = "";
      if (!list.length) {
          grid.innerHTML = `<p class='text-gray-500 col-span-full text-center'>No se encontraron resultados.</p>`;
          return;
      }
      list.forEach(r => {
          const portada = r.portada && r.portada.trim() !== "" 
              ? r.portada 
              : DEFAULT_COVER;

          const card = document.createElement("div");
          card.className = "bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition fade-enter";
          card.innerHTML = `
              <img src="${portada}" alt="Portada de ${r.titulo}" class="w-full h-56 object-cover" onerror="this.src='${DEFAULT_COVER}'">
              <div class="p-4 text-center">
                  <h2 class="font-semibold text-lg mb-1">${r.titulo}</h2>
                  <p class="text-sm text-gray-500 mb-3">${r.fecha}</p>
                  <div class="flex justify-center gap-2">
                      <a href="${r.archivo}" target="_blank" class="bg-blue-600 text-white px-3 py-2 rounded text-sm hover:bg-blue-700">Ver PDF</a>
                      <a href="${r.archivo}" download class="bg-green-600 text-white px-3 py-2 rounded text-sm hover:bg-green-700">Descargar</a>
                      <button class="bg-gray-200 text-sm px-3 py-2 rounded hover:bg-gray-300" onclick="verInline('${r.archivo}')">Ver inline</button>
                  </div>
              </div>`;
          grid.appendChild(card);
          requestAnimationFrame(() => card.classList.add("fade-enter-active"));
      });
  }

  // --- Modal PDF ---
  function verInline(file) {
      pdfFrame.src = file;
      modal.classList.remove("hidden");
      modal.classList.add("flex");
  }
  closeModal.onclick = () => {
      modal.classList.add("hidden");
      pdfFrame.src = "";
  }

  // --- Filtros ---
  function filtrar() {
      const query = searchInput.value.toLowerCase();
      const year = yearFilter.value;
      const result = REVISTAS.filter(r => {
          const matchesTitle = r.titulo.toLowerCase().includes(query);
          const matchesYear = !year || (r.fecha || "").startsWith(year);
          return matchesTitle && matchesYear;
      });
      renderRevistas(result);
  }

  searchInput.addEventListener("input", filtrar);
  yearFilter.addEventListener("change", filtrar);

  // --- Filtro de años ---
  const years = [...new Set(REVISTAS.map(r => (r.fecha || "").split("-")[0]))].sort((a,b)=>b-a);
  years.forEach(y => {
      if(y) {
          const opt = document.createElement("option");
          opt.value = y; opt.textContent = y;
          yearFilter.appendChild(opt);
      }
  });

  // --- Refrescar índice ---
  refreshBtn.addEventListener("click", async () => {
      refreshBtn.textContent = "Actualizando...";
      try {
          const res = await fetch("data.json?nocache=" + Date.now());
          if (!res.ok) throw new Error("Error al cargar data.json");
          const nuevaData = await res.json();
          REVISTAS.length = 0;
          nuevaData.forEach(r => REVISTAS.push(r));
          filtrar();
      } catch (e) {
          alert("No se pudo actualizar el índice");
          console.error(e);
      }
      refreshBtn.textContent = "Refrescar índice";
  });

  // --- Inicialización ---
  renderRevistas(REVISTAS);
  </script>
</body>
</html>
