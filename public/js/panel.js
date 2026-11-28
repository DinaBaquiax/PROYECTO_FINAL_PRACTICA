document.addEventListener('submit', async function (e) {
  var form = e.target;
  if (!form.dataset.confirmar) return;
  e.preventDefault();
  var r = await Swal.fire({
    title: form.dataset.confirmar, icon: 'warning', showCancelButton: true,
    confirmButtonText: 'Eliminar', cancelButtonText: 'Cancelar', confirmButtonColor: '#dc3545'
  });
  if (r.isConfirmed) form.submit();
});

document.getElementById('alternar').addEventListener('click', function () {
  var html = document.documentElement;
  if (window.matchMedia('(min-width: 992px)').matches) {
    var oculto = html.classList.toggle('menu-oculto');
    try { localStorage.setItem('menuOculto', oculto ? '1' : '0'); } catch (e) {}
  } else {
    html.classList.toggle('menu-abierto');
  }
});

