<!DOCTYPE html>
<html>
<head>

    <title>CtlP | Control de negocio y punto de venta</title>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $logo=$this->consultas->configLogo();
     ?>
    <link type="image/x-icon" href="data:image/jpeg;base64,<?=base64_encode( $logo )?>" rel="icon"/>

    <link rel="stylesheet" href="<?= base_url(); ?>css/font-awesome/css/font-awesome.min.css"/>
    <link rel="stylesheet" href="<?= base_url(); ?>css/bootstrap.min.css"/>
    <link rel="stylesheet" href="<?= base_url(); ?>css/bootstrap-switch.css"/>
    <link rel="stylesheet" href="<?= base_url(); ?>css/jquery-ui.min.css"/>
    <link rel="stylesheet" href="<?= base_url(); ?>css/hover.css"/>
    <link rel="stylesheet" href="<?= base_url(); ?>css/multi-select.css"/>
    <link rel="stylesheet" href="<?= base_url(); ?>plugins/select2/select2.min.css"/>

    <!-- datatables -->
    <link rel="stylesheet" href="<?= base_url(); ?>plugins/datatables.min.css"/>
    <link rel="stylesheet" href="<?= base_url(); ?>plugins/Buttons-1.2.2/css/buttons.bootstrap.min.css"/>

    <link rel="stylesheet" href="<?= base_url(); ?>css/style.css"/>
    <link rel="stylesheet" href="<?php echo base_url(); ?>css/login.css"/>
</head>

<body>


  <!-- Modal de Alerta -->
  <div class="modal fade " id="Modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content" id="setBody">
        <div class="modal-header">
          <h4 class="modal-title" id="tituloModal"></h4>
        </div>
        <div class="modal-body" id="contenidoModal">
        </div>
        <div class="modal-footer" id="pieModal">
        </div>

      </div>
    </div>
  </div>



  <!-- Modal de Alerta mini-->
  <div class="modal fade " id="ModalMini" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header modal-header-mini">
          <h4 class="modal-title modal-title-mini" id="tituloModalMini"></h4>
        </div>
        <div class="modal-body modal-body-mini" id="contenidoModalMini">
        </div>
        <div class="modal-footer modal-footer-mini" id="pieModalMini">
        </div>

      </div>
    </div>
  </div>





  <!-- Modal de Alerta XL-->
  <div class="modal fade " id="ModalLG" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header modal-header-lg">
          <h4 class="modal-title" id="tituloModalLG"></h4>
        </div>
        <div class="modal-body modal-body-lg" id="contenidoModalLG">
        </div>
        <div class="modal-footer modal-footer-lg" id="pieModalLG">
        </div>

      </div>
    </div>
  </div>
<!-- <div class="container-fluid"> -->


<br/>
<!-- ******************************** -->
<?php
if($error!="")
{
  ?>
  <div class="container">
    <div class="alert alert-danger alert-dismissible" role="alert">
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><i class="fa fa-times" aria-hidden="true"></i>&nbsp;&nbsp;</button>
      <strong>Error de Acceso.</strong> <?= $error?>, por favor verifique los datos e intente de nuevo.
    </div>
  </div>
  <?php
}
?>
<!-- ******************************** -->
<br/>

<div class="container">
  <div class="row">
    <div class="col-sm-6 col-md-4 col-md-offset-4">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>Ingrese sus datos de acceso</strong>
        </div>
        <div class="panel-body">


          <form class="form" method="post" action="<?= base_url()?>login" id="mylogin">


            <fieldset>
              <div class="row">
                <div class="center-block">
                  <?php
                  $logo=$this->consultas->configLogo();
                  ?>
                  <div class="col-sm-10 col-md-10  col-md-offset-1 col-sm-offset-1 ">
                    <img class="img-responsive" src="data:image/jpeg;base64,<?=base64_encode( $logo )?>" alt="">
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-sm-12 col-md-10  col-md-offset-1 ">
                  <div class="form-group">
                    <div class="input-group">
                      <span class="input-group-addon">
                        <i class="fa fa-user" aria-hidden="true"></i>
                      </span>
                      <input class="form-control" placeholder="Usuario" name="usuario" type="text" autofocus>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="input-group">
                      <span class="input-group-addon">
                        <i class="fa fa-key" aria-hidden="true"></i>
                      </span>
                      <input class="form-control" placeholder="Contraseña" name="pass" type="password" value="">
                    </div>
                  </div>
                  <div class="form-group">
                    <input type="submit" class="btn btn-lg btn-primary btn-block"  value="Acceder">
                  </div>
                </div>
              </div>
            </fieldset>
          </form>
        </div>
        <div class="panel-footer ">
          ¿No tiene una cuenta? Contacte al administrador.
        </div>
      </div>
    </div>
  </div>
</div>
