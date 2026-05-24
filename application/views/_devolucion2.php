<center>
  <h4>Seleccione articulos a devolver</h4>

  <!-- <div class="callout callout-info">
    <h4>Nota:</h4>
    <p>Al hacer devolución de algún artículo se invalida el cualquier descuento de la venta.</p>
  </div> -->

  <form class="form form-inline" action="" method="post" id="formdevolucion2" autocomplete="off">
    <!-- BBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBB -->
    <table id="tb_devolucion" class="table table-striped table-bordered dt-responsive nowrap table-hover table-condensed" cellspacing="0" width="100%" style="background: white!important">
      <thead>
        <tr>
          <th class="bg-primary"><span>Codigo</span></th>
          <th class="bg-primary"><span>Descripcion</span></th>
          <th class="bg-primary"><span>Costo Unitario</span></th>
          <th class="bg-primary"><span>Vendido</span></th>
          <th class="bg-primary"><span>Devolver</span></th>
          <th class="bg-primary"></th>
        </tr>
      </thead>
      <tbody>
        <?php
        foreach ($itemsVenta as $itemVenta)
        {
          ?>
          <tr>
            <td><?=$itemVenta["codigo"]?></td>
            <td><?=$itemVenta["descripcion"]?></td>
            <td class="text-right"><?=$monedaString?> <?=number_format($itemVenta['precio'],0,",",".")?></td>
            <td class="text-center"><?=number_format($itemVenta["cantidad"],2)?></td>
            <td class="text-center" id="devolviendo<?=$itemVenta["id"]?>">0</td>
            <td class="text-center"><button class="btn btn-warning btn-xs addDevolucion" data-idmv="<?=$itemVenta["id"]?>" data-idv="<?=$itemVenta["idVenta"]?>" data-idc="<?=$itemVenta["cantidad"]?>"><i class="fa fa-reply"></i></button></td>
          </tr>
          <?php
        }
        ?>
      </tbody>
    </table>
    <!-- BBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBB -->

    <label for="passadmin">Contraseña del Administrador</label>
    <input type="password" id="passadmin" class="form-control  input-sm" name="pass" autocomplete="ÑÖcompletes">
    <br/>
    <br/>

    <!-- <h3>Descuento de la venta: <?=number_format($datosVenta["descuento"],2)?></h3>
    <br> -->
    <button type="submit" class="btn btn-success btn-block">Continuar</button>
  </form>
</center>
