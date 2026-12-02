<?php require_once __DIR__ . '/base_path.php'; ?>

<!-- Navegação lateral -->
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse" style="background-color: #2b3d4f;">
  <div class="position-sticky pt-3">
    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-light">
      <span>OPÇÕES</span>
    </h6>
    
    <ul class="nav flex-column">
      <li class="nav-item">
        <!-- Link para a página inicial do painel administrativo. -->
        <a class="nav-link text-white" href="<?php echo htmlspecialchars($appBasePath, ENT_QUOTES, 'UTF-8'); ?>/admin/Admin.php">
          <i class="bi bi-house-door-fill"></i>
          Início
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link text-white" href="<?php echo htmlspecialchars($appBasePath, ENT_QUOTES, 'UTF-8'); ?>/admin/cargos/">
          <i class="bi bi-person-fill-gear"></i>
          Cargos
        </a>
      </li>

      <?php if ($_SESSION['TYPE'] == 1)  
          {
            ?>
      <li class="nav-item">
        <a class="nav-link text-white" href="<?php echo htmlspecialchars($appBasePath, ENT_QUOTES, 'UTF-8'); ?>/admin/funcionarios/">
          <i class="bi bi-person-vcard-fill"></i>
          Funcionários
        </a>
      </li>
      <?php } ?>  

      
      <li class="nav-item">
        <a class="nav-link text-white" href="<?php echo htmlspecialchars($appBasePath, ENT_QUOTES, 'UTF-8'); ?>/admin/categorias/">
          <i class="bi bi-stack"></i>
          Categorias
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link text-white" href="<?php echo htmlspecialchars($appBasePath, ENT_QUOTES, 'UTF-8'); ?>/admin/marcas/">
          <i class="bi bi-bag-fill"></i>
          Marcas
        </a>
      </li>
      
      <li class="nav-item">
        <a class="nav-link text-white" href="<?php echo htmlspecialchars($appBasePath, ENT_QUOTES, 'UTF-8'); ?>/admin/produtos/">
          <i class="bi bi-archive-fill"></i>
          Produtos
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link text-white" href="<?php echo htmlspecialchars($appBasePath, ENT_QUOTES, 'UTF-8'); ?>/admin/clientes/">
          <i class="bi bi-people-fill"></i>
          Clientes
        </a>
      </li>
    </ul>
  </div>
</nav>