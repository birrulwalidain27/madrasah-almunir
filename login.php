<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: layouts/main.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - Madrasah Diniyah Al-Munir</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- FontAwesome & AdminLTE -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <style>
    body {
      background: url('assets/img/background.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }


    .login-box {
  background-color: rgba(44, 47, 74, 0.9); /* sebelumnya solid: #2c2f4a */
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 0 10px rgba(0,0,0,0.6);
  width: 100%;
  max-width: 400px;
  text-align: center;
}


    .login-box img {
      width: 90px;
      margin-bottom: 20px;
    }

    .login-box .form-control {
      background-color: #1f2235;
      border: 1px solid #555;
      color: #fff;
    }

    .btn-primary {
      background-color: #4e73df;
      border-color: #4e73df;
      transition: transform 0.2s ease;
    }

    .btn-primary:active {
      transform: scale(0.97);
    }
  </style>
</head>
<body>

  <div class="login-box animate__animated animate__fadeInDown">
    <img src="assets/img/logo.png" alt="Logo Madrasah">
    <h4 class="mb-3 font-weight-bold">Madrasah Diniyah Al-Munir</h4>

    <form action="cek_login.php" method="POST">
      <div class="form-group">
        <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
      </div>
      <div class="form-group">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block">
        <i class="fas fa-sign-in-alt"></i> Masuk
      </button>
    </form>
  </div>

<?php if (isset($_GET['logout'])): ?>
<script>
  const s = new Audio('assets/sounds/success.wav');
  s.play();
  Swal.fire({
    icon: 'success',
    title: 'Logout Berhasil',
    text: 'Anda telah keluar dari aplikasi.',
    timer: 2000,
    showConfirmButton: false
  });
</script>
<?php endif; ?>


</body>
</html>
