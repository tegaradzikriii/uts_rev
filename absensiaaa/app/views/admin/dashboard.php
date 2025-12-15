<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #e6f5ec;
  color: #2f5d50;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

header, footer {
  background: #e6f5ec;
  color: #1e7b5b;
  text-align: center;
  padding: 20px;
  font-weight: 700;
  border-radius: 15px;
  box-shadow: inset 8px 8px 20px #c0d6c5, inset -8px -8px 20px #ffffff;
  margin: 10px;
}

.neo-card {
  background: #e6f5ec;
  border-radius: 20px;
  padding: 25px;
  text-align: center;
  box-shadow: 10px 10px 20px #c0d6c5, -10px -10px 20px #ffffff;
  transition: 0.3s;
}

.neo-card:hover {
  box-shadow: inset 10px 10px 20px #c0d6c5, inset -10px -10px 20px #ffffff;
}

.neo-card h5 {
  font-weight: 600;
  color: #1e7b5b;
}

.neo-card p {
  font-size: 2rem;
  font-weight: 700;
  color: #2f5d50;
}

.neo-btn {
  background: #e6f5ec;
  border: none;
  padding: 12px;
  border-radius: 14px;
  color: #1e7b5b;
  font-weight: 700;
  box-shadow: 8px 8px 18px #c0d6c5, -8px -8px 18px #ffffff;
  transition: 0.3s;
  text-decoration: none;
  display: block;
}

.neo-btn:hover {
  box-shadow: inset 8px 8px 18px #c0d6c5, inset -8px -8px 18px #ffffff;
  color: #1e7b5b;
}

.btn-logout {
  background: #27ae60 !important;
  color: white !important;
}

.btn-logout:hover {
  color: white !important;
}
</style>
</head>
<body class="d-flex flex-column min-vh-100">

<header>Dashboard Admin</header>

<main class="container my-4 flex-grow-1">

  <div class="text-center mb-4">
    <h4 id="tanggal"></h4>
    <h2 id="jam"></h2>
  </div>

  <!-- CARD -->
  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5">
    <div class="col">
      <div class="neo-card">
        <h5>Absen Masuk</h5>
        <p><?= $total_masuk ?></p>
      </div>
    </div>
    <div class="col">
      <div class="neo-card">
        <h5>Absen Keluar</h5>
        <p><?= $total_keluar ?></p>
      </div>
    </div>
    <div class="col">
      <div class="neo-card">
        <h5>Izin</h5>
        <p><?= $total_izin ?></p>
      </div>
    </div>
    <div class="col">
      <div class="neo-card">
        <h5>Total Santri</h5>
        <p><?= $total_karyawan ?></p>
      </div>
    </div>
  </div>

  <!-- BUTTONS -->
<div class="row g-3 mb-5">

    <div class="col-md-3">
      <a href="<?= SITE_URL ?>/?url=admin/dataUser" class="neo-btn text-center">📄 Data Murid</a>
    </div>

    <div class="col-md-3">
      <a href="<?= SITE_URL ?>/?url=admin/attendanceHistory" class="neo-btn text-center">🗂 Data Absensi</a>
    </div>

    <div class="col-md-3">
        <a href="<?= SITE_URL ?>/?url=admin/inputKeluar" class="neo-btn text-center">
            ⏳ Input Absen Keluar
        </a>
    </div>

    <div class="col-md-3">
      <form action="<?= SITE_URL ?>/?url=auth/logout" method="POST">
        <button type="submit" class="neo-btn btn-logout w-100">🚪 Logout</button>
      </form>
    </div>
</div>

</main>

<footer>© <?= SITE_OWNER ?></footer>

<script>
function updateDateTime() {
  const now = new Date();
  document.getElementById("tanggal").textContent =
    now.toLocaleDateString('id-ID', { weekday:'long', day:'numeric', month:'long', year:'numeric' });
  document.getElementById("jam").textContent =
    now.toLocaleTimeString('id-ID');
}
updateDateTime();
setInterval(updateDateTime, 1000);
</script>

</body>
</html>
