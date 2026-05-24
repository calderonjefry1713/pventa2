<center>
  <form class="form form-inline" action="" method="post" id="formEntregaPendiente" autocomplete="off">
    <input type="hidden" name="idv" value="<?= $idv ?>">
    <div class="form-group">
      <label for="">Fecha de entrega:</label>
      <div class='input-group date' id='from'>
        <input type='date' name="from" class="form-control" readonly required="required" value="<?=date('Y-m-d') ?>" />
        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span>
      </div>
    </div>
    <br>
    <br>
    <button type="submit" class="btn btn-success btn-block">Continuar</button>
  </form>
</center>