<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Codbarras extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    if($this->session->userdata('rol')!=1){
      redirect(base_url());
    }
  }


  public function index()
  {
    $idUser = $this->session->userdata('idUser');
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
    $rol= $this->session->userdata('rol');
    $user=$this->consultas->getUsers($idUser);

    $this->delete->eliminarGral("tb_codigos_temporales",array("idUsuario"=>$idUser));

    $data = array();
    $dataHeader['titulo']="Generar Código de barras";

    $dataSidebar = $this->helper->datosSidebar();
    $dataSidebar['classInventario']="active";
    $dataSidebar['classInventarioCBarras']="active";

    $dataSidebar['usuario']=$user;

    // -------------------
    $tema = $this->consultas->getConfigsBySucursal($miSucursal);
    $tema = $tema->tema;
    // -------------------
    $inventario = $this->consultas->getInventario();
    $data['inventario']=$inventario;
    $dataSidebar['tema']="$tema";
    $this->load->view('header',$dataHeader);
    $this->load->view('sidebar',$dataSidebar);
    $this->load->view('inventario/codbarras',$data);
    $this->load->view('main-footer');
    $dataFooter=array(
      'scripts'=> ""
    );
    $dataFooter['scripts'].="<script src='".base_url()."js/codigosBarras.js'></script>";
    $dataFooter['scripts'].="<script src='".base_url()."js/tema.js'></script>";
    $this->load->view('footer',$dataFooter);
  }



  public function imprimirCodigos()
  {
    $idUser = $this->session->userdata('idUser');
    $codigosTemporales = $this->consultas->getTablaWhere("tb_codigos_temporales",array('idUsuario'=>$idUser));
    $data=array(
      'codigosTemporales' => $codigosTemporales
    );
    $this->load->view('_imprimirCodigos',$data);
  }

  public function AddCodeTemporal()
  {
    $codigo = $this->input->post('codigo');

    $idUser = $this->session->userdata('idUser');
    $idSucursal = $this->consultas->getIdSucursalByUser($idUser);

    $miItem = $this->consultas->getInventarioByCodigoAndSucursal($codigo,$idSucursal);

    if(!$miItem){
      $respuesta = array('status' => 0 );
      echo json_encode($respuesta);
      return ;
      return;
    }

    $datosCodigo = array(
      'codigo' => $miItem['codigo'],
      'idUsuario' => $idUser,
      'descripcion' => $miItem['descripcion']
    );
    $idCodigoTemporal = $this->insertar->insertarGral("tb_codigos_temporales",$datosCodigo);
    $datosCodigo["status"] = 1;
    $datosCodigo["idCodigoTemporal"] = $idCodigoTemporal;
    echo json_encode($datosCodigo);
    return ;
  }

  // ====================================================================
  public function makeBarCode($code = '')
  {
    if(   strlen($code)>12   ){
      $code = substr($code, 0, -1);
    }

    $this->load->library('Zend');
    $this->zend->load('Zend/Barcode');

    Zend_Barcode::render('ean13', 'image', array('text'=>$code), array());
  }

  public function delCodigoTemporal()
  {
    $idCodigoTemporal = $this->input->post('idCodigoTemporal');
    $whereEliminar = array(
      'idCodigoTemporal' => $idCodigoTemporal
    );
    $this->delete->eliminarGral("tb_codigos_temporales",$whereEliminar);
  }

}
?>
