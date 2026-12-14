/* =========================================================
   main.js: cada bloque solo se ejecuta si existen sus elementos
   en la página, así se puede cargar en las cuatro.
   ========================================================= */

/* ---------------------------------------------------------
   DETALLE DE PETICIÓN (peticion.html)
   --------------------------------------------------------- */
(function () {
  var bar = document.getElementById('stickyBar');
  if (!bar) return;

  var fab = document.getElementById('shareFab');
  var populares = document.getElementById('populares');
  var contacto = document.getElementById('contacto');

  /* 1. Móvil/tableta: barra inferior y botón compartir visibles hasta su zona límite */
  function actualizar() {
    var vh = window.innerHeight;
    var barOculta = populares.getBoundingClientRect().top < vh;
    var fabOculto = contacto.getBoundingClientRect().top < vh;
    bar.classList.toggle('is-hidden', barOculta);
    document.body.classList.toggle('pd-no-bar', barOculta);
    fab.classList.toggle('bar-gone', barOculta);
    fab.classList.toggle('is-hidden', fabOculto);
  }
  window.addEventListener('scroll', actualizar, { passive: true });
  window.addEventListener('resize', actualizar);
  actualizar();

  /* 2. Copiar la cuadrícula de compartir al panel inferior (móvil) */
  var grid = document.getElementById('shareGrid');
  var sheetGrid = document.getElementById('shareSheetGrid');
  if (grid && sheetGrid) sheetGrid.innerHTML = grid.innerHTML;

  /* 3. Copiar enlace y compartir nativo */
  document.addEventListener('click', function (e) {
    var copy = e.target.closest('[data-copy]');
    var nat = e.target.closest('[data-native]');
    if (copy) {
      if (navigator.clipboard) navigator.clipboard.writeText(location.href);
      var label = copy.lastChild; var old = label.textContent;
      label.textContent = '¡Copiado!';
      setTimeout(function () { label.textContent = old; }, 1500);
    }
    if (nat && navigator.share) navigator.share({ title: document.title, url: location.href });
  });

  /* 4. Corazón de las opiniones */
  document.querySelectorAll('.pd-like').forEach(function (b) {
    b.addEventListener('click', function () {
      var on = b.classList.toggle('on');
      b.querySelector('i').className = on ? 'bi bi-heart-fill' : 'bi bi-heart';
      var n = b.querySelector('span');
      if (n) n.textContent = parseInt(n.textContent, 10) + (on ? 1 : -1);
    });
  });

  /* 5. Formularios de firma (modal en móvil y columna fija en escritorio) */
  var firmado = false;
  function sumarFirma() {
    if (firmado) return;
    firmado = true;
    document.getElementById('countNum').textContent = '33.203';
  }

  var formModal = document.getElementById('signForm');
    if (formModal && !formModal.dataset.real) formModal.addEventListener('submit', function (e) {
        e.preventDefault();
    if (!formModal.checkValidity()) { formModal.classList.add('was-validated'); return; }
    document.getElementById('signOk').classList.remove('d-none');
    formModal.querySelector('button[type=submit]').disabled = true;
    sumarFirma();
  });

  var formDesk = document.getElementById('signFormDesk');
    if (formDesk && !formDesk.dataset.real) formDesk.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!formDesk.checkValidity()) { formDesk.classList.add('was-validated'); return; }
    document.getElementById('deskOk').classList.remove('d-none');
    document.getElementById('deskBtn').disabled = true;
    sumarFirma();
  });

  /* 6. Ubicación editable (lápiz) */
  var loc = document.getElementById('dloc');
    var locEdit = document.getElementById('locEdit');
    if (locEdit && loc) locEdit.addEventListener('click', function () {
    loc.removeAttribute('readonly');
    loc.focus();
    loc.select();
  });
})();


/* ---------------------------------------------------------
   CREAR PETICIÓN (crear.html)
   --------------------------------------------------------- */
(function () {
  var form = document.getElementById('crearForm');
  if (!form) return;

  var titulo = document.getElementById('titulo');
  var tituloErr = document.getElementById('tituloErr');
  var causa = document.getElementById('causa');
  var causaErr = document.getElementById('causaErr');
  var box = document.querySelector('.cr-editor-box');
  var foto = document.getElementById('foto');
  var fotoEditor = document.getElementById('fotoEditor');
  var imgPrev = document.getElementById('imgPrev');
  var imgBox = document.getElementById('imgBox');

  /* 1. Imagen de cabecera: "Usar mi foto" */
  document.getElementById('btnFoto').addEventListener('click', function () { foto.click(); });
  foto.addEventListener('change', function () {
    var f = foto.files[0];
    if (!f) return;
    imgPrev.src = URL.createObjectURL(f);
    imgPrev.classList.remove('d-none');
    imgBox.classList.add('has-img');
  });

  /* 2. Editor: recordar la selección para insertar imagen/vídeo aunque se abra un diálogo */
  var rango = null;
  function guardarRango() {
    var s = window.getSelection();
    if (s.rangeCount && causa.contains(s.anchorNode)) rango = s.getRangeAt(0);
  }
  function restaurarRango() {
    causa.focus();
    if (rango) {
      var s = window.getSelection();
      s.removeAllRanges();
      s.addRange(rango);
    }
  }
  causa.addEventListener('keyup', guardarRango);
  causa.addEventListener('mouseup', guardarRango);
  causa.addEventListener('blur', guardarRango);

  /* 3. Editor: botones de formato */
  document.querySelectorAll('[data-cmd]').forEach(function (b) {
    b.addEventListener('mousedown', function (e) { e.preventDefault(); });
    b.addEventListener('click', function () {
      var cmd = b.dataset.cmd;
      guardarRango();
      if (cmd === 'createLink') {
        var url = prompt('Dirección del enlace (https://…)');
        if (url) { restaurarRango(); document.execCommand('createLink', false, url); }
      } else if (cmd === 'video') {
        var v = prompt('Pega el enlace del vídeo (https://…)');
        if (v) {
          restaurarRango();
          document.execCommand('insertHTML', false,
            '<p><a href="' + v.replace(/"/g, '') + '" target="_blank" rel="noopener">' + v.replace(/</g, '') + '</a></p>');
        }
      } else if (cmd === 'image') {
        fotoEditor.click();
      } else {
        restaurarRango();
        document.execCommand(cmd, false, b.dataset.val || null);
      }
    });
  });

  fotoEditor.addEventListener('change', function () {
    var f = fotoEditor.files[0];
    if (!f) return;
    restaurarRango();
    document.execCommand('insertImage', false, URL.createObjectURL(f));
    fotoEditor.value = '';
  });

  /* 4. Validación: título obligatorio y causa de al menos 50 caracteres */
  function causaValida() { return causa.textContent.trim().length >= 50; }

  function validar() {
    var tituloOk = titulo.value.trim().length > 0;
    var causaOk = causaValida();

    titulo.classList.toggle('is-invalid', !tituloOk);
    tituloErr.style.display = tituloOk ? 'none' : 'block';

    causaErr.classList.toggle('show', !causaOk);
    box.classList.toggle('is-invalid', !causaOk);

    return tituloOk && causaOk;
  }

  titulo.addEventListener('input', function () {
    titulo.classList.remove('is-invalid');
    tituloErr.style.display = 'none';
  });
  causa.addEventListener('input', function () {
    if (causaValida()) { causaErr.classList.remove('show'); box.classList.remove('is-invalid'); }
  });

    /* 5. Envío real */
    form.addEventListener('submit', function (e) {
        if (!validar()) {
            e.preventDefault();
            var primero = form.querySelector('.is-invalid, .cr-err.show');
            if (primero) primero.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }
        document.getElementById('descripcion').value = causa.innerText.trim();
    });

  /* 6. Vista previa: se rellena al abrir el modal */
  document.getElementById('modalPreview').addEventListener('show.bs.modal', function () {
    document.getElementById('pvTitle').textContent = titulo.value.trim() || 'Tu título único';
    document.getElementById('pvBody').innerHTML =
      causa.innerHTML.trim() || '<em class="text-secondary">Aún no has escrito la causa.</em>';
    var pv = document.getElementById('pvImg');
    if (imgPrev.src && !imgPrev.classList.contains('d-none')) {
      pv.src = imgPrev.src; pv.classList.remove('d-none');
    } else { pv.classList.add('d-none'); }
  });
})();
