<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class EntregasPendientes extends CI_Controller {

  public function __construct()
  {
    parent::__construct();
    if(!$this->session->userdata('rol')){
      redirect(base_url());
    }
  }

  public function index()
  {
    $idUser = $this->session->userdata('idUser');
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
    $rol= $this->session->userdata('rol');
    $user=$this->consultas->getUsers($idUser);
    $dataHeader['titulo']="Créditos";
    $data = array();

    $dataSidebar = $this->helper->datosSidebar();
    $dataSidebar['classEntregasPendientes']="active";

    $dataSidebar['usuario']=$user;

    // -------------------
    $tema = $this->consultas->getConfigsBySucursal($miSucursal);
    $tema = $tema->tema;
    // -------------------
    $ventas = $this->consultas->getEntregasPendientesBySucursal($miSucursal);
    $data['ventas']=$ventas;
    $data['monedaString']=$this->consultas->getMonedaString();
    $dataSidebar['tema']="$tema";
    $this->load->view('header',$dataHeader);
    $this->load->view('sidebar',$dataSidebar);
    $this->load->view('entregasPendientes',$data);
    $this->load->view('main-footer');
    $dataFooter=array(
      'scripts'=> ""
    );
    $dataFooter['scripts'].="<script src='".base_url()."plugins/moment/moment.js'></script>";
    $dataFooter['scripts'].='<script src="'.base_url().'plugins/eonasdan-bootstrap-datetimepicker/src/js/bootstrap-datetimepicker.js"></script>';
    $dataFooter['scripts'].='<script src="'.base_url().'plugins/eonasdan-bootstrap-datetimepicker/src/js/locales/bootstrap-datetimepicker.es.js"></script>';
    $dataFooter['scripts'].="<script src='".base_url()."js/entregasPendientes.js'></script>";
    $dataFooter['scripts'].="<script src='".base_url()."js/tema.js'></script>";
    $this->load->view('footer',$dataFooter);
  }

} // fin class

/* End of file pventap.php */
/* Location: ./application/controllers/pventap.php */
