<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Riwayat Absen - <?= SITE_NAME ?></title>

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAOVYRIgupAurZup5y1PRh8Ismb1A3lLao"></script>

  <style>
    body { background: #e6f3ec; font-family: "Poppins", sans-serif; }
    header { background: #e6f3ec; padding: 25px 0; box-shadow: inset 8px 8px 16px #c8d8cf, inset -8px -8px 16px #ffffff; margin-bottom: 20px; }
    header h1 { font-weight: 700; color: #2f5d50; letter-spacing: 1px; }

    .neo-card { background: #e6f3ec; border-radius: 20px; padding: 25px; box-shadow: 8px 8px 16px #c8d8cf, -8px -8px 16px #ffffff; }
    .neo-btn { background: #e6f3ec; border-radius: 12px; padding: 10px 20px; color: #2f5d50; border: none; font-weight: 600; box-shadow: 6px 6px 12px #c8d8cf, -6px -6px 12px #ffffff; transition: 0.2s; }
    .neo-btn:hover { color: #1f4439; box-shadow: inset 6px 6px 12px #c8d8cf, inset -6px -6px 12px #ffffff; }
    .neo-input { background: #e6f3ec !important; border-radius: 12px !important; border: none !important; box-shadow: inset 4px 4px 8px #c8d8cf, inset -4px -4px 8px #ffffff; color: #2f5d50; }
    table { border-radius: 15px; overflow: hidden; background: #e6f3ec; box-shadow: 6px 6px 12px #c8d8cf, -6px -6px 12px #ffffff; }
    thead { background: #d6e9dd !important; color: #2f5d50 !important; font-weight: 700; }
    tbody tr:hover { background: #dbeee2 !important; }
    .neo-icon-btn { background: #e6f3ec; border: none; padding: 8px 12px; border-radius: 10px; color: #2f5d50; box-shadow: 4px 4px 10px #c8d8cf, -4px -4px 10px #ffffff; transition: 0.2s; }
    .neo-icon-btn:hover { color: #1f4439; box-shadow: inset 4px 4px 10px #c8d8cf, inset -4px -4px 10px #ffffff; }
    .modal-content { background: #e6f3ec; border-radius: 22px; box-shadow: 8px 8px 18px #c8d8cf, -8px -8px 18px #ffffff; }
    .modal-header { border-bottom: none; color: #2f5d50; font-weight: 600; }
    footer { background: #e6f3ec; box-shadow: inset 8px 8px 16px #c8d8cf, inset -8px -8px 16px #ffffff; padding: 20px 0; margin-top: 30px; color: #2f5d50; font-weight: 600; }
  </style>
</head>

<body>

<header class="text-center">
  <h1>Riwayat Absensi</h1>
</header>

<main class="container my-4">
  <div class="neo-card">
    <h2 class="text-center mb-4" style="color:#2f5d50;">Riwayat Absensi - <?= $nama ?></h2>

    <form method="POST" class="text-center">
      <div class="row justify-content-center">
        <div class="col-6 col-md-3 mb-2">
          <select name="tahun" class="form-control neo-input">
            <?php
            for ($i = $today_year; $i >= $today_year - 5; $i--) {
              $selected = ($i == $selected_year) ? "selected" : "";
              echo "<option value='$i' $selected>$i</option>";
            }
            ?>
          </select>
        </div>
        <div class="col-6 col-md-3 mb-2">
          <select name="bulan" class="form-control neo-input">
            <?php
            $bulan_arr = [
              "01"=>"Januari","02"=>"Februari","03"=>"Maret","04"=>"April",
              "05"=>"Mei","06"=>"Juni","07"=>"Juli","08"=>"Agustus",
              "09"=>"September","10"=>"Oktober","11"=>"November","12"=>"Desember"
            ];
            foreach ($bulan_arr as $key => $value) {
              $sel = ($key == $selected_month) ? "selected" : "";
              echo "<option value='$key' $sel>$value</option>";
            }
            ?>
          </select>
        </div>
        <div class="col-6 col-md-2 mb-2">
          <button type="submit" class="neo-btn btn-block">Tampilkan</button>
        </div>
        <div class="col-6 col-md-2 mb-2">
          <a href="<?= SITE_URL ?>/?url=user/dashboard" class="neo-btn btn-block text-center">Kembali</a>
        </div>
      </div>
    </form>

    <div class="table-responsive mt-4">
      <table class="table">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Jenis Absen</th>
            <th>Jam</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $jenis_absen_map = ["1" => "Masuk", "2" => "Keluar", "3" => "Izin"];
          if (!empty($attendance)) {
            $no = 1;
            foreach ($attendance as $row) {
              echo "
              <tr>
                <td>$no</td>
                <td>{$row['tgl']}</td>
                <td>{$jenis_absen_map[$row['jenis_absen']]}</td>
                <td>{$row['jam']}</td>
                <td>
                  <button class='neo-icon-btn' data-toggle='modal' data-target='#modalDetail'
                    data-nama='$nama'
                    data-nip='$nama'
                    data-jabatan='{$row['jabatan']}'
                    data-jenis='{$jenis_absen_map[$row['jenis_absen']]}'
                    data-tahun='$selected_year'
                    data-bulan='{$bulan_arr[$selected_month]}'
                    data-tanggal='{$row['tgl']}'
                    data-jam='{$row['jam']}'
                    data-lokasi='{$row['lokasi']}'
                    data-keterangan='{$row['ket']}'
                  ><i class='fas fa-eye'></i></button>
                </td>
              </tr>";
              $no++;
            }
          } else {
            echo "<tr><td colspan='5' class='text-center'>Tidak ada data absensi</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<footer class="text-center">&copy; <?= SITE_OWNER ?></footer>

<!-- MODAL DETAIL -->
<div class="modal fade" id="modalDetail">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Absensi</h5>
        <button class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <table class="table">
          <tr><th>Nama</th><td id="modalNama"></td></tr>
          <tr><th>Jabatan</th><td id="modalJabatan"></td></tr>
          <tr><th>Jenis Absen</th><td id="modalJenis"></td></tr>
          <tr><th>Tahun</th><td id="modalTahun"></td></tr>
          <tr><th>Bulan</th><td id="modalBulan"></td></tr>
          <tr><th>Tanggal</th><td id="modalTanggal"></td></tr>
          <tr><th>Jam</th><td id="modalJam"></td></tr>
          <tr><th>Lokasi</th><td id="modalLokasi"></td></tr>
          <tr><th>Peta</th><td><div id="map" style="height:200px;width:100%;border-radius:12px;"></div></td></tr>
          <tr><th>Keterangan</th><td id="modalKeterangan"></td></tr>
        </table>
      </div>
      <div class="modal-footer">
        <button class="neo-btn" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function initMap(lat, lng) {
    var lokasi = { lat: parseFloat(lat), lng: parseFloat(lng) };
    var map = new google.maps.Map(document.getElementById("map"), { zoom: 15, center: lokasi });
    new google.maps.Marker({ position: lokasi, map: map });
  }

  $("#modalDetail").on("show.bs.modal", function(event) {
    var btn = $(event.relatedTarget);
    $("#modalNama").text(btn.data("nama"));
    $("#modalJabatan").text(btn.data("jabatan"));
    $("#modalJenis").text(btn.data("jenis"));
    $("#modalTahun").text(btn.data("tahun"));
    $("#modalBulan").text(btn.data("bulan"));
    $("#modalTanggal").text(btn.data("tanggal"));
    $("#modalJam").text(btn.data("jam"));
    $("#modalLokasi").text(btn.data("lokasi"));
    $("#modalKeterangan").text(btn.data("keterangan"));
    var loc = btn.data("lokasi").split(",");
    if (loc.length === 2) {
      initMap(loc[0], loc[1]);
    }
  });
</script>

</body>
</html>
