<?php

include("../layout/session.php");

include("../layout/part1.php");

include("../app/controllers/users/listadoUsuarios.php");

?>



<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-12">
          <h1 class="m-0">Listado de Usuarios</h1>
        </div>

      </div>
    </div>
  </div>


  <div class="content">
    <div class="container-fluid">

      <div class="card card-primary" bis_skin_checked="1">
        <div class="card-header" bis_skin_checked="1">
          <h3 class="card-title">Usuarios</h3>

          <div class="card-tools" bis_skin_checked="1">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
            </button>
          </div>
          <!-- /.card-tools -->
        </div>
        <!-- /.card-header -->
        <div class="card-body" bis_skin_checked="1">
          <table class="table table-bordered table-hover">
            <tr>
              <th>N°</th>
              <th>Nombre y Apellido</th>
              <th>Nombre de Usuario</th>
              <th>Correo Electronico</th>
              <th>Saldo</th>
              <th>Fecha de Registro</th>
              <th>Rol</th>

            </tr>
            <tbody>
              <?php
              foreach ($data_users as $data_user) { ?>
                <tr>
                  <td><?php echo $data_user["usrId"]  ?></td>
                  <td><?php echo $data_user["fullName"]  ?></td>
                  <td><?php echo $data_user["userName"]  ?></td>
                  <td><?php echo $data_user["email"]  ?></td>
                  <td><?php echo $data_user["balance"]  ?></td>
                  <td><?php echo $data_user["fecha_registro"]  ?></td>
                  <td><?php echo $data_user["rol"]  ?></td>

                </tr>

              <?php
              }
              ?>
            </tbody>
          </table>
        </div>
        <!-- /.card-body -->
      </div>

    </div>
  </div>

</div>



<?php
include("../layout/part2.php");
?>