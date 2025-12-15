<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <title>Tambah Data Santri</title>
</head>

<body class="bg-light d-flex flex-column min-vh-100">
  <header class="bg-primary text-white text-center py-3">
    <h1>Input Data Santri Baru</h1>
  </header>

  <div class="container my-5">
    <h2>Data Baru</h2>
    <form method="POST" action="<?= SITE_URL ?>/?url=admin/addUser">
      <div class="row mb-3">
        <label class="col-sm-3 col-form-label">NIP</label>
        <div class="col-sm-6">
          <input type="text" class="form-control" name="nip" required>
        </div>
      </div>
      <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Password</label>
        <div class="col-sm-6">
          <input type="text" class="form-control" name="password" required>
        </div>
      </div>
      <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Nama</label>
        <div class="col-sm-6">
          <input type="text" class="form-control" name="nama" required>
        </div>
      </div>
      <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Jabatan</label>
        <div class="col-sm-6">
          <input type="text" class="form-control" name="jabatan" required>
        </div>
      </div>
      <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Jenis User</label>
        <div class="col-sm-6">
          <select class="form-control" name="jenis_user" required>
            <option value="">Pilih Jenis User</option>
            <option value="1">Guru</option>
            <option value="2">Santri</option>
          </select>
        </div>
      </div>

      <div class="row mb-3">
        <div class="offset-sm-3 col-sm-3 d-grid">
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
        <div class="col-sm-3 d-grid">
          <a class="btn btn-outline-primary" href="<?= SITE_URL ?>/?url=admin/dataUser" role="button">Cancel</a>
        </div>
      </div>
    </form>
  </div>
</body>

</html>
