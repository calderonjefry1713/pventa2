<!-- ******************************************************************************************************************* -->
<!-- ******************************************************************************************************************* -->
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Código
      <small>de barras  <small>EAN13</small></small>
    </h1>
  </section>

  <!-- Main content -->
  <section class="content">
    <div id="msj"></div>
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row hidden-print">
        <div class="box box-success">
          <div class="box-header">
            <h3 class="box-title">Generar código de barras</h3>
          </div>
          <div class="box-body">
            <div class="col-lg-12 col-xs-12">
              <!-- ñññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññ           -->
              <form id="formBarCode" autocomplete="off">
                <div class="col-md-3 col-lg-2 col-xs-12">
                  <label for="codigo">Código de producto:</label>
                </div>

                <div class="col-md-4 col-lg-4 col-xs-12">
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-barcode" aria-hidden="true"></i></span>
                    <input type="text" class="form-control" placeholder="Código" maxlength="13" name="makecodigo" id="makecodigo" autofocus="" required="required">
                    <span class="input-group-btn">
                      <button type="button" class="btn btn-primary  makecodebar">Dibujar</button>
                    </span>
                  </div>
                </div>
              </form>
              <br>
              <div class="clearfix"></div><br>
              <div class="row">
                <div class="col-md-4 col-lg-4 col-xs-12">
                  <div id="barcodeimg">
                  </div>
                </div>
              </div>
              <!-- ñññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññ           -->
            </div>
          </div>
        </div>
      </div>
      <!-- ========================================================================================================================= -->










      <!-- Small boxes (Stat box) -->
      <div class="row hidden-print">
        <div class="box box-success">
          <div class="box-header hidden-print">
            <h3 class="box-title">Imprimir varios códigos de barras</h3>
          </div>
          <div class="box-body">
            <div class="col-lg-12 col-xs-12">
              <!-- ñññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññ           -->
              <form id="addBarCode" autocomplete="off" class="hidden-print">
                <div class="col-md-3 col-lg-2 col-xs-12">
                  <label for="codigo">Código de producto [F3]:</label>
                </div>

                <div class="col-md-4 col-lg-4 col-xs-12">
                  <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-barcode" aria-hidden="true"></i></span>
                    <input type="text" class="form-control"id="inpCode"  placeholder="Código" maxlength="13" name="makecodigo"  autofocus="" required="required">
                    <span class="input-group-btn">
                      <button type="button" class="btn btn-primary" id="addCode">Agregar</button>
                    </span>
                  </div>
                </div>
                <button type="button" class="btn btn-primary" id="impCodigos"><i class="fa fa-print"></i> Imprimir</button>
              </form>
              <br>

              <table id="tbCodigos" class="table table-striped table-bordered dt-responsive nowrap table-hover table-condensed" cellspacing="0" width="100%" style="background: white!important">
                <thead>
                  <tr>
                    <th class="bg-primary"><span>&nbsp;</span></th>
                    <th class="bg-primary"><span>Código</span></th>
                    <th class="bg-primary"><span>Descripción</span></th>
                    <th class="bg-primary max-width-100"><span>Acciones</span></th>
                  </tr>
                </thead>
                <tbody>
                  <tr></tr>
                </tbody>
              </table>
              <!-- ñññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññ           -->
            </div>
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
