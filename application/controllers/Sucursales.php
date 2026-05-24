<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Sucursales extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    if($this->session->userdata('rol')!=10){
      redirect(base_url());
    }
  }

  public function index()
  {
    $idUser = $this->session->userdata('idUser');
    $rol= $this->session->userdata('rol');
    $user=$this->consultas->getUsers($idUser);
    $data = array();
    $dataHeader['titulo']="Sucursales";

    $dataSidebar = $this->helper->datosSidebar();
    $dataSidebar['classSucursales']="active";

    $dataSidebar['usuario']=$user;
    $tema = $this->consultas->configTema();
    $dataSidebar['tema']="$tema";

    $data['sucursales']=$this->consultas->getSucursales();
    $this->load->view('header',$dataHeader);
    $this->load->view('sidebar',$dataSidebar);
    $this->load->view('sucursales',$data);
    $this->load->view('main-footer');
    $dataFooter=array(
      'scripts'=> "<script src='".base_url()."js/sucursales.js'></script>"
    );
    $dataFooter['scripts'].="<script src='".base_url()."js/tema.js'></script>";
    $this->load->view('footer',$dataFooter);
  }

  public function addSucursalHtml()
  {
    $data = array();
    $data['administradores'] = $this->consultas->getAdmins();
    $this->load->view('_addSucursal',$data);
  }

  public function addSucursal()
  {
    $idAdmin = $this->input->post('idAdmin');
    $nombreSucursal = strtoupper($this->input->post('nombre'));
    $datos = array(
      'nombre'=> $nombreSucursal,
      'telefono'=>$this->input->post('tel'),
      'idAdmin'=>$idAdmin
    );
    $idSucursal = $this->insertar->insertarGral("tb_sucursales",$datos);

    // actualizar sucursal de administradores
    $datosAdmin = array(
      'idSucursal'=>$idSucursal
    );
    $whereAdmin = array(
      'id'=>$idAdmin
    );
    $this->insertar->setUser($datosAdmin,$whereAdmin);

    // crear la configuracion para tal sucursal
    $dataSucursal = array(
      'tema'              => "skin-blue",
      'nombreEmpresa'     => $nombreSucursal,
      'impuesto'          => 0,
      'nombreImpuesto'    => "IVA",
      'impuestoPorciento' => 16,
      'monedaString'      =>'$',
      'tiketera'          => '',
      'idSucursal'        => $idSucursal
    );
    $this->insertar->insertarGral("tb_config",$dataSucursal);
  }

  public function modSucursalHtml()
  {
    $idSucursal = $this->input->post('idSucursal');
    $miSucursal = $this->consultas->getSucursal($idSucursal);
    $datos = array(
      'miSucursal'=>$miSucursal,
      'administradores' => $this->consultas->getAdmins()
    );
    $this->load->view('_modSucursal',$datos);
  }


  public function modSucursal()
  {
    $idSucursal = $this->input->post('idSucursal');
    $nombre = $this->input->post('nombre');
    $idAdmin = $this->input->post('idAdmin');
    $tel = $this->input->post('tel');
    $datos = array(
      'nombre' => strtoupper($nombre),
      'telefono'=> $tel,
      'idAdmin' => $idAdmin
    );
    $where = array(
      'idSucursal'=>$idSucursal
    );
    $this->insertar->updateGral("tb_sucursales",$datos,$where);

    // actualizar sucursal de administradores
    $datosAdmin = array(
      'idSucursal'=>$idSucursal
    );
    $whereAdmin = array(
      'id'=>$idAdmin
    );
    $this->insertar->setUser($datosAdmin,$whereAdmin);
  }

  // public function delSucursal()
  // {
  //   $idSucursal = $this->input->post('idp');
  //   $this->delete->delProveedor($idProv);
  // }





}
?>
