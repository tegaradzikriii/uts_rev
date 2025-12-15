<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= SITE_NAME ?> - Login</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ======================== NEUMORPHISM HIJAU ISLAMI ======================== -->
  <style>
    body {
      background: #e6f3ec;
      font-family: "Poppins", sans-serif;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      background: #e6f3ec;
      padding: 25px 0;
      box-shadow: inset 8px 8px 16px #c8d8cf,
                  inset -8px -8px 16px #ffffff;
      text-align: center;
      color: #2f5d50;
      font-weight: 700;
    }

    .login-card {
      background: #e6f3ec;
      border-radius: 20px;
      padding: 30px;
      box-shadow:
        8px 8px 16px #c8d8cf,
        -8px -8px 16px #ffffff;
      width: 350px;
    }

    .login-card h3 {
      text-align: center;
      color: #2f5d50;
      margin-bottom: 25px;
    }

    .neo-input {
      background: #e6f3ec !important;
      border-radius: 12px !important;
      border: none !important;
      box-shadow:
        inset 4px 4px 8px #c8d8cf,
        inset -4px -4px 8px #ffffff;
      color: #2f5d50;
    }

    .neo-btn {
      background: #e6f3ec;
      border-radius: 12px;
      padding: 10px;
      color: #2f5d50;
      border: none;
      font-weight: 600;
      width: 100%;
      box-shadow:
        6px 6px 12px #c8d8cf,
        -6px -6px 12px #ffffff;
      transition: 0.2s;
    }

    .neo-btn:hover {
      color: #1f4439;
      box-shadow:
        inset 6px 6px 12px #c8d8cf,
        inset -6px -6px 12px #ffffff;
    }

    footer {
      background: #e6f3ec;
      box-shadow: inset 8px 8px 16px #c8d8cf,
                  inset -8px -8px 16px #ffffff;
      padding: 15px 0;
      margin-top: auto;
      text-align: center;
      color: #2f5d50;
      font-weight: 600;
    }

    input:focus {
      outline: none;
      box-shadow:
        inset 4px 4px 8px #c8d8cf,
        inset -4px -4px 8px #ffffff;
    }
  </style>
</head>

<body>

  <!-- Header -->
  <header>
    <h1><?= SITE_NAME ?></h1>
  </header>

  <!-- Main Content -->
  <main class="d-flex justify-content-center align-items-center flex-grow-1">
    <div class="login-card">
      <h3>Login</h3>
      <form action="<?= SITE_URL ?>/?url=auth/login" method="POST">
        <div class="mb-3">
          <label for="nip" class="form-label">NIP</label>
          <input type="text" id="nip" name="nip" class="form-control neo-input" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" id="password" name="password" class="form-control neo-input" required>
        </div>
        <button type="submit" class="neo-btn">Login</button>
      </form>
    </div>
  </main>

  <!-- Footer -->
  <footer>
    &copy; <?= SITE_OWNER ?>
  </footer>

</body>
</html>
