const API = '../backend/api';

async function pedir(url, opciones = {}) {
  const resp = await fetch(url, opciones);
  let datos = null;
  try {
    datos = await resp.json();
  } catch (e) {
    throw new Error('El servidor no devolvió JSON válido.');
  }
  if (!resp.ok) {
    throw new Error(datos.error || `Error ${resp.status}`);
  }
  return datos;
}

const api = {
  listarMascotas(filtros = {}) {
    const params = new URLSearchParams();
    if (filtros.nombre)   params.append('nombre', filtros.nombre);
    if (filtros.especie)  params.append('especie', filtros.especie);
    if (filtros.dueno_id) params.append('dueno_id', filtros.dueno_id);
    return pedir(`${API}/mascotas.php?${params.toString()}`);
  },

  crearMascota(datos) {
    return pedir(`${API}/mascotas.php`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(datos)
    });
  },

  modificarMascota(datos) {
    return pedir(`${API}/mascotas.php`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(datos)
    });
  },

  eliminarMascota(mascota_id) {
    return pedir(`${API}/mascotas.php`, {
      method: 'DELETE',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ mascota_id })
    });
  },

  listarDuenos(apellido = '') {
    const params = new URLSearchParams();
    if (apellido) params.append('apellido', apellido);
    return pedir(`${API}/duenos.php?${params.toString()}`);
  },

  listarVeterinarios() {
    return pedir(`${API}/veterinarios.php`);
  },

  calcularConsulta(veterinario_id, mascota_id) {
    const params = new URLSearchParams({ veterinario_id, mascota_id });
    return pedir(`${API}/consulta.php?${params.toString()}`);
  },

  resumen() {
    return pedir(`${API}/resumen.php`);
  }
};
