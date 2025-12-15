<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Santri</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* =========================
   NEUMORPHISM GREEN THEME
========================= */
body {
  background-color: #e6f5ec;
  font-family: 'Poppins', sans-serif;
  color: #2f5d50;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

header {
  background: #e6f5ec;
  color: #1e7b5b;
  text-align: center;
  padding: 20px;
  font-weight: 700;
  font-size: 1.8rem;
  border-radius: 15px;
  box-shadow:
    inset 8px 8px 20px #c0d6c5,
    inset -8px -8px 20px #ffffff;
  margin: 10px 0;
}

footer {
  background: #e6f5ec;
  text-align: center;
  padding: 15px;
  margin-top: auto;
  font-weight: 600;
  color: #2f5d50;
  border-radius: 15px;
  box-shadow:
    inset 8px 8px 20px #c0d6c5,
    inset -8px -8px 20px #ffffff;
}

/* CARD */
.neo-card {
  background: #e6f5ec;
  padding: 20px;
  border-radius: 20px;
  box-shadow:
    10px 10px 20px #c0d6c5,
    -10px -10px 20px #ffffff;
  margin-bottom: 20px;
}

/* BUTTON */
.neo-btn {
  background: #e6f5ec;
  border: none;
  padding: 10px 18px;
  border-radius: 12px;
  color: #1e7b5b;
  font-weight: 600;
  box-shadow:
    6px 6px 12px #c0d6c5,
    -6px -6px 12px #ffffff;
  transition: 0.2s;
  text-decoration: none;
}

.neo-btn:hover {
  box-shadow:
    inset 6px 6px 12px #c0d6c5,
    inset -6px -6px 12px #ffffff;
  color: #145a43;
}

/* TABLE */
table {
  background: #e6f5ec;
  border-radius: 15px;
  overflow: hidden;
  box-shadow:
    10px 10px 20px #c0d6c5,
    -10px -10px 20px #ffffff;
}

thead {
  background: #1e7b5b;
  color: white;
}

.btn-edit {
  background: #27ae60;
  border: none;
  color: white;
}

.btn-delete {
  background: #e53935;
  border: none;
  color: white;
}

</style>
</head>

<body class="d-flex flex-column min-vh-100">

<!-- Header -->
<header>
  Data Santri
</header>

<!-- Main Content -->
<main class="container my-4 flex-grow-1">

  <div class="neo-card">
    <a href="<?= SITE_URL ?>/?url=admin/dashboard" class="neo-btn">⟵ Kembali</a>
    <a href="<?= SITE_URL ?>/?url=admin/addUser" class="neo-btn ml-2">➕ Tambah Santri</a>
  </div>

  <div class="neo-card">
    <div class="table-responsive">
      <table class="table text-center">
        <thead>
          <tr>
            <th>ID</th>
            <th>NIP</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Dibuat</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>

        <?php foreach ($users as $user): ?>
          <tr>
            <td><?= $user['id'] ?></td>
            <td><?= $user['nip'] ?></td>
            <td><?= $user['nama'] ?></td>
            <td><?= $user['jabatan'] ?></td>
            <td><?= $user['created_at'] ?></td>
            <td>
              <a class='btn btn-sm btn-edit' href='<?= SITE_URL ?>/?url=admin/editUser/<?= $user['id'] ?>'>Edit</a>
              <a class='btn btn-sm btn-delete' href='#' onclick='confirmDelete(<?= $user['id'] ?>)'>Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>

        </tbody>
      </table>
    </div>
  </div>

</main>

<!-- Footer -->
<footer>
  © <?= SITE_OWNER ?>
</footer>

<script>
function confirmDelete(id) {
  if (confirm("Apakah Anda yakin ingin menghapus murid ini?")) {
    window.location.href = '<?= SITE_URL ?>/?url=admin/deleteUser/' + id;
  }
}
</script>

</body>
</html>
