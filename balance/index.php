<?php
include("../layout/session.php");
include("../layout/part1.php");
include("../app/controllers/users/listadoUsuarios.php");
?>

<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Panel de Recarga</h1>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">

            <!-- Saldo disponible -->
            <div class="card card-primary mb-4">
                <div class="card-header">
                    <h3 class="card-title">Saldo y Recargar</h3>
                </div>

                <div class="row p-3">
                    <div class="col-lg-3 col-md-6 col-12 mb-3">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>$<?php echo $balance_sesion ?></h3>
                                <p>Saldo Disponible</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel de Recargas -->
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Panel de Recargas</h3>
                </div>

                <div class="card-body">
                    <div class="row">

                        <!-- Widget 5 -->
                        <div class="col-lg-3 col-md-6 col-12 mb-3">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>$5.00</h3>
                                    <p>Recargar</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <a href="#" class="small-box-footer">
                                    Comprar via paypal <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Widget 10 -->
                        <div class="col-lg-3 col-md-6 col-12 mb-3">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>$10.00</h3>
                                    <p>Recargar</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <a href="#" class="small-box-footer">
                                    Comprar via paypal <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Widget 50 -->
                        <div class="col-lg-3 col-md-6 col-12 mb-3">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>$50.00</h3>
                                    <p>Recargar</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <a href="#" class="small-box-footer">
                                    Comprar via paypal <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Widget 100 -->
                        <div class="col-lg-3 col-md-6 col-12 mb-3">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>$100.00</h3>
                                    <p>Recargar</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <a href="#" class="small-box-footer">
                                    Comprar via paypal <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>

                    </div> <!-- end row -->
                </div> <!-- end card-body -->
            </div> <!-- end card recargas -->

        </div>
    </div>
</div>




<?php include("../layout/part2.php"); ?>
