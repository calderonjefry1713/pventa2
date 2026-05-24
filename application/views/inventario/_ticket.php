<html>

<head>
</head>

<body>
  <style>
    .sin-margen {
      margin: 0;
      padding: 0;
    }

    .text-center {
      text-align: center;
    }

    .text-left {
      text-align: left;
    }

    .text-right {
      text-align: right;
    }
  </style>

  <!-- <h2 class="text-center"><?= $nombreEmpresa ?></h2> -->
  <center><img src="<?= base_url('img/logo.jpg?v=1') ?>" width="50%"></center>
  <center>
    <?php
    // texto superior
    $datosTicket = explode("#%#", $configuracionesSucursal->textoTicket1);
    foreach ($datosTicket as $linea) {
    ?>
      <label><?= $linea ?></u></label><br>
    <?php
    }
    ?>
  </center>


  <label>Venta: <u><?= $detalleVenta['id'] ?></u></label>
  <br>
  <label>Vendedor: <u><?= $vendedor['nombre'] ?></u></label>
  <br>
  <label>Fecha y Hora: <u><?= date('d/m/Y H:i:s', strtotime($detalleVenta['Fecha'])) ?></u></label>
  <?php
  if ($detalleVenta['swc_pendienteEntregar'] == 1) {
    ?>
    <br>Fecha prometida: <u><?= date('d-m-Y', strtotime($detalleVenta['fechaPrometida'])) ?></u><br>
  <?php
  }
  ?>
  <br>
  <br>
  <table id="tbventa" class="table table-striped table-bordered dt-responsive nowrap table-hover table-condensed" cellspacing="0" width="100%" style="background: white!important">
    <thead>
      <tr>
        <!-- <th class="bg-default"><span>Código</span></th> -->
        <th class="bg-default"><span>Descripción</span></th>
        <!-- <th style="text-align: left"><span>P.U.</span></th> -->
        <th style="text-align: left"><span>Cantidad</span></th>
        <th style="text-align: left"><span>Importe</span></th>
        <!-- <th class="hidden"><span>Descartar</span></th>
      <th class="hidden"><span>importex</span></th> -->
      </tr>
    </thead>
    <tbody>
      <?php
      foreach ($detalle as $fila) {
        $item = $this->consultas->getInventariobyId($fila['idInventario']);
      ?>
        <tr>
          <!-- <td class="text-center"><?= $item['codigo'] ?></td> -->
          <td class="text-left"><?= $item['descripcion'] ?></td>
          <!-- <td class="text-left"><?= $monedaString ?> <?= number_format($fila['costoUnitario'], 2) ?></td> -->
          <td class="text-left"><?= number_format($fila['cantidad'], 2) ?></td>
          <td class="text-left"><?= $monedaString ?> <?= number_format($fila['costoUnitario'] * $fila['cantidad'], 2) ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
  <br>
  <div style="text-align: right">
    <label>
      <?php
      if ($detalleVenta['impuestoPorciento'] > 0) {
        $subtotal = $detalleVenta['Total'] / (1 + ($detalleVenta['impuestoPorciento'] / 100));
      ?>
        Subtotal: <?= $monedaString ?> <?= number_format($subtotal, 2) ?></br>
        <?= $detalleVenta['nombreImpuesto'] ?> (<?= $detalleVenta['impuestoPorciento'] ?>%): <?= $monedaString ?> <?= number_format($detalleVenta['Total'] - $subtotal, 2) ?></br>
        <b>Total: <?= $monedaString ?> <?= number_format($detalleVenta['Total'], 2) ?></b>
      <?php
      } else {
      ?>
        <!-- <b>Total: <?= $monedaString ?> <?= number_format($detalleVenta['Total'], 2) ?></b> -->
      <?php
      }
      ?>
      <!-- ============= -->
      <?php
      if ($detalleVenta['descuentoporcentaje'] > 0) {
      ?>
        Subtotal: <?= $monedaString ?> <?= number_format($totales['subtotal'], 2) ?></br>
        Descuento: <?= number_format($totales['porcentajeDescuento'], 2) ?>%</br>
        <b>Total: <?= $monedaString ?> <?= $totales['nuevoTotal'] ?></b>
      <?php
      } else {
      ?>
        <b>Total: <?= $monedaString ?> <?= number_format($detalleVenta['Total'], 2) ?></b>
      <?php
      }
      ?>
    </label>
  </div>



  <?php
  if ($abonos) {
  ?>
    <h3><b>Abonos</b></h3>

    <table class="table table-striped table-bordered dt-responsive nowrap table-hover table-condensed" cellspacing="0" width="100%" style="background: white!important">
      <tr>
        <thead>
          <th class="bg-default text-right">#</th>
          <!-- <th class="bg-default text-right">Usuario</th> -->
          <th class="bg-default text-right">Día</th>
          <th class="bg-default text-right">Hora</th>
          <th class="bg-default text-right">Monto</th>
        </thead>
      </tr>
      <?php
      $conteo = 1;
      foreach ($abonos as $abono) {
      ?>
        <tr>
          <td class="text-right"><?= $conteo ?></td>
          <!-- <td class="text-right"><?= $abono['usuario'] ?></td> -->
          <td class="text-right"><?= date('d/m/Y', strtotime($abono['fecha'])) ?></td>
          <td class="text-right"><?= date('H:i:s', strtotime($abono['fecha'])) ?></td>
          <td class="text-right"><?= $monedaString ?> <?= number_format($abono['monto'], 2) ?></td>
        </tr>
      <?php
        $conteo++;
      }
      ?>
    </table>
  <?php
  }
  ?>




<div style="text-align: center;">
    <br>
    <center>
      <?php
      // texto inferior
      $datosTicket = explode("#%#", $configuracionesSucursal->textoTicket2);
      foreach ($datosTicket as $linea) {
      ?>
        <label><?= $linea ?></u></label><br>
      <?php
      }
      ?>
    </center>
  </div>



</body>

<script>
  //   document.addEventListener("DOMContentLoaded", function(event) {
  //   if (window.print) {
  //       window.print();
  //       var ventana = window.self;
  //       ventana.opener = window.self;
  //       ventana.close();
  //     } else {
  //       alert("La función de impresion no esta soportada por su navegador.");
  //     }
  // });

  // function printHTML() {
  //   if (window.print) {
  //     window.print();
  //     window.close();
  //   } else {
  //     alert("La función de impresion no esta soportada por su navegador.");
  //   }
  // }
</script>

</html>
