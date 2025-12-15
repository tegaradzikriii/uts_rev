<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Murid</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
  background-color: #e6f5ec;
  font-family: 'Poppins', sans-serif;
  color: #2f5d50;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

header, footer {
  background: #e6f5ec;
  text-align: center;
  padding: 20px;
  font-weight: 700;
  font-size: 1.5rem;
  border-radius: 15px;
  color: #1e7b5b;
  box-shadow:
    inset 8px 8px 20px #c0d6c5,
    inset -8px -8px 20px #ffffff;
  margin: 10px 0;
}

.neo-card {
  background: #e6f5ec;
  padding: 25px;
  border-radius: 25px;
  box-shadow:
    10px 10px 20px #c0d6c5,
    -10px -10px 20px #ffffff;
  margin-bottom: 20px;
}

.neo-btn {
  background: #e6f5ec;
  border: none;
  border-radius: 12px;
  color: #1e7b5b;
  font-weight: 600;
  padding: 15px 30px;
  box-shadow:
    6px 6px 12px #c0d6c5,
    -6px -6px 12px #ffffff;
  transition: 0.2s;
}

.neo-btn:hover {
  box-shadow:
    inset 6px 6px 12px #c0d6c5,
    inset -6px -6px 12px #ffffff;
  color: #145a43;
}

.btn-circle {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  font-size: 20px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.modal-content {
  background: #e6f5ec;
  border-radius: 20px;
  box-shadow:
    8px 8px 18px #c0d6c5,
    -8px -8px 18px #ffffff;
}

h2, h4 {
  color: #1e7b5b;
}
</style>
</head>

<body class="d-flex flex-column min-vh-100">

<header>
  Dashboard Murid
</header>

<main class="container py-4 flex-grow-1">

<div class="neo-card text-center">
  <h2>Selamat Datang, <?php echo htmlspecialchars($nama); ?></h2>

  <!-- Tanggal & Jam -->
  <div class="my-4">
    <h4 id="tanggal" class="fw-bold"></h4>
    <h2 id="jam" class="fw-bold"></h2>
  </div>

  <!-- Tombol Absen -->
  <form id="absenForm" action="<?= SITE_URL ?>/?url=user/processAbsence" method="POST">
    <input type="hidden" name="jenis_absen" id="jenis_absen" value="<?php echo $next_jenis; ?>">
    <input type="hidden" name="lokasi" id="lokasi">
    <button type="button" id="btnAbsen" class="neo-btn btn-circle mb-4">
      <?php echo $next_status; ?>
    </button>
  </form>

  <!-- Tiga Tombol -->
  <div class="d-flex justify-content-center flex-wrap gap-3">
    <button class="neo-btn" data-toggle="modal" data-target="#izinModal">Izin</button>
    <a href="<?= SITE_URL ?>/?url=user/myAttendance" class="neo-btn">Absenku</a>
    <a href="<?= SITE_URL ?>/?url=auth/logout" class="neo-btn">Logout</a>
  </div>
</div>

<!-- Modal Izin -->
<div class="modal fade" id="izinModal" tabindex="-1" aria-labelledby="izinModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title" id="izinModalLabel">Form Izin</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
      </div>
      <div class="modal-body">
        <form id="izinForm" action="<?= SITE_URL ?>/?url=user/processAbsence" method="POST">
          <input type="hidden" name="jenis_absen" value="3">
          <input type="hidden" name="lokasi" id="lokasiIzin">
          <div class="form-group">
            <label for="ket">Keterangan Izin:</label>
            <textarea name="ket" class="form-control neo-card" required placeholder="Masukkan alasan izin..."></textarea>
          </div>
          <button type="button" class="neo-btn" onclick="getLocationAndSubmit('izinForm', 'lokasiIzin')">Kirim</button>
        </form>
      </div>
    </div>
  </div>
</div>

</main>

<footer>
  &copy; <?= SITE_OWNER ?>
</footer>

<script>
function updateDateTime() {
  const now = new Date();
  const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
  document.getElementById("tanggal").textContent = now.toLocaleDateString('id-ID', options);
  document.getElementById("jam").textContent = now.toLocaleTimeString('id-ID');
}
updateDateTime();
setInterval(updateDateTime, 1000);

function getLocationAndSubmit(formId, lokasiId) {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      function(position) {
        document.getElementById(lokasiId).value = position.coords.latitude + "," + position.coords.longitude;
        document.getElementById(formId).submit();
      },
      function(error) { alert("Gagal mendapatkan lokasi."); }
    );
  } else { alert("Geolocation tidak didukung."); }
}

document.getElementById("btnAbsen").addEventListener("click", function() {
  getLocationAndSubmit("absenForm", "lokasi");
});
</script>

</body>
</html>
