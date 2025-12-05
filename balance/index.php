<?php
include("../layout/session.php");
include("../layout/part1.php");
include("../app/controllers/users/listadoUsuarios.php"); // Asegúrate que esto traiga $balance_sesion o $usuario['balance']
?>

<head>
    <meta charset="UTF-8">
    <title>Recargar Saldo</title>
    <script src="https://www.paypal.com/sdk/js?client-id=AckhI22wcwse2w3ojT5KEkmgtIh5JUJdEBPUxcNq5E9YUf2wYqfscBZSpK1VytGSFwxTjPH-rcjspAmJ&currency=USD"></script>
</head>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Panel de Recarga</h1>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">

            <div class="card card-primary mb-4">
                <div class="card-header">
                    <h3 class="card-title">Saldo Actual</h3>
                </div>
                <div class="row p-3">
                    <div class="col-lg-3 col-md-6 col-12 mb-3">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>$<?php echo number_format($balance_sesion ?? 0, 2); ?></h3>
                                <p>Saldo Disponible</p>
                            </div>
                            <div class="icon">
                                <i class="ion ion-stats-bars"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Seleccione un monto a recargar</h3>
                </div>

                <div class="card-body">
                    <div class="row">

                        <div class="col-lg-3 col-md-6 col-12 mb-3">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>$5.00</h3>
                                    <p>Cinco dolares americanos 00/100</p>
                                </div>
                                <div class="icon"><i class="fas fa-coins"></i></div>
                                <a href="#" onclick="prepararPago(5)" class="small-box-footer" data-toggle="modal" data-target="#modalPago">
                                    Recargar ahora <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 col-12 mb-3">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>$10.00</h3>
                                    <p>Diez dolares americanos 00/100</p>
                                </div>
                                <div class="icon"><i class="fas fa-coins"></i></div>
                                <a href="#" onclick="prepararPago(10)" class="small-box-footer" data-toggle="modal" data-target="#modalPago">
                                    Recargar ahora <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 col-12 mb-3">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>$50.00</h3>
                                    <p>Cincuenta dolares americanos 00/100</p>
                                </div>
                                <div class="icon"><i class="fas fa-coins"></i></div>
                                <a href="#" onclick="prepararPago(50)" class="small-box-footer" data-toggle="modal" data-target="#modalPago">
                                    Recargar ahora <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 col-12 mb-3">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>$100.00</h3>
                                    <p>Cien dolares americanos 00/100</p>
                                </div>
                                <div class="icon"><i class="fas fa-coins"></i></div>
                                <a href="#" onclick="prepararPago(100)" class="small-box-footer" data-toggle="modal" data-target="#modalPago">
                                    Recargar ahora <i class="fas fa-arrow-circle-right"></i>
                                </a>
                            </div>
                        </div>

                    </div> </div> </div> 

        </div>
    </div>
</div>

<div class="modal fade" id="modalPago" tabindex="-1" role="dialog" aria-labelledby="modalPagoLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalPagoLabel">Confirmar Recarga</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        <p>Estás a punto de recargar: <strong style="font-size: 1.5em;">$<span id="montoDisplay">0</span> USD</strong></p>
        <hr>
        <div id="paypal-button-container"></div>
      </div>
    </div>
  </div>
</div>

<?php include("../layout/part2.php"); ?>

<script>
    // Variable para guardar el monto seleccionado
    let montoSeleccionado = 0;

    // Función que se ejecuta al dar clic en una tarjeta
    function prepararPago(monto) {
        montoSeleccionado = monto;
        // Actualizar el texto del modal
        document.getElementById('montoDisplay').innerText = monto;
        
        // Limpiar el contenedor por si había un botón previo duplicado
        document.getElementById('paypal-button-container').innerHTML = ""; 
        
        // Renderizar el botón de PayPal nuevamente
        paypal.Buttons({
            style: {
                layout: 'vertical',
                color:  'blue',
                shape:  'rect',
                label:  'paypal'
            },
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: montoSeleccionado // Usar el monto de la variable
                        },
                        description: "Recarga de saldo - Loteria"
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(detalles) {
                    
                    // Mostrar alerta de procesamiento (Opcional, si usas SweetAlert mejor)
                    alert("Procesando pago, por favor espere...");

                    // Enviar al backend
                    fetch('../app/controllers/balance/balanceController.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            detalles: detalles
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.ok) {
                            alert("¡Recarga exitosa! Tu saldo ha sido actualizado.");
                            window.location.reload(); // Recargar para ver el saldo nuevo
                        } else {
                            alert("Error al guardar el pago: " + data.msg);
                        }
                    });
                });
            },
            onCancel: function(data) {
                alert("Pago cancelado");
            }
        }).render('#paypal-button-container');
    }
</script>