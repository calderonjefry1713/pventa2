<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pventap extends CI_Controller {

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
    if(!$idUser)
    {
      $dataHeader['titulo']="Login";
      $this->load->view('header',$dataHeader);
      $data['error'] ="";
      $this->load->view('login',$data);
      $dataFooter=array(
        'scripts'=> ""
      );
      $this->load->view('footer',$dataFooter);
      return false;
    }
    $data = array();
    $dataHeader['titulo']="Punto de Venta";
    // -------------------
    $tema = $this->consultas->getConfigsBySucursal($miSucursal);
    $tema = $tema->tema;
    // -------------------

    $dataSidebar = $this->helper->datosSidebar();
    $dataSidebar['classVender']="active";
		$dataSidebar['classVentasPendientes']="active";
    $dataSidebar['tema']="$tema";
    $dataSidebar['usuario']=$user;
    $dataSidebar['impresoras'] = $this->consultas->getTablaWhere("tb_impresoras",array('idSucursal'=>$miSucursal));
    $dataSidebar['impresoraUsuario']=$this->consultas->getImpresoraUsuario($idUser);

    $data['configs']=$this->consultas->getConfigsBySucursal($miSucursal);

    $data['impuesto_si']="hidden";
    if ($data['configs']->impuesto==1) {
      $data['impuesto_si']="";
    }
    $data['monedaString']=$this->consultas->getMonedaString();
    $ventastemp = $this->consultas->getVentaTempByUser($idUser);
    $data['ventastemp'] = $ventastemp->result_array();

    $this->load->view('header',$dataHeader);
    $this->load->view('sidebar',$dataSidebar);
    $this->load->view('generaltemp',$data);
    $this->load->view('main-footer');
    $dataFooter=array(
      'scripts'=> "<script src='".base_url()."js/pventa.js?v=2'></script>"
    );
    $this->load->view('footer',$dataFooter);
  }















  
  
  
  public function ventatemp($id)
  {
    $idUser = $this->session->userdata('idUser');
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
    // comprobar si venta ya fue cerrada
    $venta = $this->consultas->getVentaById($id);
    $clienteVenta = $venta["idCliente"];
    $ventaCerrada = $venta["Total"];
    // si ya fue cerrada redirecionar a venta nueva
    if($ventaCerrada>0){
      redirect(base_url());
      die();
    }
    $rol= $this->session->userdata('rol');
    $user=$this->consultas->getUsers($idUser);
    if(!$idUser)
    {
      $dataHeader['titulo']="Login";
      $this->load->view('header',$dataHeader);
      $data['error'] ="";
      $this->load->view('login',$data);
      $dataFooter=array(
        'scripts'=> ""
      );
      $this->load->view('footer',$dataFooter);
      return false;
    }
    $data = array();
    $dataHeader['titulo']="Punto de Venta";
    // -------------------
    $tema = $this->consultas->getConfigsBySucursal($miSucursal);
    $tema = $tema->tema;
    // -------------------
    
    $dataSidebar = $this->helper->datosSidebar();
    $dataSidebar['classVender']="active";
		$dataSidebar['classVentasPendientes']="active";
    $dataSidebar['tema']="$tema";
    $dataSidebar['usuario']=$user;
    $dataSidebar['impresoras'] = $this->consultas->getTablaWhere("tb_impresoras",array('idSucursal'=>$miSucursal));
    $dataSidebar['impresoraUsuario']=$this->consultas->getImpresoraUsuario($idUser);
    
    $data['configs']=$this->consultas->getConfigs();
    $data['clientes']=$this->consultas->getClientes();
    
    $data['impuesto_si']="hidden";
    if ($data['configs']->impuesto==1) {
      $data['impuesto_si']="";
    }
    $data['monedaString']=$this->consultas->getMonedaString();
    
    $data['idVenta'] = $id;
    $data['idClienteVenta'] = $clienteVenta;
    $data['ventaTemp'] = $this->consultas->getMovimientoVentaAll($id);
    $data['tabla'] = "";
    $data['total'] = 0;
    
    foreach ($data['ventaTemp'] as $temp) {
      $data['total'] += $temp['cantidad']*$temp['precio'];
      $data['tabla'].= "".
      "<tr  class='iditem".$temp['idInventario']."'>".
      "   <td>".$temp['codigo']."</td>".
      "   <td>".$temp['descripcion']."</td>".
      "   <td>".$this->consultas->getMonedaString()." ".number_format($temp['precio'],2)."</td>".
      "   <td>".number_format($temp['cantidad'],2)."</td>".
      "   <td>".$this->consultas->getMonedaString()." ".number_format($temp['cantidad']*$temp['precio'],2)."</td>".
      "   <td class='text-center'>".
      "      <button class='delFila btn btn-danger btn-xs'>".
      "          <i class='fa fa-times-circle' aria-hidden='true'></i>".
      "      </button>".
      "   </td>".
      "   <td class='hidden'>".number_format($temp['cantidad']*$temp['precio'],2)."</td>".
      "</tr>";
    }

    $venta = $this->consultas->getTbVentasById($id);
    $porcentajeDescuento = $venta['descuentoporcentaje'];
    $totalVenta = $this->consultas->getTotalByVentaByMovimientosVentas($id);
    $descuento = number_format($totalVenta * $porcentajeDescuento / 100, 2);
    $nuevoTotal = number_format($totalVenta - $descuento, 2);
    $clssDescuento = "hidden";
    if($porcentajeDescuento > 0){
      $clssDescuento = "";
    }
    $totalesventa = array(
      'subtotal' => $totalVenta,
      'subtotalF' => number_format($totalVenta,2),
      'porcentajeDescuento' => $porcentajeDescuento,
      'descuento' => $descuento,
      'nuevoTotal' => $nuevoTotal
    );
    $data['totalesventa'] = $totalesventa;
    $data['clssDescuento'] = $clssDescuento;


    // ****************************************************
    $dataUpdate = array(
      'swc_pendienteEntregar' => 0,
      'fechaPrometida'=> null
    );
    $this->insertar->updateGralById("tb_ventas",$dataUpdate,$id);
    // ****************************************************

    $this->load->view('header',$dataHeader);
    $this->load->view('sidebar',$dataSidebar);
    $this->load->view('main', $data);
    $this->load->view('main-footer');
    $dataFooter=array(
      'scripts'=> "<script src='".base_url()."js/pventa.js?v=2'></script>"
    );
    $this->load->view('footer',$dataFooter);

  }
}

/* End of file pventap.php */
/* Location: ./application/controllers/pventap.php */
