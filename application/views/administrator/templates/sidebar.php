<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="<?= base_url('index.php/admin') ?>" class="brand-link">
    <img src="<?= base_url('assets/dist/img/polka.jpg') ?>"
         alt="AdminLTE Logo"
         class="brand-image img-circle elevation-3"
         style="opacity: .8">
    <span class="brand-text font-weight-light">AdminLTE 3</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="<?= base_url('assets/dist/img/foto-amelia.jpg') ?>"
             class="img-circle elevation-2"
             alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block">Ameliaa Priska Siregar</a>  
      </div>
    </div>

    <!-- SidebarSearch Form -->
    <div class="form-inline">
      <div class="input-group" data-widget="sidebar-search">
        <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-sidebar">
            <i class="fas fa-search fa-fw"></i>
          </button>
        </div>
      </div>
    </div>
    <!-- Sidebar Menu -->
<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column"
        data-widget="treeview"
        role="menu"
        data-accordion="false">

        <!-- Master -->
        <li class="nav-item menu-open">
            <a href="#" class="nav-link active">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                    Master
                    <i class="right fas fa-angle-left"></i>
                </p>
            </a>

            <ul class="nav nav-treeview">
                <!-- Kategori -->
                <li class="nav-item">
                    <a href="<?= base_url('index.php/admin/kategori') ?>"
                       class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Kategori</p>
                    </a>
                </li>

                <!-- Produk -->
                <li class="nav-item">
                    <a href="<?= base_url('index.php/admin/produk') ?>"
                       class="nav-link">
                        <i class="far fa-circle nav-icon"></i>
                        <p>Produk</p>
                    </a>
                </li>
                 <!-- Kota -->
<li class="nav-item">
    <a href="<?= base_url('index.php/admin/kota') ?>"
       class="nav-link">
        <i class="far fa-circle nav-icon"></i>
        <p>Kota</p>
    </a>
</li>
            </ul>
        </li>

        <!-- Pesanan -->
        <li class="nav-item">
            <a href="<?= base_url('index.php/admin/pesanan') ?>"
               class="nav-link">
                <i class="nav-icon fas fa-shopping-cart"></i>
                <p>Pesanan</p>
            </a>
        </li>

        <!-- Logout -->
        <li class="nav-item">
            <a href="<?= base_url('index.php/admin/logout') ?>"
               class="nav-link">
                <i class="nav-icon fas fa-sign-out-alt"></i>
                <p>Logout</p>
            </a>
        </li>

    </ul>
</nav>
  </div>
</aside>