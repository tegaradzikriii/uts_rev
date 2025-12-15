<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Absensi Santri</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

.neo-input {
  background: #e6f5ec !important;
  border: none;
  border-radius: 12px;
  box-shadow:
    inset 5px 5px 10px #c0d6c5,
    inset -5px -5px 10px #ffffff;
}

.neo-btn {
  background: #e6f5ec;
  border: none;
  padding: 10px;
  border-radius: 12px;
  color: #1e7b5b;
  font-weight: 600;
  width: 100%;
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

table {
  background: #e6f5ec;
  border-radius: 15px;
  overflow: hidden;
  box-shadow:
    10px 10px 20px #c0d6c5,
    -10px -10px 20px #ffffff;
}

thead {
  background: #1e7b5b !important;
  color: white;
}

.modal-content {
  background: #e6f5ec;
  border-radius: 20px;
  box-shadow:
    8px 8px 18px #c0d6c5,
    -8px -8px 18px #ffffff;
}
</style>
</head>

<body class="d-flex flex-column min-vh-100">

<!-- HEADER -->
<header>
  Data Absensi Santri
</header>

<main class="container py-4 flex-grow-1">

<h3 class="text-center mb-4" style="color:#1e7b5b;">Riwayat Absensi</h3>

<!-- FILTER BOX -->
<div class="neo-card mb-4">
  <form method="POST">
    <div class="row text-center">
      <div class="col-md-2 mb-2">
        <select name="nip" class="form-control neo-input">
          <option value="">Semua Santri</option>
          <?php $jenis_absen_map = ["1" => "Masuk", "2" => "Keluar", "3" => "Izin"]; ?>
          <?php $bulan_map = ["1" => "Januari", "2" => "Februari", "3" => "Maret", "4" => "April", "5" => "Mei", "6" => "Juni", "7" => "Juli", "8" => "Agustus", "9" => "September", "10" => "Oktober", "11" => "November", "12" => "Desember"]; ?>
          <?php foreach ($users as $user): ?>
            <option value="<?= $user['nip'] ?>" <?= $user['nip'] == $filters['nip'] ? 'selected' : '' ?>><?= $user['nama'] ?> (<?= $user['nip'] ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-2 mb-2">
        <select name="jenis_absen" class="form-control neo-input">
          <option value="">Semua Jenis</option>
          <?php foreach ($jenis_absen_map as $k=>$v): ?>
            <option value="<?= $k ?>" <?= $k == $filters['jenis_absen'] ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-2 mb-2">
        <select name="tahun" class="form-control neo-input">
          <option value="">Semua Tahun</option>
          <?php foreach ($years as $year): ?>
            <option value="<?= $year['thn'] ?>" <?= $year['thn'] == $filters['thn'] ? 'selected' : '' ?>><?= $year['thn'] ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-2 mb-2">
        <select name="bulan" class="form-control neo-input">
          <option value="">Semua Bulan</option>
          <?php foreach ($bulan_map as $k=>$v): ?>
            <option value="<?= $k ?>" <?= $k == $filters['bln'] ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-2 mb-2">
        <select name="tanggal" class="form-control neo-input">
          <option value="">Semua Tanggal</option>
          <?php for($i=1;$i<=31;$i++): ?>
            <option value="<?= $i ?>" <?= $i == $filters['tgl'] ? 'selected' : '' ?>><?= $i ?></option>
          <?php endfor; ?>
        </select>
      </div>

      <div class="col-md-1 mb-2">
        <button type="submit" class="neo-btn">Filter</button>
      </div>

      <div class="col-md-1 mb-2">
        <a href="<?= SITE_URL ?>/?url=admin/dashboard" class="neo-btn">Kembali</a>
      </div>
    </div>
  </form>
</div>

<!-- TABLE -->
<div class="table-responsive">
  <table class="table text-center">
    <thead>
      <tr>
        <th>No</th>
        <th>NIP</th>
        <th>Nama</th>
        <th>Jenis</th>
        <th>Jam</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no=1;
      if (!empty($attendance)) {
        foreach($attendance as $row):
      ?>
          <tr>
            <td><?= $no ?></td>
            <td><?= $row['nip'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $jenis_absen_map[$row['jenis_absen']] ?></td>
            <td><?= $row['jam'] ?></td>
            <td>
              <button class='btn btn-sm btn-info neo-btn' 
                data-toggle='modal' data-target='#modalDetail'
                data-nama='<?= $row['nama'] ?>'
                data-nip='<?= $row['nip'] ?>'
                data-jabatan='<?= $row['jabatan'] ?>'
                data-jenis='<?= $jenis_absen_map[$row['jenis_absen']] ?>'
                data-tahun='<?= $row['thn'] ?>'
                data-bulan='<?= $bulan_map[$row['bln']] ?>'
                data-tanggal='<?= $row['tgl'] ?>'
                data-jam='<?= $row['jam'] ?>'
                data-lokasi='<?= $row['lokasi'] ?>'
                data-keterangan='<?= $row['ket'] ?>'
              >Detail</button>
            </td>
          </tr>
      <?php
          $no++;
        endforeach;
      } else {
      ?>
        <tr><td colspan='6'>Tidak ada data absensi</td></tr>
      <?php
      }
      ?>
    </tbody>
  </table>
</div>

</main>

<!-- MODAL DETAIL ABSENSI -->
<div class="modal fade" id="modalDetail" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">

      <div class="modal-header">
        <h5 class="modal-title">Detail Absensi</h5>
        <button type="button" class="close" data-dismiss="modal">×</button>
      </div>

      <div class="modal-body">

        <table class="table table-borderless">
          <tr><th>Nama</th><td id="d_nama"></td></tr>
          <tr><th>NIP</th><td id="d_nip"></td></tr>
          <tr><th>Jabatan</th><td id="d_jabatan"></td></tr>
          <tr><th>Jenis Absen</th><td id="d_jenis"></td></tr>
          <tr><th>Tanggal</th><td id="d_tanggal"></td></tr>
          <tr><th>Jam</th><td id="d_jam"></td></tr>
          <tr><th>Lokasi</th><td id="d_lokasi"></td></tr>
          <tr><th>Keterangan</th><td id="d_keterangan"></td></tr>
        </table>

      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary neo-btn" data-dismiss="modal">Tutup</button>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>

<script>
$('#modalDetail').on('show.bs.modal', function (event) {
    var btn = $(event.relatedTarget);

    $('#d_nama').text(btn.data('nama'));
    $('#d_nip').text(btn.data('nip'));
    $('#d_jabatan').text(btn.data('jabatan'));
    $('#d_jenis').text(btn.data('jenis'));

    let tanggal = btn.data('tanggal') + ' ' + btn.data('bulan') + ' ' + btn.data('tahun');
    $('#d_tanggal').text(tanggal);

    $('#d_jam').text(btn.data('jam'));
    $('#d_lokasi').text(btn.data('lokasi'));
    $('#d_keterangan').text(btn.data('keterangan'));
});
</script>

<footer>
  © <?= SITE_OWNER ?>
</footer>

</body>
</html>
