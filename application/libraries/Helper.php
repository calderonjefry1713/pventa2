<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Helper
{
	var $CI;
	public function __construct()
	{
		date_default_timezone_set("America/Mexico_City");
		$this->CI =& get_instance();

	}
	public function datosSidebar()
	{
		$idUser = $this->CI->session->userdata('idUser');
    $miSucursal = $this->CI->consultas->getIdSucursalByUser($idUser);
		$hayTraspasos = $this->CI->consultas->verificarSiHayTraspasosBySucursal($miSucursal);



		$dataSidebar = array();

		$dataSidebar['idUser']=$idUser;
		$dataSidebar['miSucursal']=$miSucursal;
		$dataSidebar['hayTraspasos']=$hayTraspasos;


		$dataSidebar['classVender']="";
		$dataSidebar['classEntregasPendientes']="";

		$dataSidebar['classInventario']="";
		$dataSidebar['classInventarioGeneral']="";
		$dataSidebar['classInventarioNuevo']="";

		$dataSidebar['classTraspasos']="";
		$dataSidebar['traspasoPendiente']=$hayTraspasos;
		$dataSidebar['classCrearTraspaso']="";
		$dataSidebar['classEstadoTraspaso']="";

		$dataSidebar['classVentas']="";

		$dataSidebar['classNuevaVenta']="";
		$dataSidebar['classVentasPendientes']="";

		$dataSidebar['classCompras']="";
		$dataSidebar['classNuevaCompra']="";
		$dataSidebar['classVerCompras']="";

		$dataSidebar['classMovimientos']="";
		$dataSidebar['classUsuarios']="";
		$dataSidebar['classCreditos']="";

		$dataSidebar['classInventarioModificar']="";
		$dataSidebar['classInventarioAgregar']="";
		$dataSidebar['classInventarioCBarras']="";
		$dataSidebar['classConfiguraciones']="";
		$dataSidebar['classProveedores']="";
		$dataSidebar['classClientes']="";
		$dataSidebar['classSucursales']="";

		$dataSidebar['tema']="";
		$dataSidebar['usuario']="";
		$dataSidebar['impresoras']="";
		$dataSidebar['impresoraUsuario']="";

		return $dataSidebar;

	} // fin datosSidebar

}
