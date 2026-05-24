<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pventa extends CI_Controller
{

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
    $rol = $this->session->userdata('rol');
    $user = $this->consultas->getUsers($idUser);
    $data = array();
    $dataHeader['titulo'] = "Punto de Venta";
    // -------------------
    $tema = $this->consultas->getConfigsBySucursal($miSucursal);
    $tema = $tema->tema;
    // -------------------
    $dataSidebar = $this->helper->datosSidebar();
    $dataSidebar['classVender'] = "active";
    $dataSidebar['classNuevaVenta'] = "active";
    $dataSidebar['tema'] = "$tema";
    $dataSidebar['usuario'] = $user;
    $dataSidebar['impresoraUsuario'] = $this->consultas->getImpresoraUsuario($idUser);
    $data['configs'] = $this->consultas->getConfigsBySucursal($miSucursal);
    $dataSidebar['impresoras'] = $this->consultas->getTablaWhere("tb_impresoras", array('idSucursal' => $miSucursal));

    $data['impuesto_si'] = "hidden";
    if ($data['configs']->impuesto == 1) {
      $data['impuesto_si'] = "";
    }
    $data['monedaString'] = $this->consultas->getMonedaString();
    $data['clientes'] = $this->consultas->getClientes();
    $data['idVenta'] = $this->getIdVenta();
    $data['tabla'] = "";

    $totalesventa = array(
      'subtotal' => 0,
      'subtotalF' => number_format(0,2),
      'porcentajeDescuento' => 0,
      'descuento' => 0,
      'nuevoTotal' => 0
    );
    $data['totalesventa'] = $totalesventa;
    $data['idClienteVenta'] = 1;

    $clssDescuento = "hidden";
      $totalesventa = array(
        'subtotal' => 0.00,
        'subtotalF' => number_format(0,2),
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

  public function relacionarImpresora()
  {
    $idImpresora = $this->input->post('idImpresora');
    $idVendedor = $this->session->userdata('idUser');
    $this->delete->eliminarGral("tb_usuario_impresora", array('idUsuario' => $idVendedor));
    $this->insertar->insertarGral("tb_usuario_impresora", array('idUsuario' => $idVendedor, 'idImpresora' => $idImpresora));
  }

  public function NuevaVenta()
  {
    $idUser = $this->session->userdata('idUser');
    // // obtener el ultimo id de ventas del mismo usuario
    $maxIdVentas = $this->consultas->getMaxIdVentasByUser($idUser);

    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);

    $dataVenta = array(
      'idUsuario' => $idUser,
      'idSucursal' => $miSucursal
    );
    if ($maxIdVentas != 0) {
      if ($maxIdVentas['Total'] <= 0) {
        $this->delete->delMovimientosFallidos($maxIdVentas['id']);
      }
      if ($maxIdVentas['Total'] <= 0) {
        echo $maxIdVentas['id'];
        die();
      } else {
        $idVenta = $this->insertar->newVenta($dataVenta);
        echo $idVenta;
        die();
      }
    }

    // asignar nueva venta a este usuario
    $idVenta = $this->insertar->newVenta($dataVenta);
    echo $idVenta;
  }

  public function delItemToVenta()
  {
    $idVenta = $this->input->post('idv');
    $idItem = $this->input->post('idItem');
    // $item = $this->consultas->getInventario($codigoItem);
    //$this->delete->delMovimiento($idVenta, $item['id']);
    $this->delete->eliminarGral("tb_movimientosventas", array('idVenta' => $idVenta, 'idInventario' => $idItem));
    //echo $this->consultas->getTotalVentaConDescuento($idVenta);
    // ===============================================================
    $venta = $this->consultas->getTbVentasById($idVenta);
    $porcentajeDescuento = $venta['descuentoporcentaje'];
    $totalVenta = $this->consultas->getTotalByVentaByMovimientosVentas($idVenta);
    $descuento = number_format($totalVenta * $porcentajeDescuento / 100, 2);
    $nuevoTotal = number_format($totalVenta - $descuento, 2);
    $respuesta = array(
      'subtotal' => $totalVenta,
      'porcentajeDescuento' => $porcentajeDescuento,
      'descuento' => $descuento,
      'nuevoTotal' => $nuevoTotal
    );
    echo json_encode($respuesta);
  }

  public function v_recibido()
  {
    $total = $this->input->post('total');
    $idVenta = $this->input->post('idVenta');
    $impuesto = $this->input->post('impuesto');
    $tipo = $this->input->post('tipo');
    $descuento = $this->input->post('descuento');

    $total = $this->consultas->getTotalVentaConDescuento($idVenta);

    $data = array(
      'total' => $total,
      'idVenta' => $idVenta,
      'impuesto' => $impuesto,
      'descuento' => $descuento,
      'tipo' => $tipo
    );
    if ($impuesto) {
      $configs = $this->consultas->getConfigs();
      $data['impuestoPorciento'] = $configs->impuestoPorciento;
      $data['nombreImpuesto'] = $configs->nombreImpuesto;
    }
    $data['monedaString'] = $this->consultas->getMonedaString();
    if ($tipo == 0) {
      $this->load->view('_cobrar', $data);
    } elseif ($tipo == 1) {
      $this->load->view('_cobrar2', $data);
    } elseif ($tipo == 2) {
      $data['cliente'] = $this->consultas->getClienteByIdVenta($idVenta);
      $data['plazoTipo'] = $this->consultas->getTabla("tb_plazo_tipo");
      $this->load->view('_nuevoCredito', $data);
    }
  }

  public function newCredito()
  {
    $total = $this->input->post('total');
    $idVenta = $this->input->post('idVenta');
    $abono = $this->input->post('recibido');
    $numeroplazo = $this->input->post('numeroplazo');
    $idPlazoTipo = $this->input->post('idPlazoTipo');
    $idTipoPago = $this->input->post('idTipoPago');

    if ($abono < 1) {
      $abono = 0;
    }
    // --
    // ingresa los valores a tb_creditos
    $datosNewCredito = array(
      'idVenta' => $idVenta,
      'plazoNum' => $numeroplazo,
      'plazoTipo' => $idPlazoTipo
    );
    $this->insertar->insertarGral("tb_creditos", $datosNewCredito);

    // ingresa los valores a tb_abonos
    $dataNewAbono = array(
      'idVenta' => $idVenta,
      'idUsuario' => $this->session->userdata('idUser'),
      'fecha' => date("Y-m-d H:i:s"),
      'monto' => $abono,
      'tipoPago' => $idTipoPago
    );
    $this->insertar->insertarGral("tb_abonos", $dataNewAbono);
    // // serializa resultado
  }

  public function concretarVenta()
  {
    $total = $this->input->post('total');
    $idVenta = $this->input->post('idVenta');
    $recibido = $this->input->post('recibido');
    $impuesto = $this->input->post('impuesto');
    $tipo = $this->input->post('tipo'); // [0]efectivo, [1]tarjeta, [2]credito
    $idTipoPago = $this->input->post('idTipoPago');
    $descuento = $this->input->post('descuento');

    $total = $this->consultas->getTotalVentaConDescuento($idVenta);

    $impuestoPorciento = 0;
    $nombreImpuesto = "";
    $credito = 0;
    $cambio = 0;
    if ($tipo == 0) {
      $cambio = $recibido - $total;
    } elseif ($tipo == 2) {
      $credito = 1;
    }
    $codigo = $this->input->post('codigo');

    $datos = array(
      'total' => $total,
      'idVenta' => $idVenta,
      'recibido' => $recibido,
      'cambio' => $cambio,
      'tipoPago' => $tipo
    );

    if ($impuesto) {
      $impuestoPorciento = $this->input->post('impuestoPorciento');
      $nombreImpuesto = $this->input->post('nombreImpuesto');
    }

    if ($cambio < 0 && $tipo == 1) {
      echo json_encode($datos);
      die();
    }
    $data = array(
      'Total' => $total,
      'Fecha' => date("Y-m-d H:i:s"),
      'impuestoPorciento' => $impuestoPorciento,
      'nombreImpuesto' => $nombreImpuesto,
      'tipoPago' => $tipo,
      'impuestoDescuento' => $descuento,
      'operacionBaucher' => $codigo,
      'descuento' => $this->verificarOfertaEz($idVenta),
      'credito' => $credito
    );

    $where = $idVenta;
    $this->insertar->setVenta($data, $where);
    //descontar productos del inventario
    $listaItemsVenta = $this->consultas->getItemsDeVentas($idVenta);
    foreach ($listaItemsVenta as $itemVenta) {
      $myItem = $this->consultas->getInventariobyId($itemVenta['idInventario']);
      $nuevaCantidad = $myItem['cantidad'] - $itemVenta['cantidad'];
      $dataSetItem = array(
        'cantidad' => $nuevaCantidad
      );
      $whereSetItem = array(
        'id' => $itemVenta['idInventario']
      );
      $this->insertar->setProducto($dataSetItem, $whereSetItem);
    }
    $this->insertar->dropMovimientoTemporal($idVenta);

    echo json_encode($datos);
  }

  public function verificarProducto()
  {
    $codigo = $this->input->post('codigo');
    $idUser = $this->session->userdata('idUser');
    $idSucursal = $this->consultas->getIdSucursalByUser($idUser);
    echo $this->consultas->comprobarCodigo($codigo, $idSucursal);
  }

  public function addItemToVenta()
  {
    $idVenta = $this->input->post('idVenta');
    $codigo = $this->input->post('codigo');
    $cantidad = $this->input->post('cantidad');
    // --
    $xrespuesta = array(
      'xstatus' => 0,
      'cantidad' => $cantidad
    );
    // verificarProducto()
    $idUser = $this->session->userdata('idUser');
    $idSucursal = $this->consultas->getIdSucursalByUser($idUser);
    $exitecodigo =  $this->consultas->comprobarCodigo($codigo, $idSucursal);
    if (!$exitecodigo) {
      echo json_encode($xrespuesta);
      die();
    }
    // addItemToVenta()
    $item = $this->consultas->getInventarioByCodigoAndSucursal($codigo, $idSucursal);
    $idItem = $item['id'];

    $precio = $item['precio'];
    if ($cantidad >= $item['cantidadMayoreo']) {
      $precio = $item['precioMayoreo'];
    }
    //comprobar si hay mas de este articulo para nadmas sumarlo
    $exysteItemEnVenta = $this->consultas->comprobarItemEnVenta($idVenta, $idItem);
    if ($exysteItemEnVenta) {

      $movimiento = $this->consultas->getMovimientoVenta($idVenta, $idItem);
      $item = $this->consultas->getInventariobyId($idItem);
      $sumCantidad = $cantidad + $movimiento['cantidad'];
      $dataMovimiento = array(
        'cantidad' => $sumCantidad,
        'cantidadOfertas' => $sumCantidad,
        'costoUnitario' => $precio
      );
      $whereMovimiento = array(
        'id' => $movimiento['id']
      );
      $this->insertar->updateMovimientoVenta($dataMovimiento, $whereMovimiento);

      $xrespuesta['cantidad'] = $sumCantidad;
    } else {
      $dataMovimiento = array(
        'idVenta' => $idVenta,
        'idInventario' => $idItem,
        'cantidad' => $cantidad,
        'cantidadOfertas' => $cantidad,
        'costoUnitario' => $precio
      );

      $temp = array(
        'id_venta' => $idVenta,
        'id_usuario' => $this->session->userdata('idUser')
      );
      $this->insertar->newMovimientoVenta($dataMovimiento);
      $this->insertar->newMovimientoTemporal($temp);

      // $this->verificarOferta();
      //$1this->consultas->isOferta($ids);
    }

    // ================================================================================
    $venta = $this->consultas->getTbVentasById($idVenta);
    $porcentajeDescuento = $venta['descuentoporcentaje'];
    $totalVenta = $this->consultas->getTotalByVentaByMovimientosVentas($idVenta);
    $descuento = number_format($totalVenta * $porcentajeDescuento / 100, 2);
    $nuevoTotal = number_format($totalVenta - $descuento, 2);
    $respuestaVenta = array(
      'subtotal' => $totalVenta,
      'porcentajeDescuento' => $porcentajeDescuento,
      'descuento' => $descuento,
      'nuevoTotal' => $nuevoTotal
    );
    // ================================================================================
    $xrespuesta['xstatus'] = 1;
    $xrespuesta['idVenta'] = $idVenta;
    $xrespuesta['id'] = $idItem;
    $xrespuesta['codigo'] = $item['codigo'];
    $xrespuesta['descripcion'] = $item['descripcion'];
    $xrespuesta['precio'] = $precio;
    $xrespuesta['precioOferta'] = $item['precio']; // Pendiente revisar!!!!!!!!!
    $xrespuesta['costoUnitario'] = $precio;
    $restorno =  array(
      'item'=> $xrespuesta,
      'venta' => $respuestaVenta
    );

    echo json_encode($restorno);
  }

  public function getItem()
  {
    $codigo = $this->input->post('codigo');
    $item = $this->consultas->getInventario($codigo);
    echo json_encode($item);
  }

  public function buscarIndiceOferta($ofertas, $value, $max = -1, $id_oferta = 0)
  {
    if (isset($ofertas[$value['id_oferta']][$value['id_inventario']])) {
      if (count($ofertas[$value['id_oferta']][$value['id_inventario']]) > $max) {
        $max = count($ofertas[$value['id_oferta']][$value['id_inventario']]);
        $id_oferta = $value['id_oferta'];
        $this->buscarIndiceOferta($ofertas, $value, $max, $id_oferta);
      }
    }
    return $id_oferta;
  }

  public function impVentaPDF()
  {
    $idVenta = $this->input->post('idVenta');
    $detalleItem = $this->consultas->getItemsDeVentas($idVenta);
    $detalleVenta = $this->consultas->getVentaById($idVenta);
    /// $nombreEmpresa = $this->consultas->getConfigs()->nombreEmpresa;

    // ---------------------------------------------------------
    $idUser = $this->session->userdata('idUser');
    $idSucursal = $this->consultas->getIdSucursalByUser($idUser);
    $sucursal = $this->consultas->getConfigsBySucursal($idSucursal);
    $nombreEmpresa = $sucursal->nombreEmpresa;
    $configuracionesSucursal = $this->consultas->getConfigsBySucursal($idSucursal);
    // ---------------------------------------------------------
    // ================================================================================
    $venta = $this->consultas->getTbVentasById($idVenta);
    $porcentajeDescuento = $venta['descuentoporcentaje'];
    $totalVenta = $this->consultas->getTotalByVentaByMovimientosVentas($idVenta);
    $descuento = number_format($totalVenta * $porcentajeDescuento / 100, 2);
    $nuevoTotal = number_format($totalVenta - $descuento, 2);
    $totales = array(
      'subtotal' => $totalVenta,
      'porcentajeDescuento' => $porcentajeDescuento,
      'descuento' => $descuento,
      'nuevoTotal' => $nuevoTotal
    );
    // ================================================================================
    $vendedor = $this->consultas->getUsers($detalleVenta['idUsuario']);
    $data = array(
      'detalle' => $detalleItem,
      'detalleVenta' => $detalleVenta,
      'vendedor' => $vendedor,
      'nombreEmpresa' => $nombreEmpresa,
      'configuracionesSucursal' => $configuracionesSucursal,
      'totales' => $totales
    );
    $data['monedaString'] = $this->consultas->getMonedaString();
    $data['abonos']=$this->consultas->getAbonosByidVenta($idVenta);
    $this->load->view('inventario/_ticket', $data);
  }

  // public function verificarOferta($validante = '',$sumCantidad = 0){
  //   $idVenta = $this->input->post('idVenta');
  //   $itemsv = $this->consultas->getItemsDeVentas($idVenta);
  //   $articulos = array();
  //
  //   $ofertas = array();
  //
  //   $oferta_inventario = $this->consultas->getAllOfertaInventario();
  //
  //
  //   foreach ($oferta_inventario as $key => $value) {
  //     $ofertas[$value['id_oferta']][$value['id_inventario']] = array();
  //   }
  //
  //   foreach ($itemsv as $its) {
  //       $oferInv = $this->consultas->getOfertaInventarioCampos($its['idInventario']);
  //       for($i = 0; $i < $its['cantidad']; $i++){
  //         $enOferta = false;
  //         foreach ($oferInv as $key => $value) {
  //           $id_oferta = $this->buscarIndiceOferta($ofertas,$value);
  //           if(isset($ofertas[$id_oferta][$value['id_inventario']])){
  //               if(empty($ofertas[$id_oferta][$value['id_inventario']])){
  //                 $value['count'] = 1;
  //                 $ofertas[$id_oferta][$value['id_inventario']] = $value;
  //               }else
  //                 $ofertas[$id_oferta][$value['id_inventario']]['count']++;
  //           }
  //           break;
  //         }
  //       }
  //   }
  //
  //   $totalOferta = 0;
  //
  //   foreach ($ofertas as $key => $value) {
  //      if(count($value) >= 2){
  //        $count = 0;
  //        $totalOfertaItem = 0;
  //        $totalProductos = 0;
  //        if($this->ofertaCompletaArray($value)){
  //           foreach ($value as $key => $itemsOferta) {
  //             $count+= $itemsOferta['count'];
  //             $totalOfertaItem = $itemsOferta['precio_oferta'];
  //           }
  //           $count = floor(($count / count($value)));
  //           $totalOfertaItem = $totalOfertaItem * $count;
  //           foreach ($value as $key => $itemsOferta)  {
  //              $totalProductos+= $itemsOferta['precio'] * $count;
  //           }
  //           $totalOferta = $totalProductos - $totalOfertaItem;
  //        }
  //       }
  //   }
  //
  //   $resultado = array(
  //     'validante'=> $validante,
  //     'ncantidad' => $sumCantidad,
  //     'ofertamonto' => $totalOferta
  //   );
  //   echo json_encode($resultado);
  // }
  //
  // function ofertaCompletaArray($array) {
  //     foreach($array as $key => $val) {
  //         if (empty($val))
  //             return false;
  //     }
  //     return true;
  // }




  public function impVenta()
  {
    $idUser = $this->session->userdata('idUser');
    $idSucursal = $this->consultas->getIdSucursalByUser($idUser);
    // ----------------------------
    $idVenta = $this->input->post('idVenta');
    $recibido = $this->input->post('recibido');
    $detalleItem = $this->consultas->getItemsDeVentas($idVenta);
    $detalleVenta = $this->consultas->getVentaById($idVenta);
    $nombreEmpresa = $this->consultas->getConfigsBySucursal($idSucursal);
    $nombreEmpresa = $nombreEmpresa->nombreEmpresa;
    $vendedor = $this->consultas->getUsers($detalleVenta['idUsuario']);
    $moneda = $this->consultas->getMonedaString();
    // $impresora = "C:\Users\jalonso\Desktop\miprint.txt";//$this->consultas->getPrinterCaja();
    // $impresora=$this->consultas->getTiketera();
    $textoSuperior = $this->consultas->getTextoTicket($idSucursal, '1');
    $textoInferior = $this->consultas->getTextoTicket($idSucursal, '2');
    // ----------------------------
    $impresora = $this->consultas->getTiketeraByUsuario($idUser);
    try {
      $this->load->library('Ticket');
      $this->ticket->goTicket($detalleItem, $detalleVenta, $nombreEmpresa, $vendedor, $impresora, $recibido, $moneda, $textoSuperior, $textoInferior);
    } catch (Exception $e) {
      log_message("error", "Error: Could not print. Message " . $e->getMessage());
      $this->ticket->close_after_exception();
    }
  }

  public function reImpVenta()
  {
    $idUser = $this->session->userdata('idUser');
    $idSucursal = $this->consultas->getIdSucursalByUser($idUser);
    $idVenta = $this->input->post('idVenta');
    $detalleItem = $this->consultas->getItemsDeVentas($idVenta);
    $detalleVenta = $this->consultas->getVentaById($idVenta);
    $nombreEmpresa = $this->consultas->getConfigsBySucursal($idSucursal);
    $nombreEmpresa = $nombreEmpresa->nombreEmpresa;
    $vendedor = $this->consultas->getUsers($detalleVenta['idUsuario']);
    $moneda = $this->consultas->getMonedaString();
    // $impresora = "C:\Users\jalonso\Desktop\miprint.txt";//$this->consultas->getPrinterCaja();
    // $impresora=$this->consultas->getTiketera();
    $textoSuperior = $this->consultas->getTextoTicket($idSucursal, '1');
    $textoInferior = $this->consultas->getTextoTicket($idSucursal, '2');
    // ----------------------------
    $impresora = $this->consultas->getTiketeraByUsuario($idUser);
    try {
      $this->load->library('Ticket');
      $this->ticket->goTicket($detalleItem, $detalleVenta, $nombreEmpresa, $vendedor, $impresora, $detalleVenta["Total"], $moneda, $textoSuperior, $textoInferior);
    } catch (Exception $e) {
      log_message("error", "Error: Could not print. Message " . $e->getMessage());
      $this->ticket->close_after_exception();
    }
  }

  public function buscarpr()
  {
    $idUser = $this->session->userdata('idUser');
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
    $inventario = $this->consultas->getInventariobySucursal($miSucursal);
    $data = array('inventario' => $inventario);
    $data['monedaString'] = $this->consultas->getMonedaString();
    $this->load->view('_busqueda', $data);
  }

  public function verificarOfertaEz($idVenta)
  {
    $totalDescuento = 0;
    // obtenemos los items de la venta
    $itemsDeVenta = $this->consultas->getMovimientoVentaAll($idVenta);
    // verificamos si hay mas de 1 articulos en la venta
    if (count($itemsDeVenta) > 1) {
      //recorrer cada elemento para ver si se encuentra en alguna promocion
      foreach ($itemsDeVenta as $itemDeVenta) {
        //buscar item en tabla de promociones mientras la promocion este activate
        $promociones = $this->consultas->ofertasConElemento($itemDeVenta["idInventario"]);
        // me aseguro que el elemento este en alguna promocion
        if ($promociones) {
          // recorro las promociones (ordenadas por el de menor precio final)
          foreach ($promociones as $promocion) {
            // tomo la promocion en curso y busco todos los elementos relacionados a esa promocion
            $elementosPromocion = $this->consultas->getElementosDeOferta($promocion["id_oferta"]);
            // recorro la lista de elementos y me aseguro de que todos se encuentran en la ventas
            $todosLosElementosEnVenta = true;
            $totalPrecioElementos = 0;
            foreach ($elementosPromocion as $elementoPromocion) {
              $comprobacionDeElemento  = $this->consultas->conprobarElementoEnVenta($idVenta, $elementoPromocion["id_inventario"]);
              // verifico que el elemento esta en la venta
              if ($comprobacionDeElemento  > 0) {
                $totalPrecioElementos += $comprobacionDeElemento;
              } else {
                $todosLosElementosEnVenta = false;
                break;
              }
            }
            if ($todosLosElementosEnVenta) {
              // al estar todos los elementos de la promocion en la venta entonces si cumple el descuento
              // asi que se procede a sumar el costo de cada articulo y restarlo con la promocion para saber de cuanto es el ahorro al cliente
              $descuento =  $totalPrecioElementos - $promocion["precio"];
              $totalDescuento += $descuento;
              // al aplicar el descuento se descartan estos elementos de los demas descuentos
              foreach ($elementosPromocion as $elementoPromocion) {
                // trer los datos de elemento en la ventas
                $miElementoEnVenta = $this->consultas->getMovimientoVenta($idVenta, $elementoPromocion["id_inventario"]);
                $data = array('cantidadOfertas' => $miElementoEnVenta["cantidadOfertas"] - 1);
                $where = array('id' => $miElementoEnVenta['id']);
                // restarle una unidad a la cantidadOfertas
                $this->insertar->updateMovimientoVenta($data, $where);
              }
            }
          }
        }
      }
    }
    $elementosVenta = $this->consultas->getMovimientoVentaAll($idVenta);
    foreach ($elementosVenta as $elementoVenta) {
      // trer los datos de elemento en la ventas
      $data = array('cantidadOfertas' => $elementoVenta["cantidad"]);
      $where = array('id' => $elementoVenta['id']);
      $this->insertar->updateMovimientoVenta($data, $where);
      // restarle una unidad a la cantidadOfertas
    }
    return $totalDescuento;
  }

  public function formMoviCaja()
  {
    $tipo = $this->input->post('tipo');
    $txtlabel = "Razón de Entrada";
    $txtbutton = "Registrar Entrada";
    if ($tipo == 2) {
      $txtlabel = "Razón de Salida";
      $txtbutton = "Registrar Salida";
    }
    $data = array(
      'tipo' => $tipo,
      'txtlabel' => $txtlabel,
      'txtbutton' => $txtbutton
    );
    $this->load->view('_formMoviCaja', $data);
  }

  public function newMoviCaja()
  {
    $claveAdmin = $this->input->post('key');
    $claveOk = $this->consultas->comprobarClaveAdmin($this->encriptar($claveAdmin));
    if (!$claveOk) {
      echo "x";
      die();
    }
    $idUser = $this->session->userdata('idUser');
    $tipo = $this->input->post('tipo');
    $monto = $this->input->post('monto');
    $razon = $this->input->post('razon');
    $datos = array(
      'tipo' => $tipo,
      'monto' => $monto,
      'fecha' => date("Y-m-d H:i:s"),
      'idUsuario' => $idUser,
      'razon' => $razon
    );
    $this->insertar->insertarGral("tb_movimientos_caja", $datos);
    echo 1;
  }

  // encriptar
  function encriptar($string)
  {
    $key = $this->config->item('mi_key');
    $result = '';
    for ($i = 0; $i < strlen($string); $i++) {
      $char = substr($string, $i, 1);
      $keychar = substr($key, ($i % strlen($key)) - 1, 1);
      $char = chr(ord($char) + ord($keychar));
      $result .= $char;
    }
    return base64_encode($result);
  }

  public function addClienteHtml()
  {
    $idv = $this->input->post('idv');
    $nombre = "";
    $textoBoton = "Agregar";
    $idForm = "formAddCliente";
    $myCliente = array(
      'id' => '',
      'nombre' => '',
      'identidad' => '',
      'direccion' => '',
      'telefono' => '',
      'correo' => ''
    );

    $data = array(
      'idForm' => $idForm,
      'idCliente' => 0,
      'nombre' => $nombre,
      'textoBoton' => $textoBoton,
      'roles' => $this->consultas->getRoles(),
      'cliente' => $myCliente,
      'idv' => $idv
    );
    $this->load->view('_addCliente', $data);
  }

  public function addCliente()
  {
    $nombre = $this->input->post('nombre');
    $idv = $this->input->post('idv');
    $datos = array(
      'nombre' => $nombre,
      'direccion' => $this->input->post('direccion'),
      'telefono' => $this->input->post('telefono'),
      'correo' => $this->input->post('correo')
    );
    $idCliente = $this->insertar->newCliente($datos);

    // agregar el cliente a la venta
    $this->insertar->actualizarClienteVenta($idv, $idCliente);

    $respuesta = array(
      'nombre' => $nombre,
      'id' => $idCliente
    );
    echo json_encode($respuesta);
  }

  public function actualizarClienteVenta()
  {
    $idVenta = $this->input->post('idVenta');
    $idCliente = $this->input->post('idCliente');
    $this->insertar->actualizarClienteVenta($idVenta, $idCliente);
  }

  /***********************************************************
   * Devoluciones
   ************************************************************/

  public function formDevolcion1()
  {
    $idUsuario = $this->session->userdata('idUser');
    $this->delete->eliminarGral("tb_devoluciones_temporal", array('idUsuario' => $idUsuario));
    $this->load->view('_devolucion1');
  }

  public function formDevolcion2()
  {
    $idVenta = $this->input->post('comprobante');
    $datosVenta = $this->consultas->getVentaById($idVenta);
    $datositemsVenta = $this->consultas->getItemsDeVentas($idVenta);
    $data = array(
      'monedaString' => $this->consultas->getMonedaString(),
      'datosVenta' => $datosVenta,
      'itemsVenta' => $datositemsVenta
    );
    if ($datositemsVenta != false) {
      $this->load->view('_devolucion2', $data);
    } else {
      echo "x";
    }
  }

  public function addDevolucion()
  {
    $idmv = $this->input->post('idmv');
    $idv = $this->input->post('idv');
    $idc = $this->input->post('idc');
    // contar el numero de inventario de esta venta en la tabla de devolucion temporal
    $numTemporal = $this->consultas->getElmentoEnDevolucion($idmv);
    // verificar si extste registro en bd
    if ($numTemporal == 0) {
      // verificar si extiste el idmv en la tabla temporal
      // agregamos el datoa  la tabla
      $data = array(
        'idVenta' => $idv,
        'idMovimientoVenta' => $idmv,
        'idUsuario' => $this->session->userdata('idUser'),
        'fecha' => date("Y-m-d H:i:s"),
        'cantidad' => 1
      );
      $this->insertar->insertarGral("tb_devoluciones_temporal", $data);
      $idc = 1;
    } else {
      // le sumamos la unidad al la cantidad que ya habia en la tabla y se crea otro registro
      if ($numTemporal < $idc) {
        $idc = ($numTemporal) + 1;
        $data = array('cantidad' => $idc);
        $where = array('idMovimientoVenta' => $idmv);
        $this->insertar->updateGral("tb_devoluciones_temporal", $data, $where);
      }
    }
    echo number_format($idc, 0);
  }

  public function efectuarDevolucion()
  {
    $idUsuario = $this->session->userdata('idUser');
    $idSucursal = $this->consultas->getIdSucursalByUser($idUsuario);
    $detalleSucursal = $this->consultas->getSucursal($idSucursal);
    $passAdmin = $this->input->post('passAdmin');
    $detallesAdmin = $this->consultas->getUsers($idUsuario);
    if ($this->encriptar($passAdmin) == $detallesAdmin["pass"]) {
      // se llevara a cabo el preceso de cancelacion de productos de la venta identificada por el usuario
      // obtener las devoluciones pendientes del usuario
      $devoluciones = $this->consultas->getDevolucionByUser($idUsuario);
      $totalDevolucion = 0;
      $idVenta = 0;
      // recorrer tales tb_devoluciones
      foreach ($devoluciones as $devolucion) {
        $movimientoVenta = $this->consultas->getMovimientoVentaById($devolucion["idMovimientoVenta"]);
        // echo "<pre>"+print_r($devolucion)+"</pre>";
        // die();
        // si el numero a restar es igual a la cantidad entonces se elimina el registros
        if ($devolucion["cantidad"] == $movimientoVenta["cantidad"]) {
          // eliminar registro
          $this->delete->eliminarGral("tb_movimientosventas",   array('id' => $movimientoVenta["id"]));
          $totalDevolucion += ($movimientoVenta["costoUnitario"] * $movimientoVenta["cantidad"]);
          $idVenta = $movimientoVenta["idVenta"];
        } else {
          // ir descontando
          // si el numero a restar si es menor al numero de elemnetos comprados entonces solo se actualiza la compra
          $cantidad = $movimientoVenta["cantidad"] - $devolucion["cantidad"];
          $totalDevolucion += ($movimientoVenta["costoUnitario"] * $devolucion["cantidad"]);
          $data = array('cantidad' => $cantidad);
          $where = array('id' => $devolucion["idMovimientoVenta"]);
          $this->insertar->updateGral("tb_movimientosventas", $data, $where);
          $idVenta = $movimientoVenta["idVenta"];
        }
      }
      $venta = $this->consultas->getTbVentasById($idVenta);
      $totalDevolucion -= ($venta["descuento"]);
      // descontar el descuento a la venta
      $this->insertar->updateGral(
        "tb_ventas",
        array('Total' => $this->consultas->getTotalByVentaByMovimientosVentas($idVenta)),
        array('id' => $idVenta)
      );
      // imprimir total a devolver
      echo $totalDevolucion;
    } else {
      echo "x";
    }
  }

  public function htmlDescuento()
  {
    $idVenta = $this->input->post('idv');
    $totalVenta = $this->consultas->getTotalByVentaByMovimientosVentas($idVenta);

    $data = array(
      'idVenta' => $idVenta,
      'totalVenta' => $totalVenta,
      'monedaString' => $this->consultas->getMonedaString()
    );
    $this->load->view('_descuentoVenta', $data);
  }

  public function calcularDescuento()
  {
    $montoDescuento = $this->input->post('montoDescuento');
    $idVenta = $this->input->post('idv');
    $totalVenta = $this->consultas->getTotalByVentaByMovimientosVentas($idVenta);
    if (!is_numeric($montoDescuento)) {
      $respuesta = array(
        'montoDescuento' => 0,
        'descuento' => 0,
        'totalSinDescuento' => number_format($totalVenta, 2)
      );
      echo json_encode($respuesta);
    } else {
      if ($montoDescuento >= 100) {
        $montoDescuento = 100;
      }
      $descuento = number_format($totalVenta * $montoDescuento / 100, 2);
      $totalSinDescuento = number_format($totalVenta - $descuento, 2);
      $respuesta = array(
        'montoDescuento' => $montoDescuento,
        'descuento' => $descuento,
        'totalSinDescuento' => $totalSinDescuento
      );
      echo json_encode($respuesta);
    }
  }

  public function accionDescuento()
  {
    $porcentajeDescuento = $this->input->post('descuento');
    $idVenta = $this->input->post('idVenta');
    //insertar el descuento en tb_venta
    $dataVenta = array(
      'descuentoporcentaje' => $porcentajeDescuento
    );
    $whereVenta = array(
      'id' => $idVenta
    );
    $this->insertar->updateGral("tb_ventas", $dataVenta, $whereVenta);
    // devolver valores de descuento
    $totalVenta = $this->consultas->getTotalByVentaByMovimientosVentas($idVenta);
    $descuento = number_format($totalVenta * $porcentajeDescuento / 100, 2);
    $nuevoTotal = number_format($totalVenta - $descuento, 2);
    $respuesta = array(
      'porcentajeDescuento' => $porcentajeDescuento,
      'descuento' => $descuento,
      'nuevoTotal' => $nuevoTotal
    );
    echo json_encode($respuesta);
  }

  public function entregaPendienteHTML()
  {
    $idv = $this->input->post('idv');
    $data = array(
      'idv'=> $idv
    );
    $this->load->view('_entregaPendiente', $data);
  }

  public function accionEntregaPendiente()
  {
    $idv = $this->input->post('idv');
    $chk = $this->input->post('chk');
    $dataUpdate = array(
      'swc_pendienteEntregar' => $chk,
      'fechaPrometida'=> null
    );
    $this->insertar->updateGralById("tb_ventas",$dataUpdate,$idv);
    die($chk);
  }

  public function establecerEntregaPendiente()
  {
    $idv = $this->input->post('idv');
    $fecha = $this->input->post('from');
    $dataUpdate = array(
      'swc_pendienteEntregar' => 1,
      'fechaPrometida'=> $fecha
    );
    $this->insertar->updateGralById("tb_ventas",$dataUpdate,$idv);
  }
} // fin class
