<nav class="main-header navbar navbar-expand navbar-dark">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button">
        <i class="fas fa-bars"></i>
      </a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="#" class="nav-link">Madrasah Diniyah Al-Munir</a>
    </li>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <li class="nav-item">
      <a class="nav-link" href="#">
        <i class="fas fa-user-circle"></i>
        <?= htmlspecialchars(is_array($_SESSION['user']) ? $_SESSION['user']['nama'] : $_SESSION['user']) ?>
      </a>
    </li>
  </ul>
</nav>
