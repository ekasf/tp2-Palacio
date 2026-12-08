const $ = (id) => document.getElementById(id);

function escaparHtml(texto) {
  const div = document.createElement('div');
  div.textContent = texto ?? '';
  return div.innerHTML;
}

async function cargarSelects() {
  try {
    const [veterinarios, mascotas] = await Promise.all([
      api.listarVeterinarios(),
      api.listarMascotas()
    ]);

    const selVet = $('selectVeterinario');
    selVet.innerHTML = '<option value="">— Elegir —</option>';
    veterinarios.forEach(v => {
      const opt = document.createElement('option');
      opt.value = v.veterinario_id;
      opt.textContent = `${v.nombre} ${v.apellido} (${v.especialidad})`;
      selVet.appendChild(opt);
    });

    const selMascota = $('selectMascota');
    selMascota.innerHTML = '<option value="">— Elegir —</option>';
    mascotas.forEach(m => {
      const opt = document.createElement('option');
      opt.value = m.mascota_id;
      opt.textContent = `${m.nombre} — ${m.especie} (${m.dueno_nombre})`;
      selMascota.appendChild(opt);
    });
  } catch (err) {
    $('resultadoConsulta').className = 'resultado error';
    $('resultadoConsulta').textContent = 'Error al cargar los datos: ' + err.message;
  }
}

$('btnCalcular').addEventListener('click', async () => {
  const veterinario_id = $('selectVeterinario').value;
  const mascota_id = $('selectMascota').value;
  const salida = $('resultadoConsulta');

  if (!veterinario_id || !mascota_id) {
    salida.className = 'resultado error';
    salida.textContent = 'Elegí un veterinario y una mascota.';
    return;
  }

  try {
    const res = await api.calcularConsulta(veterinario_id, mascota_id);
    salida.className = 'resultado';
    salida.textContent =
      `Costo de la consulta: $${Number(res.costo).toLocaleString('es-AR')} ` +
      `(${res.mascota}, especie ${res.especie})`;
  } catch (err) {
    salida.className = 'resultado error';
    salida.textContent = err.message;
  }
});

async function cargarResumen() {
  const panel = $('panelResumen');
  try {
    const r = await api.resumen();

    if (r.total === 0) {
      panel.innerHTML = '<p>Todavía no hay mascotas registradas.</p>';
      return;
    }

        const promedio = Number(r.edadPromedio).toFixed(1);

    panel.innerHTML = `
      <div class="tarjeta">
        <span class="valor">${r.total}</span>
        <span class="etiqueta">Mascotas</span>
      </div>
      <div class="tarjeta">
        <span class="valor">${r.edadMinima}</span>
        <span class="etiqueta">Edad mínima</span>
      </div>
      <div class="tarjeta">
        <span class="valor">${r.edadMaxima}</span>
        <span class="etiqueta">Edad máxima</span>
      </div>
      <div class="tarjeta">
        <span class="valor">${promedio}</span>
        <span class="etiqueta">Edad promedio</span>
      </div>`;
  } catch (err) {
    panel.innerHTML = `<p>Error al cargar el resumen: ${escaparHtml(err.message)}</p>`;
  }
}

cargarSelects();
cargarResumen();
