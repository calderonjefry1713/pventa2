<link rel="stylesheet" href="<?php echo base_url() ?>plugins/eonasdan-bootstrap-datetimepicker/build/css/bootstrap-datetimepicker.min.css" />
<!-- ******************************************************************************************************************* -->
<!-- ******************************************************************************************************************* -->
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper ">

  <!-- Main content -->
  <section class="content ">
    <section class="content ">
      <div class="row">
        <div class="box box-success">

          <div class="box-header">
            <h3 class="box-title" id="idVenta">Punto de venta | Venta: <span id="idVentax"><?= $idVenta ?></span></h3>
            <label class="pull-right">
              <input type="checkbox" id="chkPendiente"> Pendiente de entregar
            </label>
          </div>

          <div class="box-body" id="general">
            <div id="miVenta">
              <div class="col-lg-12 col-xs-12">
                <!-- AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA    -->
                <div class="col-md-6 col-lg-6 col-sm-6 col-xs-12">
                  <form id="formventaCodigo" autocomplete="off">
                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                      <label for="codigo">Cliente:</label>
                    </div>
                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-user-circle fa-lg" aria-hidden="true"></i></span>
                        <select name="cliente" class="form-control input-sm select2" id="cliente">
                          <option value="x" selected>*** Agregar nuevo... ***</option>
                          <?php
                          foreach ($clientes as $cliente) {
                            $sld = "";
                            if ($cliente["id"] == $idClienteVenta) {
                              $sld = "selected";
                            }
                          ?>
                            <option value="<?= $cliente["id"] ?>" <?= $sld ?>><?= $cliente["nombre"] ?></option>
                          <?php
                          }
                          ?>
                        </select>
                      </div>
                    </div>
                    <!-- ................... -->
                    <div class="clearfix"></div><br>
                    <!-- ................... -->
                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                      <label for="codigo">Cantidad: [ F2 ]</label>
                    </div>
                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-times fa-lg" aria-hidden="true"></i></span>
                        <input type="text" class="form-control input-sm" placeholder="1" maxlength="10" value="1" name="cantidad" id="cantidad">
                      </div>
                    </div>
                    <!-- ................... -->
                    <div class="clearfix"></div><br>
                    <!-- ................... -->
                    <div class="col-md-6 col-lg-6 col-sm-12  col-xs-6">
                      <label for="codigo">Código del producto: [ F1 ]</label>
                    </div>
                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-barcode" aria-hidden="true"></i></span>
                        <input type="text" class="form-control  input-sm" placeholder="Código" autofocus="" maxlength="13" name="codigo" id="codigo">
                        <span class="input-group-btn">
                          <button id="btnAdditem" class="btn btn-default btn-sm" type="button"><b>[F9]</b></button>
                        </span>
                      </div>
                      <br />
                    </div>
                    <!-- .................... -->
                  </form>
                </div>

                <div class="col-md-6 col-lg-6 col-sm-6 col-xs-12">
                  <div class="total pull-right text-right">Subtotal: <?= $monedaString ?> <span id="miTotal"><?= $totalesventa['subtotalF'] ?></span><span id="miTotalx" class="hidden"><?= $totalesventa['subtotal'] ?></span></div>
                  <!-- <br/>
                    Descuento Oferta: <?= $monedaString ?> <span id="miDescuento">0</span> -->
                  <br />
                  <div class="<?= $impuesto_si ?>">
                    <?= $configs->nombreImpuesto ?> (<?= $configs->impuestoPorciento ?>%): <?= $monedaString ?> <span id="miImpuesto">0</span><span id="miImpuestox" class="hidden">0</span>
                    <br>
                    <b>Total: <?= $monedaString ?> <span id="miTotal2">0</span></b><span id="miTotal2x" class="hidden">0</span>
                    <br />
                  </div>

                  <div class="clearfix"></div>
                  <div class="total pull-right text-right <?= $clssDescuento ?>" id="divDescuento">Descuento: <span id="miDescuento"><?= $totalesventa['porcentajeDescuento'] ?></span>%<span id="miDescuentox" class="hidden"><?= $totalesventa['porcentajeDescuento'] ?></span></div>
                  <div class="clearfix"></div>
                  <div class="total pull-right text-right <?= $clssDescuento ?>" id="divTotal"><b>Total: <?= $monedaString ?><span id="miTotalD"><?= $totalesventa['nuevoTotal'] ?></span></b><br><span id="miTotalDx" class="hidden"><?= $totalesventa['nuevoTotal'] ?></span></div>
                  <br />
                </div>

                <div class="btn-group-vertical pull-right">
                  <button type="button" data-tipo="0" class="btn btn-success cobrar">
                    <i class="fa fa-money fa-lg" aria-hidden="true"></i> Cobrar por Efectivo [F6]
                  </button>
                  <button type="button" data-tipo="1" class="btn btn-warning cobrar">
                    <i class="fa fa-credit-card fa-lg" aria-hidden="true"></i>&nbsp;Cobrar Por Tarjeta&nbsp;&nbsp; [F7]
                  </button>
                  <button type="button" data-tipo="2" class="btn btn-info cobrar">
                    <i class="fa fa-puzzle-piece fa-lg" aria-hidden="true"></i>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pago a Crédito&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; [F8]
                  </button>
                </div>

                <!--id="cobrar" id="cobrart" AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA    -->
                <br><br>
                <!-- BBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBB -->
                <table id="tbventa" class="table table-striped table-bordered dt-responsive nowrap table-hover table-condensed" cellspacing="0" width="100%" style="background: white!important">
                  <thead>
                    <tr>
                      <th class="bg-primary"><span>Codigo</span></th>
                      <th class="bg-primary"><span>Descripcion</span></th>
                      <th class="bg-primary"><span>Costo Unitario</span></th>
                      <th class="bg-primary"><span>Cantidad</span></th>
                      <th class="bg-primary"><span>Importe</span></th>
                      <th class="bg-primary"><span>Descartar</span></th>
                      <th class="hidden"><span>importex</span></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?= $tabla ?>
                  </tbody>
                </table>
                <!-- BBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBB -->

              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </section>
</div>



<script type="text/javascript">
  var impuesto = "<?= $configs->impuesto ?>";
  if (impuesto) {
    var impuestoPorciento = "<?= $configs->impuestoPorciento ?>";
  }
  var monedaString = "<?= $monedaString ?>";
  var idv = <?= $idVenta ?>;
</script>