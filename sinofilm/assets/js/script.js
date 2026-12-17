// ============================================================
// SinoFilm - script.js
// ============================================================
document.addEventListener('DOMContentLoaded', function () {

  // 1. Konfirmasi sebelum submit form yang punya atribut data-confirm
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!confirm(form.getAttribute('data-confirm'))) {
        e.preventDefault();
      }
    });
  });

  // 2. Pratinjau gambar: <input type="file" data-preview="#idGambar">
  document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
      var img = document.querySelector(input.getAttribute('data-preview'));
      if (img && input.files && input.files[0]) {
        img.src = URL.createObjectURL(input.files[0]);
      }
    });
  });

  // 3. Penghitung karakter: <textarea data-maxlength="1000">
  document.querySelectorAll('textarea[data-maxlength]').forEach(function (ta) {
    var max = parseInt(ta.getAttribute('data-maxlength'), 10);
    var info = document.createElement('div');
    info.className = 'form-text text-end';
    ta.parentNode.insertBefore(info, ta.nextSibling);
    function hitung() {
      info.textContent = ta.value.length + ' / ' + max;
      info.style.color = ta.value.length > max ? '#ff4d5e' : '';
    }
    ta.addEventListener('input', hitung);
    hitung();
  });

  // 4. Pesan notifikasi hilang otomatis setelah 5 detik
  setTimeout(function () {
    document.querySelectorAll('.alert-auto').forEach(function (a) {
      if (window.bootstrap) { bootstrap.Alert.getOrCreateInstance(a).close(); }
    });
  }, 5000);

  // 5. Cek konfirmasi password di form registrasi
  var reg = document.getElementById('formRegister');
  if (reg) {
    reg.addEventListener('submit', function (e) {
      var p1 = reg.querySelector('[name="tpass"]').value;
      var p2 = reg.querySelector('[name="tpass2"]').value;
      if (p1 !== p2) {
        e.preventDefault();
        alert('Konfirmasi password tidak sama.');
      }
    });
  }
});
