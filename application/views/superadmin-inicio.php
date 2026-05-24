
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Area de super Administrador
    </h1>
  </section>

  <!-- Main content -->
  <section class="content">
      <!-- ######################################################################################################################################## -->
      <div class="box box-success">
        <div class="box-header">
          <h3 class="box-title">Recaudación del día por sucursal</h3>
        </div>
        <div class="box-body">
          <div class="col-lg-12 col-xs-12">
            <!-- ñññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññ           -->
            <div class="table-responsive">
              <!-- <table cellspacing="0" cellpadding="0" id="tbInventario" class="table table-striped table-bordered table-hover table-condensed"> -->
              <table id="tbUsuarios" class="table table-striped table-bordered dt-responsive nowrap table-hover table-condensed" cellspacing="0" width="100%" style="background: white!important">
                <thead>
                  <tr>
                    <th class="bg-primary"><span>&nbsp;</span></th>
                    <th class="bg-primary"><span>Nombre(s)</span></th>
                    <th class="bg-primary"><span>Recaudación Tarjeta</span></th>
                    <th class="bg-primary"><span>Recaudación Efectivo</span></th>
                    <th class="bg-primary"><span>Recaudación total</span></th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  foreach ($listaSucursales as $sucursal) {
                    ?>
                    <tr data-id="<?=$sucursal['idSucursal']?>" >
                      <td class="text-center"><i class="fa fa-university" aria-hidden="true"></i></td>
                      <td class="text-left"><?=$sucursal['nombre']?></td>


                      <td class="text-center"><?=$monedaString?> <?= number_format($this->consultas->getRecaudacionByTipoPAgoBySucursal($sucursal['idSucursal'],1),2)?></td>
                      <td class="text-center"><?=$monedaString?> <?= number_format($this->consultas->getRecaudacionByTipoPAgoBySucursal($sucursal['idSucursal'],0),2)?></td>
                      <td class="text-center"><?=$monedaString?> <?= number_format($this->consultas->getRecaudacionBySucursal($sucursal['idSucursal']),2)?></td>

                    </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
              <!-- ñññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññ           -->
            </div>
          </div>
        </div>
      <!-- ######################################################################################################################################## -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
