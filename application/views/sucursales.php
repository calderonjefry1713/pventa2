<!-- ******************************************************************************************************************* -->
<!-- ******************************************************************************************************************* -->
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Administrar Sucursales
      <small>&nbsp;</small>
    </h1>
    <!-- <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
    <li class="active">Here</li>
  </ol> -->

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
          <h3 class="box-title">Lista de sucursales</h3>
          <!-- ****************************** -->
          <div class="pull-right box-tools">
            <button type="button" class="btn btn-primary btn-sm" id="btnNuevaSucursal" data-toggle="tooltip" title="Agregar nueva sucursal" data-original-title="Agregar nueva sucursal">
              <i class="fa fa-university" aria-hidden="true"></i> Nueva sucursal
            </button>
          </div>
          <!-- ****************************** -->
        </div>
        <div class="box-body">
          <div class="col-lg-12 col-xs-12">
            <!-- ñññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññ           -->
            <div class="table-responsive">
              <!-- <table cellspacing="0" cellpadding="0" id="tbInventario" class="table table-striped table-bordered table-hover table-condensed"> -->
              <table id="tbSucursales" class="table table-striped table-bordered dt-responsive nowrap table-hover table-condensed" cellspacing="0" width="100%" style="background: white!important">
                <thead>
                  <tr>
                    <th class="bg-primary"><span>&nbsp;</span></th>
                    <th class="bg-primary"><span>Nombre</span></th>
                    <th class="bg-primary"><span>Teléfono</span></th>
                    <th class="bg-primary"><span>Administrador</span></th>
                    <th class="bg-primary max-width-100"><span>Editar</span></th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  foreach ($sucursales as $sucursal) {
                    ?>
                    <tr data-id="<?=$sucursal['idSucursal']?>">
                      <td class="text-center"><i class="fa fa-university" aria-hidden="true"></i></td>
                      <td class="text-left text-uppercase"><?=$sucursal['nombre']?></td>
                      <td class="text-center"><?=$sucursal['telefono']?></td>
                      <td class="text-left text-uppercase"><?=$sucursal['admin']?></td>
                      <td class="text-center">
                        <a class="btn btn-primary btn-xs editarsuc" data-idsuc="<?=$sucursal['idSucursal']?>"><i class="fa fa-pencil" aria-hidden="true"></i></a>
                        <!-- <a href="#" class="btn btn-danger btn-xs delsuc" title="Eliminar" data-idp="<?=$sucursal['idSucursal']?>"><i class="fa fa-trash" aria-hidden="true"></i></a> -->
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

        <!-- Your Page Content Here -->
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- ******************************************************************************************************************* -->
    <!-- ******************************************************************************************************************* -->
