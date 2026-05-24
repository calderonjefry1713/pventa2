<!-- ******************************************************************************************************************* -->
<!-- ******************************************************************************************************************* -->
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper ">

  <section class="content-header">
    <h1>
      Crear traspaso
      <small>&nbsp;</small>
    </h1>
  </section>

  <!-- Main content -->
  <section class="content ">

    <section class="content ">
      <div class="row">
        <div class="box box-success">
          <div class="box-header">
            <h3 class="box-title">Formulario de traspaso</h3>
          </div>
          <div class="box-body" id="general">
            <div id="miVenta">
              <div class="col-lg-12 col-xs-12">
                <!-- AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA    -->

                <div class="col-md-6 col-lg-6 col-sm-6 col-xs-12">
                  <form id="formcompraCodigo" autocomplete="off">
                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                      <label for="codigo">Cantidad [F2]:</label>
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
                      <label for="codigo">Código del producto [F3]:</label>
                    </div>
                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                      <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-barcode" aria-hidden="true"></i></span>
                        <input type="text" class="form-control  input-sm" placeholder="Código" autofocus="" maxlength="13" name="codigo" id="codigo">
                      </div>
                      <br/>
                    </div>

                    <div class="col-md-6 col-lg-6 col-sm-12  col-xs-6">
                      <label for="folio">Sucursal destino:</label>
                    </div>
                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                      <select class="form-control" name="sucursal" id="idSucursal">
                        <option value="0" disabled selected>Seleccione</option>
                        <?php
                        foreach ($sucursales as $sucursal) {
                          if($sucursal['idSucursal']== $miSucursal) {continue;}
                          ?>
                          <option value="<?=$sucursal['idSucursal']?>"><?=strtoupper($sucursal['nombre'])?></option>
                          <?php
                        }
                        ?>
                      </select>
                      <br/>
                    </div>
                  </form>
                </div>


                <button type="button"  class="btn btn-lg btn-success pull-right alert" id="enviarTraspaso"><i class="fa fa-long-arrow-up" aria-hidden="true"></i> Traspasar</button>
                <!--id="cobrar" id="cobrart" AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA    -->
                <br><br>
                <!-- BBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBB -->
                <table id="tbtraspaso" class="table table-striped table-bordered dt-responsive nowrap table-hover table-condensed" cellspacing="0" width="100%" style="background: white!important">
                  <thead>
                    <tr>
                      <th class="bg-primary"><span>Código</span></th>
                      <th class="bg-primary"><span>Descripción</span></th>
                      <th class="bg-primary"><span>Cantidad</span></th>
                      <th class="bg-primary" style="width:80px"><span>Descartar</span></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr></tr>
                  </tbody>
                </table>
                <!-- BBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBB -->

              </div>
            </div>
          </div>
        </div>
      </div>
















      <!-- ========================================================================================================================= -->
      <section class="content">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="box box-warning collapsed-box">
            <div class="box-header">
              <h3 class="box-title">Traspasos enviados</h3>
              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="box-body">
              <div class="col-lg-12 col-xs-12">
                <!-- ñññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññ           -->
                <div class="table-responsive">
                  <!-- <table cellspacing="0" cellpadding="0" id="tbInventario" class="table table-striped table-bordered table-hover table-condensed"> -->
                  <table id="tbTraspasos" class="table table-striped table-bordered dt-responsive nowrap table-hover table-condensed" cellspacing="0" width="100%" style="background: white!important">
                    <thead>
                      <tr>
                        <th class="bg-primary"><span>&nbsp;</span></th>
                        <th class="bg-primary"><span>Fecha</span></th>
                        <th class="bg-primary"><span>Sucural Origen</span></th>
                        <th class="bg-primary"><span>Status</span></th>
                        <th class="bg-primary max-width-100"><span>Acciones</span></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      foreach ($traspasosEnviados as $traspasoEnviado) {
                        if($traspasoEnviado['id_status_traspaso'] == 0){ continue;}
                        ?>
                        <tr data-id="<?=$traspasoEnviado['id']?>">
                          <td class="text-center"><i class="fa fa-long-arrow-up" aria-hidden="true"></i></td>
                          <td class="text-left"><?=date('d/m/Y H:i', strtotime($traspasoEnviado['fecha_salida']))?></td>
                          <td class="text-left"><?=$traspasoEnviado['sucursalOrigen']?></td>
                          <td class="text-left"><?=$traspasoEnviado['status']?></td>
                          <td class="text-center">
                            <a href="#" class="btn btn-primary btn-xs detalleTraspaso" title="detalle" data-idt="<?=$traspasoEnviado['id']?>"><i class="fa fa-eye" aria-hidden="true"></i></a>
                          </td>
                        </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
                <!-- ñññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññ           -->
              </div>
            </div>
          </div>
          <!-- ========================================================================================================================= -->








    </section>
  </section>
</div>

<script type="text/javascript">
var idTraspaso = <?=$idTraspaso?>;
var mifila = "";
</script>
