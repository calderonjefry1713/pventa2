<center>
  <h2>Total: <?= $monedaString ?><?= number_format($totalVenta, 2) ?></h2>
  <form class="form form-inline" action="" method="post" id="formDescuento" autocomplete="off">
    <input type="hidden" name="idVenta" value="<?= $idVenta ?>">
    <div class="form-group">
      <label for="recibido">Establecer descuento:</label>
      <div class="input-group">
        <input type="text" class="form-control" id="montoDescuento" autofocus name="descuento" maxlength="7" required="required">
        <div class="input-group-addon"><b><i class="fa fa-percent" aria-hidden="true"></i></b></div>
      </div>
    </div>
    <h5>Total con descuento: <br><b><?= $monedaString ?><span id="descontado">0</b></span></h5>
    <h4>Total con descuento: <br><b><?= $monedaString ?><span id="nuevoTotalDescuento"><?= number_format($totalVenta, 2) ?></b></span></h4>
    <button type="submit" class="btn btn-success btn-block">Establecer</button>
  </form>
</center>