<!-- ******************************************************************************************************************* -->
<!-- ******************************************************************************************************************* -->
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Detalle de traspasos
      <small>&nbsp;</small>
    </h1>
  </section>

  <!-- Main content -->
  <section class="content">
    <div id="msj"></div>
    <!-- ========================================================================================================================= -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="box box-primary">
          <div class="box-header">
            <h3 class="box-title">Traspasos pendientes de recibir</h3>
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
                      <th class="bg-primary"><center>id</center></th>
                      <th class="bg-primary"><span>Fecha de envío</span></th>
                      <th class="bg-primary"><span>Sucural Origen</span></th>
                      <th class="bg-primary"><span>Status</span></th>
                      <th class="bg-primary max-width-100"><span>Acciones</span></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    foreach ($traspasosRecibidos as $traspasoRecibido) {
                      if($traspasoRecibido['id_status_traspaso'] != 1 && $traspasoRecibido['id_status_traspaso'] != 3){ continue;}
                      ?>
                      <tr data-id="<?=$traspasoRecibido['id']?>">
                        <td class="text-center"><i class="fa fa-long-arrow-down" aria-hidden="true"></i></td>
                        <td class="text-center"><?=$traspasoRecibido['id']?></td>
                        <td class="text-left"><?=date('d/m/Y H:i', strtotime($traspasoRecibido['fecha_salida']))?></td>
                        <td class="text-left"><?=$traspasoRecibido['sucursalOrigen']?></td>
                        <td class="text-left"><?=$traspasoRecibido['status']?></td>
                        <td class="text-center">
                          <a href="#" class="btn btn-primary btn-xs detalleTraspaso" title="detalle" data-idt="<?=$traspasoRecibido['id']?>"><i class="fa fa-eye" aria-hidden="true"></i></a>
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




















        <!-- ========================================================================================================================= -->
        <section class="content">
          <!-- Small boxes (Stat box) -->
          <div class="row">
            <div class="box box-success collapsed-box">
              <div class="box-header">
                <h3 class="box-title">Traspasos Recibidos</h3>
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
                          <th style="background:#00a65a;color:#fff"><span>&nbsp;</span></th>
                          <th style="background:#00a65a;color:#fff" class="text-center"><span>id</span></th>
                          <th style="background:#00a65a;color:#fff"><span>Fecha de envío</span></th>
                          <th style="background:#00a65a;color:#fff"><span>Fecha de recibo</span></th>
                          <th style="background:#00a65a;color:#fff"><span>Sucural Origen</span></th>
                          <th style="background:#00a65a;color:#fff"><span>Status</span></th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        foreach ($traspasosRecibidos as $traspasoRecibido) {
                          if($traspasoRecibido['id_status_traspaso'] != 2){ continue;}
                          ?>
                          <tr data-id="<?=$traspasoRecibido['id']?>">
                            <td class="text-center"><i class="fa fa-long-arrow-down" aria-hidden="true"></i></td>
                            <td class="text-center"><?=$traspasoRecibido['id']?></td>
                            <td class="text-left"><?=date('d/m/Y H:i', strtotime($traspasoRecibido['fecha_salida']))?></td>
                            <td class="text-left"><?=date('d/m/Y H:i', strtotime($traspasoRecibido['fecha_llegada']))?></td>
                            <td class="text-left"><?=$traspasoRecibido['sucursalOrigen']?></td>
                            <td class="text-left"><?=$traspasoRecibido['status']?></td>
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


















            <!-- Your Page Content Here -->
          </section>
        </section>
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- ******************************************************************************************************************* -->
    <!-- ******************************************************************************************************************* -->
