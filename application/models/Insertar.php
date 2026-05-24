<?php

class Insertar extends CI_Model
{

	function __construct()
	{
		parent::__construct();
	}

	function insertarGral($tabla,$data)
	{
		$this->db->insert($tabla, $data);
		return $this->db->insert_id();
	}
	function updateGral($tabla,$data,$where)
	{
		$this->db->update($tabla, $data,$where);
		return $this->db->insert_id();
	}

	function updateGralById($tabla,$data,$id)
	{
		$where = array(
			'id'=> $id
		);

		$this->db->update($tabla, $data,$where);
		return $this->db->insert_id();
	}

	public function actualizaVarios($tabla,$data,$where_key)
	{
		$this->db->update_batch($tabla, $data, $where_key);
	}

	function newProveedor($data)
	{
		return $this->db->insert('tb_proveedores', $data);
	}
	function setProveedor($data,$where)
	{
		return $this->db->update('tb_proveedores', $data,$where);
	}

	function newCliente($data)
	{
		$this->db->insert('tb_clientes', $data);
		return $this->db->insert_id();
	}
	function setCliente($data,$where)
	{
		return $this->db->update('tb_clientes', $data,$where);
	}

	function newProducto($data)
	{
		return $this->db->insert('tb_inventario', $data);
	}
	function setProducto($data,$where)
	{
		return $this->db->update('tb_inventario', $data,$where);
	}

	function newUser($data)
	{
		return $this->db->insert('tb_usuarios', $data);
	}

	function newDepartamento($data)
	{
		$this->db->insert('tb_departamentos', $data);
		return $this->db->insert_id();
	}
	function setDepartamento($data,$where)
	{
		return $this->db->update('tb_departamentos', $data,$where);
	}

	function setUser($data,$where)
	{
		return $this->db->update('tb_usuarios', $data,$where);
	}
	function newVenta($data)
	{
		$this->db->insert('tb_ventas', $data);
		return $this->db->insert_id();
	}

	function setVenta($data,$where)
	{
		return $this->db->update('tb_ventas',$data,array('id'=>$where));
	}

	function newMovimientoVenta($data)
	{
		return $this->db->insert('tb_movimientosventas', $data);
	}

	function updateMovimientoVenta($data,$where)
	{
		return $this->db->update('tb_movimientosventas', $data,$where);
	}

	public function setConfig($data)
	{
		return $this->db->update('tb_config', $data);
	}

	public function setConfigBySucursal($data,$idSucursal)
	{
		$where = array(
			'idSucursal'=>$idSucursal
		);
		return $this->db->update('tb_config', $data,$where);
	}

	public function newOferta($data)
	{
		$this->db->insert('tb_ofertas', $data);
		return $this->db->insert_id();
		/*$row = $this->db->query('SELECT LAST_INSERT_ID() AS id')->row();
		return $row->id;*/
	}

	public function setOferta($data,$id)
	{
		$this->db->where('id',$id);
		$this->db->update('tb_ofertas',$data);
	}

	public function dropOfertaInventario($id)
	{
		$this->db->delete('tb_ofertas_inventario', array('id_oferta' => $id));
	}

	public function newOfertaInventario($data)
	{
		return $this->db->insert('tb_ofertas_inventario', $data);
	}

	public function newMovimientoTemporal($data)
	{
		return $this->db->insert('tb_temporal_venta', $data);
	}

	public function dropMovimientoTemporal($id_venta)
	{
		$this->db->where('id_venta',$id_venta);
		$this->db->delete('tb_temporal_venta');
	}

	public function newCompra($data)
	{
		$this->db->insert('tb_compras',$data);
		return $this->db->insert_id();
	}

	public function newCompraInventario($data)
	{
		$this->db->insert('tb_compra_inventario',$data);
	}

	public function newCaja($data)
	{
		$this->db->insert('tb_cajas',$data);
	}

	public function newMovimientoCaja($data)
	{
		$this->db->insert('tb_caja_movimiento',$data);
	}

	public function actualizarClienteVenta($idVenta,$idCliente){
		$datos = array(
			'idCliente' => $idCliente
		);
		$where = array(
			'id' => $idVenta
		);
		return $this->db->update('tb_ventas', $datos , $where);
	}

	function newTraspaso($data)
	{
		$this->db->insert('tb_traspaso', $data);
		return $this->db->insert_id();
	}

	function updateTraspasoItem($data,$where)
	{
		return $this->db->update('tb_detalle_traspaso', $data,$where);
	}

	function newDetalleTraspasoItem($data)
	{
		$this->db->insert('tb_detalle_traspaso', $data);
		return $this->db->insert_id();
	}

	public function actualizarStatusTranspaso($IdTraspaso)
	{
			$sql = "SELECT SUM(cantidad_enviada) conteoEnviado FROM tb_detalle_traspaso WHERE id_traspaso = ? ";
			$query = $this->db->query($sql, array($IdTraspaso) );
			$conteoEnviado = $query->row();
			$conteoEnviado = $conteoEnviado->conteoEnviado;

			$sql = "SELECT SUM(cantidad_recibida) conteoRecibido FROM tb_detalle_traspaso WHERE id_traspaso = ? ";
			$query = $this->db->query($sql, array($IdTraspaso) );
			$conteoRecibido = $query->row();
			$conteoRecibido = $conteoRecibido->conteoRecibido;

			$arrayName = array(
				'conteoEnviado' => $conteoEnviado,
				'conteoRecibido' => $conteoRecibido
			);

			if($conteoEnviado > $conteoRecibido ){
				$dataUpdate = array(
					'id_status_traspaso' => 3
				);
				$datawhere = array(
					'id' => $IdTraspaso
				);
			}
			else{
				$dataUpdate = array(
					'id_status_traspaso' => 2,
					'fecha_llegada' => date("Y-m-d H:i:s")
				);
				$datawhere = array(
					'id' => $IdTraspaso
				);
			}
			$this->db->update("tb_traspaso", $dataUpdate,$datawhere);
	}

	public function actualizarStatusTranspasoRecibido($idTraspaso)
	{
		$dataUpdateTraspaso = array(
			'id_status_traspaso' => 2,
			'fecha_llegada' => date("Y-m-d H:i:s")
		);
		$dataWhereTraspaso = array(
			'id' => $idTraspaso
		);
		$this->db->update("tb_traspaso", $dataUpdateTraspaso,$dataWhereTraspaso);
	}

}
?>
