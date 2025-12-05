<?php
include("../layout/session.php");
include("../layout/part1.php"); ?>

<div class="content-wrapper">



<div class="card">

<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-12">
          <h1 class="m-0">Probar Suerte</h1>
        </div>

      </div>
    </div>
  </div>



    <div class="container">
        <form id="formCompra">
        <label for="numero">Elige tu Número (00-99):</label>
        <input type="text" id="numero" name="numero" maxlength="2" placeholder="Ej: 05" required pattern="[0-9]{2}" title="Debe ser un número de 2 dígitos">

        <label for="monto">Monto a Apostar ($):</label>
        <select id="monto" name="monto">
            <option value="0.25">$0.25 (Gana $15)</option>
            <option value="0.50">$0.50 (Gana $30)</option>
            <option value="0.75">$0.75 (Gana $45)</option>
            <option value="1.00">$1.00 (Gana $60)</option>
            <option value="2.00">$2.00 (Gana $120)</option>
        </select>

        <button type="submit" id="btnComprar">CONFIRMAR COMPRA</button>
    </form>
    </div>

    <p class="note">El sorteo se asigna automáticamente según la hora actual.</p>
</div>

<script>
    document.getElementById('formCompra').addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const btn = document.getElementById('btnComprar');
        const originalText = btn.innerText;

        btn.disabled = true;
        btn.innerText = "Procesando...";

        try {
            const response = await fetch('comprar_numero.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.status === 'success') {
                alert(data.message);
                window.location.href = 'index.php';
            } else {
                alert(data.message);
            }

        } catch (error) {
            console.error('Error:', error);
            alert("Hubo un error de conexión.");
        } finally {
            btn.disabled = false;
            btn.innerText = originalText;
        }
    });
</script>
</div>

<?php
include("../layout/part2.php");
?>