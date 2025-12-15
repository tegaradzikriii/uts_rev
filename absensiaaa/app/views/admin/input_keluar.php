<!DOCTYPE html>
<html>
<head>
<title>Input Absen Keluar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container p-5">

<h2 class="mb-4">Input Absen Keluar</h2>

<form method="POST" action="<?= SITE_URL ?>/?url=admin/inputKeluar">

    <label class="form-label">Pilih Santri:</label>
    <select name="nip" class="form-control mb-3" required>
        <option value="">-- Pilih Santri --</option>
        <?php foreach ($users as $user): ?>
            <option value="<?= $user['nip'] ?>"><?= $user['nama'] ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit" name="submit" class="btn btn-success w-100">
        Simpan Absen Keluar
    </button>

</form>

</body>
</html>
