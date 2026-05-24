<center>
  <h4 style="padding: 0; margin:0;">
    <label>Origen:</label> <?=$traspaso['sucursalOrigen']?>
  </h4>
  <h4 style="padding: 0; margin:0;">
    <label>Fecha:</label> <?=date('d/m/Y H:i', strtotime($traspaso['fecha_salida']))?>
  </h4>
</center>

<table id="tbtraspaso" class="table table-striped table-bordered dt-responsive nowrap table-hover table-condensed" cellspacing="0" width="100%" style="background: white!important">
  <thead>
    <tr>
      <th class="bg-primary"><span>Código</span></th>
      <th class="bg-primary"><span>Descripción</span></th>
      <th class="bg-primary"><span>Cantidad</span></th>
      <th class="bg-primary" style="width:80px"><span>Validación</span></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($detalleTraspaso as $itemTraspaso){ ?>
      <tr class="detalleItem<?=$itemTraspaso['id']?>">
        <td><?=$itemTraspaso['codigoItem']?></td>
        <td><?=$itemTraspaso['nombreItem']?></td>
        <td><?=$itemTraspaso['cantidad_enviada']?></td>
        <td id="validarItem<?=$traspaso['id']?>" class="tdValidaTraspaso validarItem<?=$itemTraspaso['id']?>">
          <?php if (($miSucursal != $traspaso['id_sucursal_origen']) && ($itemTraspaso['cantidad_enviada'] != $itemTraspaso['cantidad_recibida'])){ ?>
            <center>
              <button class="btn btn-xs btn-success validarItem" data-id="<?=$itemTraspaso['id']?>"><i class="fa fa-check"></i></button>
            </center>
          <?php } ?>
          <?php if ($itemTraspaso['cantidad_enviada'] == $itemTraspaso['cantidad_recibida']){ ?>
            <center>
              <span class="label label-success"><i class="fa fa-check-circle"></i> Validado</span>
            </center>
          <?php } ?>
        </td>
      </tr>
    <?php } ?>
  </tbody>
</table>

<?php if ($miSucursal != $traspaso['id_sucursal_origen']){ ?>
  <center>
    <button class="btn btn-success validaTodo" data-idt="<?=$traspaso['id']?>"><i class="fa fa-check-circle" aria-hidden="true"></i> Validar todos <i class="fa fa-check-circle" aria-hidden="true"></i></button>
  </center>
<?php } ?>
