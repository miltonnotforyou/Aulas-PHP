<?php require_once __DIR__ . '/base_path.php'; ?>

<header class="navbar navbar-dark sticky-top flex-md-nowrap p-0 shadow" style="background-color: #2b3d4f;">
  <!-- Link para a pÃ¡gina inicial do painel administrativo -->
  <a class="navbar-brand col-md-3 col-lg-2 px-3" href="<?php echo htmlspecialchars($appBasePath, ENT_QUOTES, 'UTF-8'); ?>/admin/Admin.php">IOT Store</a>
  <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="navbar" style="background-color: #2b3d4f;">
    <div class="nav-item text-nowrap">
      <!-- Link para sair do sistema -->
      <a class="nav-link px-3" style="color: white;" href="<?php echo htmlspecialchars($appBasePath, ENT_QUOTES, 'UTF-8'); ?>/admin/LogOff.php">Sair</a>
    </div>
  </div>
</header>
