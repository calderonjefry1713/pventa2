<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Principal extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
  }

  public function index()
  {
    $idUser = $this->session->userdata('idUser');
    $rol = $this->session->userdata('rol');
    $user = $this->consultas->getUsers($idUser);
    if (!$idUser) {
      $dataHeader['titulo'] = "Login";
      //$this->load->view('header',$dataHeader);
      $data['error'] = "";
      $this->load->view('login', $data);
      $dataFooter = array(
        'scripts' => ""
      );
      $this->load->view('footer', $dataFooter);
      return false;
    } else if ($rol == "10") // super Administrador
    {
      $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
      // -------------------
      $sucursal = $this->consultas->getConfigsBySucursal($miSucursal);
      $tema = $sucursal->tema;
      // -------------------
      $data['msj'] = "";
      $dataHeader['titulo'] = "Super Administrador";

      $dataSidebar = $this->helper->datosSidebar();

      $dataSidebar['tema'] = "$tema";
      $dataSidebar['usuario'] = $user;

      $consultasWitget = $this->consultas->consultasIniciales($miSucursal);
      $data = array_merge($data, $consultasWitget);
      $data['listaUsuarios'] = $this->consultas->getUsersBySucursal($miSucursal);

      $listaSucursales = $this->consultas->getSucursales();
      $data['listaSucursales'] = $listaSucursales;


      $data['monedaString'] = $this->consultas->getMonedaString();
      $this->load->view('header', $dataHeader);
      $this->load->view('sidebar', $dataSidebar);
      $this->load->view('superadmin-inicio', $data);
      $this->load->view('main-footer');
      $dataFooter = array(
        'scripts' => "<script src='" . base_url() . "js/admin.js'></script>"
      );
      $dataFooter['scripts'] .= "<script src='" . base_url() . "js/tema.js'></script>";
      $this->load->view('footer', $dataFooter);
    } else if ($rol == "1" || $rol == "3") // Administrador, Reportes
    {
      $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
      // -------------------
      $tema = $this->consultas->getConfigsBySucursal($miSucursal);
      $tema = $tema->tema;
      // -------------------
      $data['msj'] = "";
      $dataHeader['titulo'] = "Admin";

      $dataSidebar = $this->helper->datosSidebar();

      $dataSidebar['tema'] = "$tema";
      $dataSidebar['usuario'] = $user;
      $consultasWitget = $this->consultas->consultasIniciales($miSucursal);
      $data = array_merge($data, $consultasWitget);
      $data['listaUsuarios'] = $this->consultas->getUsersBySucursal($miSucursal);
      $data['monedaString'] = $this->consultas->getMonedaString();
      $this->load->view('header', $dataHeader);
      $this->load->view('sidebar', $dataSidebar);
      $this->load->view('admin-inicio', $data);
      $this->load->view('main-footer');
      $dataFooter = array(
        'scripts' => "<script src='" . base_url() . "js/admin.js'></script>"
      );
      $dataFooter['scripts'] .= "<script src='" . base_url() . "js/tema.js'></script>";
      $this->load->view('footer', $dataFooter);
    } else if ($rol == "2") // Simple vendedor mortal
    {
      $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
      // -------------------
      $tema = $this->consultas->getConfigsBySucursal($miSucursal);
      $tema = $tema->tema;
      // -------------------
      $data = array();
      $dataHeader['titulo'] = "Punto de Venta";
      $dataSidebar = $this->helper->datosSidebar();
      $dataSidebar['tema'] = "$tema";
      $dataSidebar['usuario'] = $user;

      $data['configs'] = $this->consultas->getConfigsBySucursal($miSucursal);

      $data['impuesto_si'] = "hidden";
      if ($data['configs']->impuesto == 1) {
        $data['impuesto_si'] = "";
      }
      $data['monedaString'] = $this->consultas->getMonedaString();
      $data['clientes'] = $this->consultas->getClientes();
      $data['idVenta'] = $this->getIdVenta();

      $dataSidebar['impresoras'] = $this->consultas->getTablaWhere("tb_impresoras", array('idSucursal' => $miSucursal));
      $dataSidebar['impresoraUsuario'] = $this->consultas->getImpresoraUsuario($idUser);
      $data['tabla'] = "";

      $totalesventa = array(
        'subtotal' => 0,
        'subtotalF' => number_format(0, 2),
        'porcentajeDescuento' => 0,
        'descuento' => 0,
        'nuevoTotal' => 0
      );
      $data['totalesventa'] = $totalesventa;
      $data['idClienteVenta'] = 1;

      $clssDescuento = "hidden";
      $totalesventa = array(
        'subtotal' => 0.00,
        'subtotalF' => number_format(0, 2),
        'porcentajeDescuento' => 0,
        'descuento' => 0,
        'nuevoTotal' => 0
      );
      $data['totalesventa'] = $totalesventa;
      $data['clssDescuento'] = $clssDescuento;


      $this->load->view('header', $dataHeader);
      $this->load->view('sidebar', $dataSidebar);
      $this->load->view('main', $data);
      $this->load->view('main-footer');
      $dataFooter=array(
        'scripts'=> ""
      );
      $dataFooter['scripts'].="<script src='".base_url()."plugins/moment/moment.js'></script>";
      $dataFooter['scripts'].='<script src="'.base_url().'plugins/eonasdan-bootstrap-datetimepicker/src/js/bootstrap-datetimepicker.js"></script>';
      $dataFooter['scripts'].='<script src="'.base_url().'plugins/eonasdan-bootstrap-datetimepicker/src/js/locales/bootstrap-datetimepicker.es.js"></script>';
      $dataFooter['scripts'].="<script src='".base_url()."js/pventa.js?v=3'></script>";
      $this->load->view('footer', $dataFooter);
    }
  }

  private function getIdVenta()
  {
    $idUser = $this->session->userdata('idUser');
    // // obtener el ultimo id de ventas del mismo usuario
    $maxIdVentas = $this->consultas->getMaxIdVentasByUser($idUser);
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
    /*print_r($maxIdVentas);
    die;*/

    $dataVenta = array(
      'idUsuario' => $idUser,
      'idSucursal' => $miSucursal
    );

    if ($maxIdVentas != 0) {
      if (!$this->consultas->isTempVenta($maxIdVentas['id'])) {

        if ($maxIdVentas != 0) {
          if ($maxIdVentas['Total'] <= 0) {
            $this->delete->delMovimientosFallidos($maxIdVentas['id']);
          }
          if ($maxIdVentas['Total'] <= 0) {
            return $maxIdVentas['id'];
          } else {
            $idVenta = $this->insertar->newVenta($dataVenta);
            return $idVenta;
          }
        }
        // asignar nueva venta a este usuario
        $idVenta = $this->insertar->newVenta($dataVenta);
      } else {
        $idVenta = $this->insertar->newVenta($dataVenta);
      }
    } else {
      $idVenta = $this->insertar->newVenta($dataVenta);
      return $idVenta;
    }
    return $idVenta;
  }

  public function logout()
  {
    $this->session->sess_destroy();
    redirect(base_url(), 'refresh');
  }

  public function tema()
  {
    $tema = $this->input->post('tema');
    $tema = array('tema' => $tema);
    $idUser = $this->session->userdata('idUser');
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
    $this->insertar->setConfigBySucursal($tema, $miSucursal);
  }

  public function formatoMonedaChile()
  {
    $numero =   $tema = $this->input->post('numero');
    if ($numero < 1) {
      die("0");
    }
    echo number_format($numero, 2);
  }
}
