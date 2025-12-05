<!DOCTYPE html>
<html lang="es">

<head>
  <!-- sweetalert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Loteria | Home</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?php echo $URL ?>public/templates/AdminLTE/plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo $URL ?>public/templates/AdminLTE/dist/css/adminlte.min.css">
</head>


<body class="hold-transition sidebar-mini">

  <!-- <script>
    Swal.fire({
      position: "top-end",
      title: "Bienvenid@! <?php echo $name_sesion ?>",
      icon: "success",
      showConfirmButton: false,
      timer: 1500
    }); -->

  </script>

  <div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <!-- Left navbar links -->
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
          <a href="#" class="nav-link">LOTERIA</a>
        </li>
      </ul>

      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto">

        <!-- fullscreen -->
        <li class="nav-item">
          <a class="nav-link" data-widget="fullscreen" href="#" role="button">
            <i class="fas fa-expand-arrows-alt"></i>
          </a>
        </li>
      </ul>
    </nav>
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <!-- Brand Logo -->
      <a href="<?php echo $URL ?>" class="brand-link">
        <img src="<?php echo $URL ?>public/images/logo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">LOTERIA</span>
      </a>
      <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
          <div class="image">
            <img src="<?php echo $URL ?>public/templates/AdminLTE/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
          </div>
          <div class="info">
            <a href="#" class="d-block"><?php echo $nombre_sesion ?></a>
          </div>
        </div>

        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

            <li class="nav-item">
              <a href="<?php echo $URL ?>balance" class="nav-link btn-primary text-white">
                <i class="far fa-credit-card"></i>
                <p>
                  Saldo | Recargar
                </p>
              </a>
            </li>


            <li class="nav-item">
              <a href="<?php echo $URL ?>buy" class="nav-link btn-primary text-white">
                <i class="far fa-credit-card"></i>
                <p>
                  Comprar
                </p>
              </a>
            </li>



            <li class="nav-item menu">
              <a href="#" class="nav-link active">
                <i class="nav-icon fas fa-users"></i>
                <p>
                  Usuarios
                  <i class="right fas fa-angle-left"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="<?php echo $URL ?>users" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Listado de Usuarios</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="<?php echo $URL ?>register" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p>Creacion de usuarios</p>
                  </a>
                </li>
              </ul>
            </li>


            <li class="nav-item">
              <a href="<?php echo $URL ?>app/controllers/login/logoutController.php" class="nav-link btn-danger">
                <i class="nav-icon fas fa-door-closed"></i>
                <p>
                  Cerrar Sesion
                </p>
              </a>
            </li>
          </ul>
        </nav>
        <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
    </aside>