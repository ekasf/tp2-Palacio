let mascotasCache = [];

const $ = (id) => document.getElementById(id);

function mostrarMensaje(texto, tipo) {
  const msg = $('mensajeForm');
  msg.className = 'mensaje ' + (tipo || '');
  msg.textContent = texto;
}

function limpiarMensaje() {
  const msg = $('mensajeForm');
  msg.className = 'mensaje';
  msg.textContent = '';
}

function escaparHtml(texto) {
  const div = document.createElement('div');
  div.textContent = texto ?? '';
  return div.innerHTML;
}

async function cargarMascotas() {
  const tbody = $('tablaMascotas');
  const filtros = {
    nombre: $('buscarMascota').value.trim(),
    especie: $('filtroEspecie').value
  };

  try {
    const lista = await api.listarMascotas(filtros);
    mascotasCache = lista;
    tbody.innerHTML = '';

    if (lista.length === 0) {
      tbody.innerHTML = '<tr><td colspan="6">No se encontraron mascotas.</td></tr>';
      return;
    }

    lista.forEach(m => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${m.mascota_id}</td>
        <td>${escaparHtml(m.nombre)}</td>
        <td>${escaparHtml(m.especie)}</td>
        <td>${m.edad}</td>
        <td>${escaparHtml(m.dueno_nombre)}</td>
        <td>
          <button type="button" data-editar="${m.mascota_id}">Editar</button>
          <button type="button" class="peligro" data-eliminar="${m.mascota_id}">Eliminar</button>
        </td>`;
      tbody.appendChild(tr);
    });
  } catch (err) {
    tbody.innerHTML = `<tr><td colspan="6">Error al cargar: ${escaparHtml(err.message)}</td></tr>`;
  }
}

$('tablaMascotas').addEventListener('click', async (e) => {
  const btnEditar = e.target.closest('[data-editar]');
  const btnEliminar = e.target.closest('[data-eliminar]');

  if (btnEditar) {
    const id = Number(btnEditar.dataset.editar);
    const m = mascotasCache.find(x => x.mascota_id === id);
    if (m) cargarEnFormulario(m);
  }

  if (btnEliminar) {
    const id = Number(btnEliminar.dataset.eliminar);
    const m = mascotasCache.find(x => x.mascota_id === id);
    const nombre = m ? m.nombre : 'esta mascota';

    if (!confirm(`¿Eliminar a ${nombre}? Esta acción no se puede deshacer.`)) return;

    try {
      await api.eliminarMascota(id);
      await cargarMascotas();
      mostrarMensaje('Mascota eliminada.', 'ok');
    } catch (err) {
      mostrarMensaje(err.message, 'error');
    }
  }
});

async function cargarDuenos() {
  const tbody = $('tablaDuenos');
  const apellido = $('buscarDueno').value.trim();

  try {
    const lista = await api.listarDuenos(apellido);
    tbody.innerHTML = '';

    if (lista.length === 0) {
      tbody.innerHTML = '<tr><td colspan="6">No se encontraron dueños.</td></tr>';
      return;
    }

    lista.forEach(d => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${d.dueno_id}</td>
        <td>${escaparHtml(d.nombre)}</td>
        <td>${escaparHtml(d.apellido)}</td>
        <td>${escaparHtml(d.email)}</td>
        <td>${escaparHtml(d.telefono)}</td>
        <td>${escaparHtml(d.direccion)}</td>`;
      tbody.appendChild(tr);
    });
  } catch (err) {
    tbody.innerHTML = `<tr><td colspan="6">Error al cargar: ${escaparHtml(err.message)}</td></tr>`;
  }
}

async function cargarSelectDuenos() {
  const select = $('dueno_id');
  try {
    const lista = await api.listarDuenos();
    select.innerHTML = '<option value="">— Elegir —</option>';
    lista.forEach(d => {
      const opt = document.createElement('option');
      opt.value = d.dueno_id;
      opt.textContent = `${d.nombre} ${d.apellido}`;
      select.appendChild(opt);
    });
  } catch (err) {
    select.innerHTML = '<option value="">Error al cargar dueños</option>';
  }
}

function validarFormulario(datos) {
  const errores = [];

  if (datos.nombre === '') {
    errores.push('El nombre de la mascota no puede estar vacío.');
  }
  if (!['perro', 'gato', 'ave', 'exotico'].includes(datos.especie)) {
    errores.push('Elegí una especie válida.');
  }
  if (!Number.isInteger(datos.edad) || datos.edad < 0 || datos.edad > 30) {
    errores.push('La edad debe ser un entero entre 0 y 30.');
  }
  if (!datos.dueno_id) {
    errores.push('Elegí un dueño.');
  }

  return errores;
}

function cargarEnFormulario(m) {
  $('mascota_id').value = m.mascota_id;
  $('nombre').value = m.nombre;
  $('especie').value = m.especie;
  $('edad').value = m.edad;
  $('dueno_id').value = m.dueno_id;

  $('tituloForm').textContent = `Editar mascota #${m.mascota_id}`;
  $('btnGuardar').textContent = 'Guardar cambios';
  $('btnCancelar').classList.remove('oculto');
  limpiarMensaje();
  $('nombre').focus();
}

function salirDeEdicion() {
  $('formMascota').reset();
  $('mascota_id').value = '';
  $('tituloForm').textContent = 'Alta de mascota';
  $('btnGuardar').textContent = 'Registrar';
  $('btnCancelar').classList.add('oculto');
  limpiarMensaje();
}

$('formMascota').addEventListener('submit', async function (e) {
  e.preventDefault();

  const id = $('mascota_id').value;
  const datos = {
    nombre: $('nombre').value.trim(),
    especie: $('especie').value,
    edad: parseInt($('edad').value, 10),
    dueno_id: parseInt($('dueno_id').value, 10)
  };

  const errores = validarFormulario(datos);
  if (errores.length > 0) {
    mostrarMensaje(errores.join(' '), 'error');
    return;
  }

  try {
    if (id) {
      datos.mascota_id = Number(id);
      await api.modificarMascota(datos);
      mostrarMensaje(`Mascota #${id} modificada.`, 'ok');
    } else {
      const res = await api.crearMascota(datos);
      mostrarMensaje(`Mascota registrada con ID ${res.mascota_id}.`, 'ok');
    }

    salirDeEdicion();
    await cargarMascotas();
  } catch (err) {
    mostrarMensaje(err.message, 'error');
  }
});

$('btnCancelar').addEventListener('click', salirDeEdicion);

let temporizadorMascota = null;
$('buscarMascota').addEventListener('input', () => {
  clearTimeout(temporizadorMascota);
  temporizadorMascota = setTimeout(cargarMascotas, 300);
});

$('filtroEspecie').addEventListener('change', cargarMascotas);

let temporizadorDueno = null;
$('buscarDueno').addEventListener('input', () => {
  clearTimeout(temporizadorDueno);
  temporizadorDueno = setTimeout(cargarDuenos, 300);
});

cargarSelectDuenos();
cargarMascotas();
cargarDuenos();
