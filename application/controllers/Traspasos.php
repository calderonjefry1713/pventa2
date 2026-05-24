<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Traspasos extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    if($this->session->userdata('rol')!=1 && $this->session->userdata('rol')!=3){
      redirect(base_url());
    }
  }

  public function Index()
  {
    $idUser = $this->session->userdata('idUser');
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);

    $rol= $this->session->userdata('rol');
    $user=$this->consultas->getUsers($idUser);
    $data = array();
    $dataHeader['titulo']="Crear Traspaso";
    // -------------------
    $tema = $this->consultas->getConfigsBySucursal($miSucursal);
    $tema = $tema->tema;
    // -------------------

    $dataSidebar = $this->helper->datosSidebar();
    $dataSidebar['classTraspasos']="active";
    $dataSidebar['classCrearTraspaso']="active";
    $dataSidebar['tema']="$tema";
    $dataSidebar['usuario']=$user;

    $data['configs']=$this->consultas->getConfigs();
    $data['sucursales'] = $this->consultas->getSucursales();
    $data['miSucursal'] = $miSucursal;
    $data['idTraspaso'] = $this->getIdTraspaso();
    $data['traspasosEnviados'] = $this->consultas->traspasosEnviadosBySucursal($miSucursal);

    $tema = $this->consultas->configTema();
    $this->load->view('header',$dataHeader);
    $this->load->view('sidebar',$dataSidebar);
    $this->load->view('traspasos/crearTraspaso',$data);
    $this->load->view('main-footer');
    $dataFooter=array(
      'scripts'=> "<script src='".base_url()."js/traspasos.js'></script>"
    );
    $dataFooter['scripts'].="<script src='".base_url()."js/tema.js'></script>";
    $this->load->view('footer',$dataFooter);
  }

  private function getIdTraspaso()
  {
    $idUser = $this->session->userdata('idUser');
    // // obtener el ultimo id de traspaso del mismo usuario
    $maxTrapaso = $this->consultas->getMaxIdTraspasoByUser($idUser);
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
    /*print_r($maxTrapaso);
    die;*/

    $dataTraspaso = array(
      'idUsuario' => $idUser,
      'id_sucursal_origen' => $miSucursal
    );

    if($maxTrapaso!=0)
    {
      if($maxTrapaso['id_status_traspaso'] == 0)
      {
        $this->delete->delDetalleDeTraspasosFallidos($maxTrapaso['id']);
        return $maxTrapaso['id'];
      }
    }
    // asignar nuevo traspaso a este usuario
    $idTraspaso = $this->insertar->newTraspaso($dataTraspaso);
    return $idTraspaso;
  } // fn getIdTraspaso

  public function addItemToTraspaso()
  {
    $idTraspaso = $this->input->post('idTraspaso');
    $codigo = $this->input->post('codigo');
    $cantidad = $this->input->post('cantidad');

    $xrespuesta = array(
      'xstatus' => 0,
      'cantidad' => $cantidad
    );
    // verificarProducto()
    $idUser = $this->session->userdata('idUser');


    $idSucursal = $this->consultas->getIdSucursalByUser($idUser);

    $existecodigo =  $this->consultas->comprobarCodigo($codigo,$idSucursal);
    if(!$existecodigo){
      echo json_encode($xrespuesta);
      die();
    }
    // addItemToVenta()
    $item=$this->consultas->getInventarioByCodigoAndSucursal($codigo,$idSucursal);
    $idItem = $item['id'];

    // Vereificar que la cantidad a traspasar no revase el limite en inventario o sea cero
    if(   ($cantidad > $item['cantidad']) ||  ($item['cantidad']==0)  ){
      // al entrar a esta condicion se detetecta que no se cuenta con el suficiente inventario para esta tansaccion
      $xrespuesta = array(
        'xstatus' => 1,
        'cantidad' => $item['cantidad']
      );
      echo json_encode($xrespuesta);
      die();
    }

    $idDetalleTraspaso = 0;
    $reemplazar = 0;

    //comprobar si hay mas de este articulo para nadmas sumarlo
    $exysteItemEnTraspaso = $this->consultas->comprobarItemEnTraspaso($idTraspaso,$idItem);
    if($exysteItemEnTraspaso)
    {
      $detalleTraspasoItem = $this->consultas->getDetalleTraspaso($idTraspaso,$idItem);
      $item = $this->consultas->getInventariobyId($idItem);
      $idDetalleTraspaso = $detalleTraspasoItem['id'];
      $sumCantidad = $cantidad + $detalleTraspasoItem['cantidad_enviada'];
      $dataTraspasoItem = array(
        'cantidad_enviada'=>$sumCantidad
      );
      $whereIdTraspaso = array(
        'id'=>$detalleTraspasoItem['id']
      );
      $this->insertar->updateTraspasoItem($dataTraspasoItem,$whereIdTraspaso);
      $cantidad = $sumCantidad;
      $reemplazar = 1;
    }
    else
    {
      $dataTraspaso = array(
        'id_traspaso' => $idTraspaso,
        'id_inventario' => $idItem,
        'cantidad_enviada' => $cantidad,
        'cantidad_recibida' => 0
      );
      $idDetalleTraspaso = $this->insertar->newDetalleTraspasoItem($dataTraspaso);
    }
    $xrespuesta['xstatus'] = 2; // todo ok
    $xrespuesta['reemplazar'] = $reemplazar;
    $xrespuesta['idDetalleTraspaso'] = $idDetalleTraspaso;
    $xrespuesta['idItem'] = $idItem;
    $xrespuesta['codigo'] = $item['codigo'];
    $xrespuesta['descripcion'] = $item['descripcion'];
    $xrespuesta['cantidad'] = $cantidad;
    echo json_encode($xrespuesta);
  } // Fin fn addItemToTraspaso()

  public function eliminarItemTraspaso()
  {
    $idItemTraspaso = $this->input->post('idItemTraspaso');
    $whereEliminar = array(
      'id' => $idItemTraspaso
    );
    $this->delete->eliminarGral("tb_detalle_traspaso",$whereEliminar);
  }

  public function traspasar()
  {
    $idTraspaso = $this->input->post('idTraspaso');
    $idSucursalDestino = $this->input->post('idSucursal');

    $xrespuesta = array(
      'xstatus' => 0
    );

    if(   !(   is_numeric($idTraspaso)   &&   is_numeric($idSucursalDestino)   )   )
    {
      echo json_encode($xrespuesta);
      die();
    }

    $exiteDetalleDeTraspaso = $this->consultas->comprobarDetalleDeTraspaso($idTraspaso);

    if(!$exiteDetalleDeTraspaso){
      $xrespuesta = array(
        'xstatus' => 1
      );
      echo json_encode($xrespuesta);
      die();
    }

    $xrespuesta = array(
      'xstatus' => 2
    );

    $dataTraspaso = array(
      'id_status_traspaso' => 1,
      'id_sucursal_destino' => $idSucursalDestino,
      'fecha_salida' => date("Y-m-d H:i:s"),
    );

    $whereDetalleTraspaso = array(
      'id' => $idTraspaso
    );

    $this->insertar->updateGral("tb_traspaso",$dataTraspaso,$whereDetalleTraspaso);

    echo json_encode($xrespuesta);

    //Descontar productos traspasados
    //    Traer detalle de traspaso
    $detalleDeTraspaso = $this->consultas->getDetalleByTraspaso($idTraspaso);
    $dataUpdate = array();
    foreach ($detalleDeTraspaso as $itemDeTraspaso) {
      // obtener total actual del item en cuestion
      $datosMiItem = $this->consultas->getInventariobyId($itemDeTraspaso['id_inventario']);
      $nuevaCantidad = $datosMiItem['cantidad']-$itemDeTraspaso['cantidad_enviada'];
      $datosItemDeTraspaso = array(
        'id' => $datosMiItem['id'],
        'cantidad'=> $nuevaCantidad
      );
      array_push($dataUpdate, $datosItemDeTraspaso);
    }

    $this->insertar->actualizaVarios("tb_inventario",$dataUpdate,"id");
  } // Fin fn traspasar()

  public function traspasos()
  {
    $idUser = $this->session->userdata('idUser');
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);

    $rol= $this->session->userdata('rol');
    $user=$this->consultas->getUsers($idUser);
    $data = array();
    $dataHeader['titulo']="Detalle de Traspasos";
    // -------------------
    $tema = $this->consultas->getConfigsBySucursal($miSucursal);
    $tema = $tema->tema;
    // -------------------
    $dataSidebar = $this->helper->datosSidebar();
    $dataSidebar['classTraspasos']="active";
    $dataSidebar['classEstadoTraspaso']="active";
    $dataSidebar['tema']="$tema";
    $dataSidebar['usuario']=$user;

    $traspasosRecibidos = $this->consultas->traspasosRecibidosBySucursal($miSucursal);

    $data['configs']=$this->consultas->getConfigs();
    $data['miSucursal'] = $miSucursal;
    $data['traspasosRecibidos'] = $traspasosRecibidos;

    $tema = $this->consultas->configTema();
    $this->load->view('header',$dataHeader);
    $this->load->view('sidebar',$dataSidebar);
    $this->load->view('traspasos/detalleTraspasos',$data);
    $this->load->view('main-footer');
    $dataFooter=array(
      'scripts'=> "<script src='".base_url()."js/detalleTraspasos.js'></script>"
    );
    $dataFooter['scripts'].="<script src='".base_url()."js/tema.js'></script>";
    $this->load->view('footer',$dataFooter);
  }

  public function detalleTraspaso()
  {
    $idUser = $this->session->userdata('idUser');
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);

    $idTraspaso = $this->input->post('idTraspaso');

    // consulta del traspaso
    $traspaso = $this->consultas->traspasoById($idTraspaso);
    // consulta del detalle
    $detalleTraspaso = $this->consultas->getDetalleByTraspaso($idTraspaso);

    $data = array(
      'traspaso' => $traspaso,
      'detalleTraspaso' => $detalleTraspaso,
      'miSucursal' => $miSucursal
    );

    $this->load->view('traspasos/_detalleTraspaso',$data);
  }

  public function validarItem()
  {
    $idDetalleTraspaso = $this->input->post('idDetalleTraspaso');

    $detalleItemTraspaso = $this->consultas->getDetalleTraspasoByIdDetalle($idDetalleTraspaso);

    $dataUpdate = array(
      'cantidad_recibida' => $detalleItemTraspaso['cantidad_enviada']
    );

    $dataWhere = array(
      'id' => $idDetalleTraspaso
    );

    $this->insertar->updateGral("tb_detalle_traspaso",$dataUpdate,$dataWhere);

    // Cambiar status del traspaso a recibido
    $resultado = $this->insertar->actualizarStatusTranspaso($detalleItemTraspaso['id_traspaso']);

    $this->agregarTraspasoAInventario($detalleItemTraspaso);


  }

  public function validaTraspaso()
  {
    $idTraspaso = $this->input->post('idTraspaso');


    $detalleTraspaso = $this->consultas->getDetalleTraspasoByIdTraspasoNoRecibidas($idTraspaso);

    foreach ($detalleTraspaso as $detalleItem) {
      $dataUpdate = array(
        'cantidad_recibida' => $detalleItem['cantidad_enviada']
      );

      $dataWhere = array(
        'id' => $detalleItem['id']
      );

      $this->insertar->updateGral("tb_detalle_traspaso",$dataUpdate,$dataWhere);

      //agregar traspaso a inventario
      $this->agregarTraspasoAInventario($detalleItem);
    }

    // Cambiar status del traspaso a recibido
    $resultado = $this->insertar->actualizarStatusTranspasoRecibido($idTraspaso);


  }


  public function agregarTraspasoAInventario($detalleItemTraspaso)
  {
    $idUser = $this->session->userdata('idUser');
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);

    // agregar item a inventario
      // Verificar si existe item en sucursal por código
      $verificarSiExisteItemPorCodigo = $this->consultas->getInventarioByCodigoAndSucursal($detalleItemTraspaso['codigo'],$miSucursal);
      if($verificarSiExisteItemPorCodigo){
        // Si si existe
          // obtener nueva cantidad
          $nuevaCantdad = $verificarSiExisteItemPorCodigo['cantidad']+$detalleItemTraspaso['cantidad_enviada'];
          // actualizar cantidad
          $dataActualizarItem = array('cantidad'=>$nuevaCantdad);
          $whereActualizarItem = array('id'=>$verificarSiExisteItemPorCodigo['id']);
          $this->insertar->setProducto($dataActualizarItem,$whereActualizarItem);
      }
      else{
        // si no existe
        // Crear el item en base al de la sucursal de destino, verificando que la cantidad sea la nueva que se envío
        $traspaso = $this->consultas->getFilaWhere("tb_traspaso",array('id'=>$detalleItemTraspaso['id_traspaso']));
        $ItemSucursalOrigen = $this->consultas->getInventarioByCodigoAndSucursal($detalleItemTraspaso['codigo'],$traspaso['id_sucursal_origen']);
        $ItemSucursalDestino = array(
          'codigo' => $ItemSucursalOrigen['codigo'],
          'descripcion' => $ItemSucursalOrigen['descripcion'],
          'costo' => $ItemSucursalOrigen['costo'],
          'precio' => $ItemSucursalOrigen['precio'],
          'precioMayoreo' => $ItemSucursalOrigen['precioMayoreo'],
          'cantidadMayoreo' => $ItemSucursalOrigen['cantidadMayoreo'],
          'idDepartamento' => $ItemSucursalOrigen['idDepartamento'],
          'cantidad' => $detalleItemTraspaso['cantidad_enviada'],
          'idTipo' => $ItemSucursalOrigen['idTipo'],
          'idProveedor' => $ItemSucursalOrigen['idProveedor'],
          'stockCritico' => $ItemSucursalOrigen['stockCritico'],
          'idSucursal' => $miSucursal
        );
        $this->insertar->newProducto($ItemSucursalDestino);
      }
  }

} // Fin Class

?>
