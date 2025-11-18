// assets/revistero.js - client side interactions: search, year filter, modal view
document.addEventListener('DOMContentLoaded', function(){
  const data = window.dataFromServer || [];
  const search = document.getElementById('search');
  const yearFilter = document.getElementById('yearFilter');
  const refreshBtn = document.getElementById('refreshBtn');
  const grid = document.getElementById('grid');

  // Populate years
  const years = Array.from(new Set(data.map(d => (d.fecha||'').slice(0,4)).filter(Boolean))).sort().reverse();
  years.forEach(y => {
    const opt = document.createElement('option');
    opt.value = y; opt.textContent = y;
    yearFilter.appendChild(opt);
  });

  const render = () => {
    const q = (search.value||'').toLowerCase();
    const y = yearFilter.value;
    grid.innerHTML = '';
    const filtered = data.filter(d => {
      const title = (d.titulo||'').toLowerCase();
      const year = (d.fecha||'').slice(0,4);
      return title.includes(q) && (y === '' || year === y);
    });
    if (filtered.length === 0) {
      grid.innerHTML = '<div class="col-span-full text-center text-gray-500">No se encontraron resultados</div>';
      return;
    }
    filtered.forEach(item => {
      const div = document.createElement('article');
      div.className = 'bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition';
      div.innerHTML = `
        <img loading="lazy" class="w-full h-56 object-cover" src="${item.portada}" alt="${item.titulo}">
        <div class="p-4">
          <h2 class="font-semibold text-lg card-title">${item.titulo}</h2>
          <p class="text-sm text-gray-500">${item.fecha}</p>
          <div class="mt-3 flex gap-3">
            <a class="px-3 py-2 bg-indigo-600 text-white rounded text-sm" href="${item.archivo}" target="_blank" rel="noopener">Ver</a>
            <a class="px-3 py-2 bg-green-600 text-white rounded text-sm" href="${item.archivo}" download>Descargar</a>
            <button class="px-3 py-2 bg-gray-200 text-sm rounded open-pdf" data-file="${item.archivo}">Ver inline</button>
          </div>
        </div>`;
      grid.appendChild(div);
    });
    // bind inline view buttons
    document.querySelectorAll('.open-pdf').forEach(b => {
      b.onclick = (e) => {
        const file = e.currentTarget.dataset.file;
        openPdfInline(file);
      };
    });
  };

  function openPdfInline(file) {
    const modal = document.getElementById('pdfModal');
    const frame = document.getElementById('pdfFrame');
    frame.src = file;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }
  document.getElementById('closeModal').addEventListener('click', () => {
    document.getElementById('pdfModal').classList.add('hidden');
    document.getElementById('pdfFrame').src = '';
  });

  search.addEventListener('input', render);
  yearFilter.addEventListener('change', render);
  refreshBtn.addEventListener('click', function(){
    // call generate_json.php to refresh index (if server allows)
    fetch('generate_json.php').then(r => r.text()).then(t => {
      console.log(t);
      location.reload();
    }).catch(e => {
      alert('No se pudo regenerar data.json desde el navegador. Ejecuta generate_json.php por consola o desde el servidor.');
    });
  });

  render();
});
