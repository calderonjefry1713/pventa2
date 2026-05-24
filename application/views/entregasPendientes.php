<link rel="stylesheet" href="<?php echo base_url() ?>plugins/eonasdan-bootstrap-datetimepicker/build/css/bootstrap-datetimepicker.min.css" />
<!-- ******************************************************************************************************************* -->
<!-- ******************************************************************************************************************* -->
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->

    <!-- Main content -->
    <section class="content">
        <section class="content">
            <!-- Small boxes (Stat box) -->
            <div class="row">
                <div class="box box-success">
                    <div class="box-header">
                        <h3 class="box-title">Entregas pendientes</h3>
                    </div>
                    <div class="box-body">
                        <div class="col-lg-12 col-xs-12">
                            <!-- ñññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññññ           -->
                            <div class="table-responsive">
                                <!-- <table cellspacing="0" cellpadding="0" id="tbInventario" class="table table-striped table-bordered table-hover table-condensed"> -->
                                <table id="tb_entregasPendientes" class="table table-striped table-bordered dt-responsive nowrap table-hover table-condensed" cellspacing="0" width="100%" style="background: white!important">
                                    <thead>
                                        <tr>
                                            <th class="bg-primary text-center"><span>Id venta</span></th>
                                            <th class="bg-primary"><span>Cliente</span></th>
                                            <th class="bg-primary text-center"><span>Fecha venta</span></th>
                                            <th class="bg-primary text-center"><span>Fecha prometida</span></th>
                                            <th class="bg-primary text-center"><span>Importe</span></th>
                                            <th class="bg-primary text-center"><span>Opciones</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($ventas as $venta) {
                                        ?>
                                            <tr>
                                                <td><?= $venta['id'] ?></td>
                                                <td><?= $venta['cliente'] ?></td>
                                                <td class="text-center"><?= date('d/m/Y', strtotime($venta['Fecha'])) ?></td>
                                                <td class="text-center"><?= date('d/m/Y', strtotime($venta['fechaPrometida'])) ?></td>
                                                <td class="text-right"><?=$monedaString?> <?= number_format($venta['Total'],2) ?></td>
                                                <td class="text-center">
                                                    <button class="btn btn-xs btn-info detalle" data-id="<?= $venta['id'] ?>"><i class="fa fa-eye"></i></button>
                                                    <button class="btn btn-xs btn-success entregar" data-id="<?= $venta['id'] ?>">Entregar</button>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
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
</div>
<!-- /.content-wrapper -->

<!-- ******************************************************************************************************************* -->
<!-- ******************************************************************************************************************* -->