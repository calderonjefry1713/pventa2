<?php

class Consultas extends CI_Model
{
	function __construct()
	{
		parent::__construct();
	}

	public function consultasIniciales($idSucursal = 0)
	{
		$sqlUsuarios = "SELECT id
		FROM tb_usuarios
		where idSucursal = ?";
		$queryUsuarios = $this->db->query($sqlUsuarios,array($idSucursal));
		$usuarios=$queryUsuarios->num_rows();

		$sqlArticulos = "SELECT id
		FROM tb_inventario
		where idSucursal = ?";
		$queryArticulos = $this->db->query($sqlArticulos,array($idSucursal));
		$articulos=$queryArticulos->num_rows();

		$hoy=date('Y-m-d');
		$sqlRecaudado = "SELECT sum(Total) as suma
		FROM tb_ventas
		WHERE Fecha >= '$hoy'
		AND tipoMovimiento = 0
		and idSucursal = ?";
		$queryRecaudado = $this->db->query($sqlRecaudado,array($idSucursal));
		$recaudado=$queryRecaudado->row();
		$recaudado=$recaudado->suma;
		$valores=array(
			'articulos'=>$articulos,
			'recaudado'=>$recaudado,
			'usuarios'=>$usuarios,
			'creditos'=>0
		);
		return $valores;
	}

	function isUser($user, $pass)
	{
		$sql = "SELECT * FROM tb_usuarios WHERE username = ? ";
		$query = $this->db->query( $sql, array($user) );
		if ($query->num_rows() > 0) {
			$sql = "SELECT * FROM tb_usuarios WHERE username = ? and pass = ? ";
			$query = $this->db->query($sql, array($user,$pass) );
			if ($query->num_rows() > 0) {
				return '1';
			} else {
				return 'Contraseña incorrecta';
			}
		} else {
			return 'Usuario no encontrado';
		}
	}

	public function getTabla($tabla)
	{
		$this->db->select("*");
		$this->db->from($tabla);
		$consulta = $this->db->get();
		return $consulta->result_array();
	}

	public function getTablaWhere($tabla,$where)
	{
		$this->db->select("*");
		$this->db->from($tabla);
		$this->db->where($where);
		$consulta = $this->db->get();
		return $consulta->result_array();
	}

	public function getFilaWhere($tabla,$where)
	{
		$this->db->select("*");
		$this->db->from($tabla);
		$this->db->where($where);
		$consulta = $this->db->get();
		return $consulta->row_array();
	}


	function findIdUser($user, $pass)
	{
		$sql = "SELECT * FROM tb_usuarios WHERE username = ? AND pass= ? ";
		$query = $this->db->query($sql,array($user,$pass));
		return $query->row();
	}

	function existeUsername($user)
	{
		$sql = "SELECT id FROM tb_usuarios WHERE username = ? ";
		$query = $this->db->query($sql,array($user));
		if ($query->num_rows() == 0) {
			return false;
		}
		return true;
	}



	function getConfigs()
	{
		$sql = "SELECT * FROM tb_config limit 1";
		$query = $this->db->query($sql);
		return $query->row();
	}

	function getConfigsBySucursal($idSucursal)
	{
		$sql = "SELECT *
		FROM tb_config
		where idSucursal = ?
		limit 1";
		$query = $this->db->query($sql,array($idSucursal));
		return $query->row();
	}

	function configTema()
	{
		$sql = "SELECT tema FROM tb_config limit 1";
		$query = $this->db->query($sql);
		$r=$query->row();
		return $r->tema;
	}

	function configImpuesto()
	{
		$sql = "SELECT impuesto FROM tb_config limit 1";
		$query = $this->db->query($sql);
		$r=$query->row();
		return $r->impuesto;
	}

	function configNombreEmpresa()
	{
		$sql = "SELECT nombreEmpresa FROM tb_config limit 1";
		$query = $this->db->query($sql);
		$r=$query->row();
		return $r->nombreEmpresa;
	}

	function configNombreEmpresaById($idSucursal)
	{
		$sql = "SELECT nombreEmpresa
		FROM tb_config
		where idSucursal = ?
		limit 1";
		$query = $this->db->query($sql,array($idSucursal));
		$r=$query->row();
		return $r->nombreEmpresa;
	}

	function configLogo()
	{
		$sql = "SELECT logo FROM tb_config limit 1";
		$query = $this->db->query($sql);
		$r=$query->row();
		return $r->logo;
	}
	function configLogoBySucursal($idSucursal)
	{
		$sql = "SELECT logo
		FROM tb_config
		where idSucursal = ?
		limit 1";
		$query = $this->db->query($sql,array($idSucursal));
		$r=$query->row();
		return $r->logo;
	}

	function getInventario($codigo="")
	{
		if($codigo!="")
		{
			$sql = "SELECT  inv.id,inv.codigo,inv.descripcion,inv.costo,inv.precio,inv.precioMayoreo,inv.cantidadMayoreo,inv.idDepartamento,inv.cantidad,inv.idProveedor,dep.departamento,inv.idTipo,
			tv.nombreTipo, tp.nombre as proveedor,inv.stockCritico,s.nombre as sucursal, inv.swc_activo
			FROM tb_inventario inv
			inner join tb_departamentos dep on inv.idDepartamento = dep.id
			inner join tb_tipos tv on inv.idTipo = tv.id
			inner join tb_proveedores tp on inv.idProveedor = tp.id
			inner join tb_sucursales s on s.idSucursal = inv.idSucursal
			WHERE codigo = ?
			ORDER BY inv.descripcion ASC";
			$query = $this->db->query( $sql,array($codigo) );
			return $query->row_array();
		}
		else{
			$sql = "SELECT  inv.id,inv.codigo,inv.descripcion,inv.costo,inv.precio,inv.precioMayoreo,inv.cantidadMayoreo,inv.idDepartamento,inv.cantidad,inv.idProveedor,dep.departamento,inv.idTipo,tv.nombreTipo, 
			tp.nombre as proveedor,inv.stockCritico,s.nombre as sucursal, inv.swc_activo
			FROM tb_inventario inv
			inner join tb_departamentos dep on inv.idDepartamento = dep.id
			inner join tb_tipos tv on inv.idTipo = tv.id
			inner join tb_proveedores tp on inv.idProveedor = tp.id
			inner join tb_sucursales s on s.idSucursal = inv.idSucursal
			ORDER BY inv.descripcion ASC";
			$query = $this->db->query($sql);
			return $query->result_array();
		}
	}

	function getInventariobySucursal($idSucursal)
	{
			$sql = "SELECT  inv.id,inv.codigo,inv.descripcion,inv.costo,inv.precio,inv.precioMayoreo,inv.cantidadMayoreo,inv.idDepartamento,inv.cantidad,inv.idProveedor,dep.departamento,inv.idTipo,tv.nombreTipo, tp.nombre as proveedor,inv.stockCritico,s.nombre as sucursal, inv.swc_activo
			FROM tb_inventario inv
			inner join tb_departamentos dep on inv.idDepartamento = dep.id
			inner join tb_tipos tv on inv.idTipo = tv.id
			inner join tb_proveedores tp on inv.idProveedor = tp.id
			inner join tb_sucursales s on s.idSucursal = inv.idSucursal
			where inv.idSucursal = $idSucursal
			AND inv.swc_activo = 1
			ORDER BY inv.descripcion ASC";
			$query = $this->db->query($sql);
			return $query->result_array();
	}

	function getInventariobyId($id)
	{
		$sql = "SELECT  *
		FROM tb_inventario
		WHERE id = ?";
		$query = $this->db->query( $sql, array($id) );
		return $query->row_array();
	}

	function getVentas()
	{
		$sql = "SELECT  vts.id,vts.idUsuario,vts.Total,vts.Fecha,u.nombre as nombreUsuario,vts.tipoPago,c.nombre as cliente
		FROM tb_ventas vts
		inner join tb_usuarios u on vts.idUsuario = u.id
		inner join tb_clientes c on vts.idCliente = c.id
		WHERE vts.Total>0
		AND vts.tipoMovimiento=0";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	function getVentasBySucursal($idSucursal = 0)
	{
		$sql = "SELECT  vts.id,vts.idUsuario,vts.Total,vts.Fecha,u.nombre as nombreUsuario,vts.tipoPago,c.nombre as cliente
		FROM tb_ventas vts
		inner join tb_usuarios u on vts.idUsuario = u.id
		inner join tb_clientes c on vts.idCliente = c.id
		WHERE vts.Total>0
		AND vts.tipoMovimiento=0
		and vts.idSucursal = ?";
		$query = $this->db->query($sql,array($idSucursal));
		return $query->result_array();
	}



	function getVentasByTipo($tipo)
	{
		$sql = "SELECT  vts.id,vts.idUsuario,vts.Total,vts.Fecha,u.nombre as nombreUsuario,vts.tipoPago
		FROM tb_ventas vts
		inner join tb_usuarios u on vts.idUsuario = u.id
		WHERE vts.Total>0
		AND vts.tipoMovimiento=?";
		$query = $this->db->query($sql,array($tipo));
		return $query->result_array();
	}

	function getComprasReporte()
	{
		$sql = "SELECT  vts.id,vts.idUsuario,vts.Total,vts.Fecha,vts.tipoPago
		,c.folio_factura,
		(select nombre from tb_proveedores where id = c.id_provedor) as proveedor
		FROM tb_ventas vts
		inner join tb_compras c on vts.id = c.idVenta
		WHERE vts.Total>0";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	function getComprasReporteBySucursal($idSucursal)
	{
		$sql = "SELECT  vts.id,vts.idUsuario,vts.Total,vts.Fecha,vts.tipoPago
		,c.folio_factura,
		(select nombre from tb_proveedores where id = c.id_provedor) as proveedor
		FROM tb_ventas vts
		inner join tb_compras c on vts.id = c.idVenta
		WHERE vts.Total>0
		and vts.idSucursal = $idSucursal";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function getItemsDeVentas($idVenta)
	{
		$sql = "SELECT mv.*, inv.descripcion, inv.precio,inv.codigo
		FROM  tb_movimientosventas	mv
		inner join tb_inventario inv on inv.id = mv.idInventario
		WHERE mv.idVenta = ? ";
		$query = $this->db->query( $sql,array($idVenta) );
		return $query->result_array();
	}

	public function getMovimientoVentaById($idVenta)
	{
		$sql = "SELECT * FROM tb_movimientosventas WHERE id = ? ";
		$query = $this->db->query( $sql,array($idVenta) );
		return $query->row_array();
	}

	function getTbVentasById($idVenta)
	{
		$sql = "SELECT * FROM tb_ventas WHERE id=?";
		$query = $this->db->query($sql,array($idVenta));
		return $query->row_array();
	}


	function getDepartamentos($idDepartamento=0)
	{
		if($idDepartamento>0){
			$sql = "SELECT * FROM tb_departamentos WHERE id= ? ";
			$query = $this->db->query($sql , array($idDepartamento) );
			return $query->row_array();
		}
		else {
			$sql = "SELECT * FROM tb_departamentos ORDER BY id ASC";
			$query = $this->db->query($sql);
			return $query->result_array();
		}
	}


	function getTipoVenta()
	{
		$sql = "SELECT * FROM tb_tipos ORDER BY id ASC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	function comprobarCodigo($codigo="",$idSucursal)
	{
		$sql = "SELECT id
		FROM tb_inventario
		WHERE codigo = ?
		and idSucursal = ?
		AND swc_activo = 1";
		$query = $this->db->query($sql , array($codigo,$idSucursal));
		if ($query->num_rows() == 0) {
			return false;
		}
		return true;
	}

	function getInventarioByCodigoAndSucursal($codigo,$idSucursal)
	{
		$sql = "SELECT * FROM tb_inventario WHERE codigo = ? and idSucursal = ?";
		$query = $this->db->query($sql , array($codigo,$idSucursal));
		return $query->row_array();
	}

	function getInventarioByCodigoAndSucursal2($codigo,$idSucursal)
	{
		$sql = "SELECT  inv.id,inv.codigo,inv.descripcion,inv.costo,inv.precio,inv.precioMayoreo,inv.cantidadMayoreo,inv.idDepartamento,inv.cantidad,inv.idProveedor,dep.departamento,inv.idTipo,
			tv.nombreTipo, tp.nombre as proveedor,inv.stockCritico,s.nombre as sucursal, inv.swc_activo
			FROM tb_inventario inv
			inner join tb_departamentos dep on inv.idDepartamento = dep.id
			inner join tb_tipos tv on inv.idTipo = tv.id
			inner join tb_proveedores tp on inv.idProveedor = tp.id
			inner join tb_sucursales s on s.idSucursal = inv.idSucursal
			WHERE inv.codigo = ?
			AND inv.idSucursal = ?
			ORDER BY inv.descripcion ASC";
			$query = $this->db->query( $sql,array($codigo,$idSucursal) );
			return $query->row_array();
	}

	public function getUsers($id=0)
	{
		if($id!=0)
		{
			$sql = "SELECT u.*,r.rol
			FROM tb_usuarios u
			inner join tb_roles r on u.idRol = r.id
			Where u.id= ?
			ORDER BY u.nombre ASC";
			$query = $this->db->query( $sql, array($id) );
			return $query->row_array();
		}
		$sql = "SELECT u.*,r.rol
		FROM tb_usuarios u
		inner join tb_roles r on u.idRol = r.id
		ORDER BY u.nombre ASC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function getUsersBySucursal($miSucursal=0)
	{
		$sql = "SELECT u.*,r.rol
		FROM tb_usuarios u
		inner join tb_roles r on u.idRol = r.id
		where idSucursal = ?
		ORDER BY u.nombre ASC";
		$query = $this->db->query($sql,array($miSucursal));
		return $query->result_array();
	}

	public function getClientes($id=0)
	{
		if($id!=0)
		{
			$sql = "SELECT * FROM tb_clientes Where id= ?	ORDER BY nombre ASC";
			$query = $this->db->query($sql, array($id) );
			return $query->row_array();
		}
		$sql = "SELECT * FROM tb_clientes ORDER BY nombre ASC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function getProveedores($idProv=0){
		if($idProv>0){
			$sql = "SELECT * FROM tb_proveedores WHERE id= ?	ORDER BY nombre ASC";
			$query = $this->db->query( $sql, array($idProv) );
			return $query->row_array();
		}
		else {
			$sql = "SELECT * FROM tb_proveedores	ORDER BY nombre ASC";
			$query = $this->db->query($sql);
			return $query->result_array();
		}
	}



	public function getRoles()
	{
		$sql = "SELECT * FROM tb_roles";
		$query = $this->db->query($sql);
		return $query->result_array();
	}



	public function comprobarItemEnVenta($idVenta,$idItem)
	{
		$sql = "SELECT * FROM tb_movimientosventas WHERE idVenta = ? AND idInventario = ? ";
		$query = $this->db->query($sql, array($idVenta,$idItem) );
		if ($query->num_rows() == 0) {
			return false;
		}
		return true;
	}

	public function comprobarItemEnCompra($idCompra,$idItem)
	{
		$sql = "SELECT * FROM tb_movimientosventas WHERE idCompra = ? AND idInventario = ? ";
		$query = $this->db->query($sql, array($idCompra,$idItem) );
		if ($query->num_rows() == 0) {
			return false;
		}
		return true;
	}

	public function getMovimientoVenta($idVenta,$idItem)
	{
		$sql = "SELECT * FROM tb_movimientosventas WHERE idVenta = ? AND idInventario= ? ";
		$query = $this->db->query($sql, array($idVenta,$idItem) );
		return $query->row_array();
	}

	public function getMovimientoCompra($idCompra,$idItem)
	{
		$sql = "SELECT * FROM tb_movimientosventas WHERE idCompra = ? AND idInventario= ? ";
		$query = $this->db->query($sql, array($idCompra,$idItem) );
		return $query->row_array();
	}

	public function getMovimientoVentaAll($idVenta)
	{
		$sql = "SELECT mvs.id, mvs.idVenta, mvs.idInventario,mvs.cantidad,mvs.costoUnitario, inv.codigo,inv.descripcion,inv.precio,mvs.cantidadOfertas
		FROM tb_movimientosventas mvs
		left outer join tb_ventas vts on mvs.idVenta=vts.id
		left outer join tb_inventario inv on mvs.idInventario=inv.id
		WHERE mvs.idVenta = ?";
		$query = $this->db->query($sql, array($idVenta) );
		return $query->result_array();
	}

	public function getMovimientosData($codigo="")
	{
		if($codigo==""){
			$sql = "SELECT mvs.id,mvs.idVenta,mvs.cantidad, vts.Fecha,inv.codigo,inv.descripcion,us.nombre as usuario, vts.tipoPago, mvs.tipo,mvs.fechaEntrada
			FROM tb_movimientosventas mvs
			left outer join tb_ventas vts on mvs.idVenta=vts.id
			left outer join tb_inventario inv on mvs.idInventario=inv.id
			left outer join tb_usuarios us on vts.idUsuario=us.id";
			$query = $this->db->query($sql);
			return $query->result_array();
		}
		else{
			$sql = "SELECT mvs.id,mvs.idVenta,mvs.cantidad, vts.Fecha,inv.codigo,inv.descripcion,us.nombre as usuario,vts.tipoPago,mvs.fechaEntrada
			FROM tb_movimientosventas mvs
			left outer join tb_ventas vts on mvs.idVenta=vts.id
			left outer join tb_inventario inv on mvs.idInventario=inv.id
			left outer join tb_usuarios us on vts.idUsuario=us.id
			WHERE inv.codigo=?";
			$query = $this->db->query($sql, array($codigo) );
			return $query->result_array();
		}
	}

	public function getMovimientosDataBySucursal($idSucursal)
	{
			$sql = "SELECT mvs.id,mvs.idVenta,mvs.cantidad, vts.Fecha,inv.codigo,inv.descripcion,us.nombre as usuario, vts.tipoPago, mvs.tipo,mvs.fechaEntrada
			FROM tb_movimientosventas mvs
			left outer join tb_ventas vts on mvs.idVenta=vts.id
			left outer join tb_inventario inv on mvs.idInventario=inv.id
			left outer join tb_usuarios us on vts.idUsuario=us.id
			where vts.idSucursal = ?";
			$query = $this->db->query($sql,array($idSucursal));
			return $query->result_array();
	}

	public function getVentaById($idVenta)
	{
		$sql = "SELECT v.*,c.nombre as cliente FROM tb_ventas v inner join tb_clientes c on v.idCliente = c.id WHERE v.id = ?";
		$query = $this->db->query($sql, array($idVenta) );
		return $query->row_array();
	}




	function getMaxIdVentasByUser($idUsuario)
	{
		$sql = "SELECT * FROM tb_ventas WHERE idUsuario = ? ORDER BY id DESC limit 1";
		$query = $this->db->query($sql,array($idUsuario) );
		if ($query->num_rows() == 0) {
			return 0;
		}
		else{
			return $query->row_array();
		}
	}

	function isTempVenta($idVenta)
	{
		$query = $this->db->get_where('tb_temporal_venta', array('id_venta' => $idVenta));
		return $query->num_rows()>0?TRUE:FALSE;
	}

	function getNextIdVentas()
	{
		$sql = "SELECT MAX(id)+1 as id FROM tb_ventas";
		$query = $this->db->query($sql );
		if ($query->num_rows() == 0) {
			return 0;
		}
		else{
			return $query->row_array();
		}
	}



	public function recaudacionByUserHoy($idUser=0)
	{
		if($idUser!=0){
			$hoy=date('Y-m-d');
			$sqlRecaudado = "SELECT sum(Total) as suma FROM tb_ventas WHERE Fecha >= ? and idUsuario = ? ";
			$queryRecaudado = $this->db->query($sqlRecaudado,array($hoy,$idUser) );
			$recaudado=$queryRecaudado->row();
			$recaudado=$recaudado->suma;
			if($recaudado<=0)$recaudado=0;
			return $recaudado;
		}
	}




	function getVentasPeriodo($fecha1="",$fecha2="")
	{
		$sql = "SELECT  vts.id,vts.idUsuario,vts.Total,vts.Fecha,u.nombre as nombreUsuario,vts.tipoPago,c.nombre as cliente
		FROM tb_ventas vts
		inner join tb_usuarios u on vts.idUsuario = u.id
		inner join tb_clientes c on vts.idCliente = c.id
		WHERE vts.Total>0
		and  vts.Fecha > ?
		and vts.Fecha <= ?
		AND vts.tipoMovimiento = 0";
		$query = $this->db->query($sql,array($fecha1." 00:00:00",$fecha2." 23:59:59") );
		return $query->result_array();
	}

	function getVentasPeriodoBySucursal($fecha1="",$fecha2="",$idSucursal)
	{
		$sql = "SELECT  vts.id,vts.idUsuario,vts.Total,vts.Fecha,u.nombre as nombreUsuario,vts.tipoPago,c.nombre as cliente
		FROM tb_ventas vts
		inner join tb_usuarios u on vts.idUsuario = u.id
		inner join tb_clientes c on vts.idCliente = c.id
		WHERE vts.Total>0
		and  vts.Fecha > ?
		and vts.Fecha <= ?
		AND vts.tipoMovimiento = 0
		and vts.idSucursal = ?";
		$query = $this->db->query($sql,array($fecha1." 00:00:00",$fecha2." 23:59:59",$idSucursal) );
		return $query->result_array();
	}

	function getVentasTipoPeriodo($tipo, $fecha1="",$fecha2="")
	{
		$sql = "SELECT  vts.id,vts.idUsuario,vts.Total,vts.Fecha,u.nombre as nombreUsuario,vts.tipoPago
		FROM tb_ventas vts
		inner join tb_usuarios u on vts.idUsuario = u.id
		WHERE vts.Total>0
		and  vts.Fecha > ?
		and vts.Fecha <= ?
		and vts.tipoMovimiento <= ?";
		$query = $this->db->query($sql,array($fecha1." 00:00:00",$fecha2." 23:59:59",$tipo) );
		return $query->result_array();
	}


	function getComprasPeriodo($fecha1="",$fecha2="")
	{
		$sql = "SELECT  vts.id,vts.idUsuario,vts.Total,vts.Fecha,vts.tipoPago
		,c.folio_factura,
		(select nombre from tb_proveedores where id = c.id_provedor) as proveedor
		FROM tb_ventas vts
		inner join tb_compras c on vts.id = c.idVenta
		WHERE vts.Total>0
		and  vts.Fecha > ?
		and vts.Fecha <= ?
		and vts.tipoMovimiento = 1";
		$query = $this->db->query($sql,array($fecha1." 00:00:00",$fecha2." 23:59:59") );
		return $query->result_array();
	}

	function getComprasPeriodoBySucursal($fecha1="",$fecha2="",$idSucursal=0)
	{
		$sql = "SELECT  vts.id,vts.idUsuario,vts.Total,vts.Fecha,vts.tipoPago
		,c.folio_factura,
		(select nombre from tb_proveedores where id = c.id_provedor) as proveedor
		FROM tb_ventas vts
		inner join tb_compras c on vts.id = c.idVenta
		WHERE vts.Total>0
		and  vts.Fecha > ?
		and vts.Fecha <= ?
		and vts.tipoMovimiento = 1
		and vts.idSucursal = ?";
		$query = $this->db->query($sql,array($fecha1." 00:00:00",$fecha2." 23:59:59",$idSucursal) );
		return $query->result_array();
	}





	public function recaudacionByUser($fecha1,$fecha2,$idUser=0)
	{
		if($idUser!=0){
			$hoy=date('Y-m-d');
			$sqlRecaudado = "SELECT sum(Total) as suma
			FROM tb_ventas
			WHERE idUsuario = ?
			and  Fecha > ?
			and Fecha<= ? ";
			$queryRecaudado = $this->db->query($sqlRecaudado,array($idUser,$fecha1." 00:00:00",$fecha2." 23:59:59") );
			$recaudado=$queryRecaudado->row();
			$recaudado=$recaudado->suma;
			if($recaudado<=0)$recaudado=0;
			return $recaudado;
		}
	}

	public function recaudacionByUserType($fecha1,$fecha2,$idUser=0,$tipo=0)
	{
		if($idUser!=0){
			$hoy=date('Y-m-d');
			$sqlRecaudado = "SELECT sum(Total) as suma
			FROM tb_ventas
			WHERE idUsuario = ?
			and  Fecha > ?
			and Fecha<= ?
			and tipoPago = ?";
			$queryRecaudado = $this->db->query($sqlRecaudado,array($idUser,$fecha1." 00:00:00",$fecha2." 23:59:59",$tipo) );
			$recaudado=$queryRecaudado->row();
			$recaudado=$recaudado->suma;
			if($recaudado<=0)$recaudado=0;
			return $recaudado;
		}
	}

	public function getCantidadByProducto($idProducto=0)
	{
		$sql = "SELECT cantidad FROM tb_inventario
		WHERE id = ? ";
		$query = $this->db->query($sql,array($idProducto));
		$r=$query->row();
		return $r->cantidad;
	}

	public function getMonedaString()
	{
		$sql = "SELECT monedaString FROM tb_config LIMIT 1";
		$query = $this->db->query($sql);
		$r = $query->row();
		// If DB value is empty or missing (e.g. during recovery), default to 'Q' (Quetzal)
		if (!$r || !isset($r->monedaString) || trim($r->monedaString) === '') {
			return 'Q';
		}
		return $r->monedaString;
	}

	public function getTiketera()
	{
		$sql = "SELECT tiketera FROM tb_config";
		$query = $this->db->query($sql);
		$r=$query->row();
		return $r->tiketera;
	}

	public function getOfertas()
	{
		$sql = "SELECT * FROM tb_ofertas";
		return $this->db->query($sql)->result_array();
	}

	public function findIdOferta($id)
	{
		$sql ="SELECT * FROM tb_ofertas WHERE id = ?";
		return $this->db->query($sql,array($id))->row();
	}

	public function findIdOfertaProducto($id)
	{
		$sql ="SELECT * FROM tb_ofertas_inventario oi
		JOIN tb_inventario i ON i.id = oi.id_inventario
		WHERE oi.id_oferta = ?";
		return $this->db->query($sql,array($id))->result_array();
	}

	public function getOfertaInventario($idInventario)
	{
		$sql ="SELECT * FROM tb_ofertas_inventario oi
		JOIN tb_inventario i ON i.id = oi.id_inventario
		JOIN tb_ofertas o ON o.id = oi.id_oferta
		WHERE oi.id_inventario = ?";
		return $this->db->query($sql,array($idInventario))->result_array();
	}

	public function getOfertaInventarioCampos($idInventario)
	{
		$sql ="SELECT oi.id_inventario,oi.id_oferta,i.precio, o.precio as precio_oferta FROM tb_ofertas_inventario oi
		JOIN tb_inventario i ON i.id = oi.id_inventario
		JOIN tb_ofertas o ON o.id = oi.id_oferta
		WHERE oi.id_inventario = ?";
		return $this->db->query($sql,array($idInventario))->result_array();
	}


	public function getAllOfertaInventario(){
		$sql ="SELECT * FROM tb_ofertas_inventario";
		return $this->db->query($sql)->result_array();
	}

	public function isOferta($ids)
	{
		$sql = "SELECT o.id from tb_ofertas o INNER JOIN tb_ofertas_inventario oi ON oi.id_oferta=o.id LEFT JOIN tb_inventario i on i.id = oi.id_inventario where oi.id_inventario in(".$ids.") group by o.id HAVING count(*) > 1";
		//$sql = "SELECT DISTINCT(id_oferta) AS idoferta FROM tb_ofertas_inventario WHERE id_inventario IN (".$ids.") GROUP BY id_oferta HAVING COUNT(*) = 2";
		$query = $this->db->query($sql);
		return $query->num_rows()>0?$query->row_array():NULL;
	}



	public function getVentaTempByUser($id_user){
		$sql = "SELECT DISTINCT * FROM tb_temporal_venta WHERE id_usuario = ?";
		return $this->db->query($sql,array($id_user));
	}

	// public function getIdCompra()
	// {
	// 	$sql = "SELECT MAX(id)+1 as idcompra FROM tb_compras";
	// 	$row = $this->db->query($sql)->row();
	// 	return empty($row->idcompra)?1:$row->idcompra;
	// }

	public function getCompras()
	{
		$sql = "SELECT c.*,p.nombre as proveedor FROM tb_compras c
		left outer join tb_proveedores p on p.id = c.id_provedor";
		$query = $this->db->query($sql);
		return $query->result_array();
		///////////////
		$this->db->join('tb_proveedores', 'tb_proveedores.id = tb_compras.id_provedor');
		return $this->db->get('tb_compras');
	}

	public function getCajas()
	{
		return $this->db->get('tb_cajas')->result_array();
	}

	// public function getMovimientoCajas()
	// {
	// 	$this->db->join('tb_cajas', 'tb_cajas.id = tb_caja_movimiento.id_caja');
	// 	$this->db->join('tb_usuarios', 'tb_usuarios.id = tb_caja_movimiento.id_usuario');
	// 	return $this->db->get('tb_caja_movimiento')->result_array();
	// }

	function getMovimientosCaja()
	{
		$sql = "SELECT  mc.*,u.nombre as nombreUsuario
		FROM tb_movimientos_caja mc
		inner join tb_usuarios u on mc.idUsuario = u.id";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	function getMovimientosCajaBySucursal($idSucursal)
	{
		$sql = "SELECT  mc.*,u.nombre as nombreUsuario
		FROM tb_movimientos_caja mc
		inner join tb_usuarios u on mc.idUsuario = u.id
		where u.idSucursal = ?";
		$query = $this->db->query($sql,array($idSucursal));
		return $query->result_array();
	}

	function getMovimientosCajaPeriodo($fecha1="",$fecha2="")
	{
		$sql = "SELECT  mc.*,u.nombre as nombreUsuario
		FROM tb_movimientos_caja mc
		inner join tb_usuarios u on mc.idUsuario = u.id
		where  mc.fecha > '$fecha1 00:00:00'
		and mc.fecha<='$fecha2 23:59:59'";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	function getMovimientosCajaPeriodoBySucursal($fecha1="",$fecha2="",$idSucursal)
	{
		$sql = "SELECT  mc.*,u.nombre as nombreUsuario
		FROM tb_movimientos_caja mc
		inner join tb_usuarios u on mc.idUsuario = u.id
		where  mc.fecha > '$fecha1 00:00:00'
		and mc.fecha<='$fecha2 23:59:59'
		and u.idSucursal = ?";
		$query = $this->db->query($sql,array($idSucursal));
		return $query->result_array();
	}


	public function ofertasConElemento($idItem)
	{
		$sql = "SELECT DISTINCT oi.* , o.precio
		FROM tb_ofertas_inventario oi
		JOIN tb_ofertas o ON o.id = oi.id_oferta
		WHERE id_inventario = ?
		AND o.estatus = 1
		ORDER BY o.precio ASC";
		$query = $this->db->query($sql,array($idItem));
		if ($query->num_rows() == 0) {
			return false;
		}
		return $query->result_array();
	}

	public function getElementosDeOferta($idOferta)
	{
		$sql ="SELECT oi.*,i.precio
		FROM tb_ofertas_inventario oi
		JOIN tb_inventario i ON i.id = oi.id_inventario
		WHERE oi.id_oferta = ?";
		$resultado = $this->db->query($sql,array($idOferta));
		return  $resultado->result_array();
	}


	function conprobarElementoEnVenta($idVenta,$idElemento)
	{
		$sql = "SELECT inv.precio
		FROM tb_movimientosventas mvts
		inner join tb_inventario inv on inv.id = mvts.idInventario
		WHERE mvts.idVenta = ?
		AND mvts.idInventario = ?
		AND mvts.cantidadOfertas > 0";
		$query = $this->db->query($sql,array($idVenta,$idElemento));
		if ($query->num_rows() == 0) {
			return 0;
		}
		$respuesta = $query->row_array();
		return $respuesta["precio"];
	}



	public function comprobarClaveAdmin($clave)
	{
		$sql = "SELECT id FROM tb_usuarios WHERE idRol = 1 and pass=? ";
		$query = $this->db->query($sql,array($clave));
		if ($query->num_rows() == 0) {
			return false;
		}
		return true;
	}

	public function getImpresoraUsuario($idUsario)
	{
		$sql = "SELECT * FROM tb_usuario_impresora WHERE idUsuario = ?";
		$query = $this->db->query($sql, array($idUsario) );
		if ($query->num_rows() == 0) {
			return false;
		}
		$r = $query->row_array();
		return $r["idImpresora"];
	}

	public function getTiketeraByUsuario($idUsuario)
	{
		$sql = "SELECT i.impresora
		FROM tb_usuario_impresora ui
		inner join tb_impresoras i on i.id = ui.idImpresora
		WHERE ui.idUsuario = ?";
		$query = $this->db->query($sql, array($idUsuario) );
		if ($query->num_rows() == 0) {
			// ========================================================
			$sql = "SELECT i.impresora
			FROM tb_impresoras i
			limit 1";
			$query = $this->db->query($sql);
			$r = $query->row_array();
			return $r["impresora"];
			// ========================================================
		}
		$r = $query->row_array();
		return $r["impresora"];
	}

	function getClienteByIdVenta($idVenta)
	{
		$sql = "SELECT c.nombre
		FROM tb_ventas v
		inner join tb_clientes c on v.idCliente = c.id
		WHERE v.id=?";
		$query = $this->db->query($sql,array($idVenta));
		if ($query->num_rows() == 0) {
			return 0;
		}
		$respuesta = $query->row_array();
		return $respuesta["nombre"];
	}

	public function getCreditos()
	{
		$sql = "SELECT
		cr.idCredito,
		vts.id as idVenta,
		cl.nombre as cliente,
		vts.Fecha,
		cr.plazoNum,
		cr.plazoTipo,
		pt.unidad,
		pt.nombre,
		vts.Total,
		sum(ab.monto) as abonos,
		s.nombre as sucursal
		FROM tb_ventas vts
		inner join tb_creditos cr on vts.id = cr.idVenta
		inner join tb_clientes cl on vts.idCliente = cl.id
		inner join tb_plazo_tipo pt on pt.idPlazoTipo = cr.plazoTipo
		inner join (select * from tb_abonos) ab on vts.id = ab.idVenta
		inner join tb_sucursales s on vts.idSucursal = s.idSucursal
		group by cr.idCredito
		";
		$query = $this->db->query($sql );
		return $query->result_array();
	}

	public function getAbonosByidVenta($idVenta)
	{
		$sql = "SELECT
		u.nombre as usuario,
		ab.fecha,
		ab.monto
		FROM tb_abonos ab
		inner join tb_usuarios u on ab.idUsuario = u.id
		where ab.idVenta = ?
		";
		$query = $this->db->query($sql,array($idVenta));
		return $query->result_array();
	}
	/***********************************************************
	* Devoluciones
	************************************************************/
	public function getElmentoEnDevolucion($idmv)
	{
		$sql = "SELECT cantidad as cantidadimv
		FROM  tb_devoluciones_temporal
		WHERE idMovimientoVenta = ?";
		$query = $this->db->query( $sql,array($idmv) );
		if ($query->num_rows() == 0) {
			return 0;
		}
		return $query->row()->cantidadimv;
	}

	public function getExisteEnDevolucion($idmv)
	{
		$sql = "SELECT *
		FROM  tb_devoluciones_temporal
		WHERE idMovimientoVenta = ?";
		$query = $this->db->query( $sql,array($idmv) );
		if ($query->num_rows() == 0) {
			return false;
		}
		return $query->row();
	}

	public function getDevolucionByUser($idUsuario)
	{
		$sql = "SELECT *
		FROM  tb_devoluciones_temporal
		WHERE idUsuario = ?";
		$query = $this->db->query( $sql,array($idUsuario) );
		return $query->result_array();
	}

	public function getTotalByVentaByMovimientosVentas($idVenta)
	{
		$sql = "SELECT sum(cantidad * costoUnitario) as suma FROM tb_movimientosventas WHERE idVenta=?";
		$query = $this->db->query($sql,array($idVenta));
		if ($query->num_rows() == 0) {
			return 0;
		}
		$respuesta = $query->row_array();
		return $respuesta["suma"];
	}

	public function getTotalVentaConDescuento($idVenta)
	{
		$sql = "SELECT sum(cantidad * costoUnitario) as suma FROM tb_movimientosventas WHERE idVenta=?";
		$query = $this->db->query($sql,array($idVenta));
		if ($query->num_rows() == 0) {
			return 0;
		}
		$suma = $query->row_array();
		$suma = $suma["suma"];

		$sql = "SELECT descuentoporcentaje FROM tb_ventas WHERE id=?";
		$query = $this->db->query($sql,array($idVenta));
		if ($query->num_rows() == 0) {
			return 0;
		}
		$descuentoporcentaje = $query->row_array();
		$descuentoporcentaje=$descuentoporcentaje["descuentoporcentaje"];
		
		// operaciones
		$descuento = number_format($suma * $descuentoporcentaje / 100, 2);
		$totalSinDescuento = $suma - $descuento;

		return $totalSinDescuento;
		
	}

	public function getSucursales()
	{
		$sql = "SELECT s.*, u.nombre as admin
		FROM tb_sucursales s
		left join tb_usuarios u on u.id = s.idAdmin
		";
		$consulta = $this->db->query($sql);
		return $consulta->result_array();
	}


	public function getRecaudacionByTipoPAgoBySucursal($idSucursal,$tipoPago)
	{
		$sql = "SELECT sum(Total) as total
		FROM tb_ventas
        where tipoPago = ?
        and Fecha > curdate()
				and idSucursal = ?
		";
		$consulta = $this->db->query($sql,array($tipoPago,$idSucursal));
		$respuesta = $consulta->row();
		return $respuesta->total;
	}

	public function getRecaudacionBySucursal($idSucursal)
	{
		$sql = "SELECT sum(Total) as total
		FROM tb_ventas
        where Fecha > curdate()
				and idSucursal = ?
		";
		$consulta = $this->db->query($sql,array($idSucursal));
		$respuesta = $consulta->row();
		return $respuesta->total;
	}

	public function getAdmins()
	{
		$sql = "SELECT u.id,u.nombre,u.username
		FROM tb_usuarios u
		where u.idRol = 1
		ORDER BY u.nombre ASC";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function getSucursal($id)
	{
		$where = array('idSucursal' => $id );
		$this->db->select("*");
		$this->db->from("tb_sucursales");
		$this->db->where($where);
		$consulta = $this->db->get();
		return $consulta->row_array();
	}

	public function getIdSucursalByUser($idu)
	{
		$sql = "SELECT idSucursal
		FROM tb_usuarios
		where id = ?";
		$query = $this->db->query($sql,array($idu));
		$r = $query->row_array();
		return $r["idSucursal"];
	}

	function compruebaImpresoraBySucursal($idSucursal)
	{
		$sql = "SELECT id
		FROM tb_impresoras WHERE idSucursal = ? ";
		$query = $this->db->query($sql,array($idSucursal));
		if ($query->num_rows() == 0) {
			return false;
		}
		return true;
	}

	/* ******************************************************************************
	---------------------------------   Traspasos   ---------------------------------
	******************************************************************************* */
	function getMaxIdTraspasoByUser($idUsuario)
	{
		$sql = "SELECT id,id_status_traspaso FROM tb_traspaso WHERE idUsuario = ? ORDER BY id DESC limit 1";
		$query = $this->db->query($sql,array($idUsuario) );
		if ($query->num_rows() == 0) {
			return 0;
		}
		else{
			return $query->row_array();
		}
	}

	public function comprobarItemEnTraspaso($idTraspaso,$idItem)
	{
		$sql = "SELECT id FROM tb_detalle_traspaso WHERE id_traspaso = ? AND id_inventario = ? ";
		$query = $this->db->query($sql, array($idTraspaso,$idItem) );
		if ($query->num_rows() == 0) {
			return false;
		}
		return true;
	}

	public function getDetalleTraspaso($idTraspaso,$idItem)
	{
		$sql = "SELECT * FROM tb_detalle_traspaso WHERE id_traspaso = ? AND id_inventario= ? ";
		$query = $this->db->query($sql, array($idTraspaso,$idItem) );
		return $query->row_array();
	}

	public function getDetalleTraspasoByIdDetalle($idDetalleTraspaso)
	{
		$sql = "SELECT
		dt.*
		,inv.codigo
		FROM tb_detalle_traspaso dt
		inner join tb_inventario inv on dt.id_inventario = inv.id
		WHERE dt.id = ? ";
		$query = $this->db->query($sql, array($idDetalleTraspaso) );
		return $query->row_array();
	}

	public function getDetalleTraspasoByIdTraspaso($IdTraspaso)
	{
		$sql = "SELECT * FROM tb_detalle_traspaso WHERE id_traspaso = ? ";
		$query = $this->db->query($sql, array($IdTraspaso) );
		return $query->result_array();
	}

	public function getDetalleTraspasoByIdTraspasoNoRecibidas($IdTraspaso)
	{
		$sql = "SELECT
		dt.*
		,inv.codigo
		FROM tb_detalle_traspaso dt
		inner join tb_inventario inv on dt.id_inventario = inv.id
		WHERE dt.id_traspaso = ?
		and dt.cantidad_enviada != dt.cantidad_recibida";
		$query = $this->db->query($sql, array($IdTraspaso) );
		return $query->result_array();
	}

	public function getDetalleByTraspaso($idTraspaso)
	{
		$sql = "SELECT
		dt.*
		,inv.descripcion as nombreItem
		,inv.codigo as codigoItem
		FROM tb_detalle_traspaso dt
		inner join tb_inventario inv on dt.id_inventario = inv.id
		WHERE dt.id_traspaso = ?
		order by inv.descripcion";
		$query = $this->db->query($sql, array($idTraspaso) );
		return $query->result_array();
	}

	public function comprobarDetalleDeTraspaso($idTraspaso)
	{
		$sql = "SELECT id FROM tb_detalle_traspaso WHERE id_traspaso = ?";
		$query = $this->db->query($sql, array($idTraspaso) );
		if ($query->num_rows() == 0) {
			return false;
		}
		return true;
	}

	public function traspasosRecibidosBySucursal($idSucursal)
	{
		$sql = "SELECT
		t.*
		,so.nombre as sucursalOrigen
    ,st.status
		FROM tb_traspaso t
		inner join tb_sucursales so on t.id_sucursal_origen = so.idSucursal
    inner join tb_status_traspaso st on t.id_status_traspaso = st.id
		where t.id_sucursal_destino = ?
		order by t.fecha_salida";
		$query = $this->db->query($sql, array($idSucursal) );
		return $query->result_array();
	}

	public function traspasosEnviadosBySucursal($idSucursal)
	{
		$sql = "SELECT
		t.*
		,so.nombre as sucursalOrigen
    ,st.status
		FROM tb_traspaso t
		inner join tb_sucursales so on t.id_sucursal_origen = so.idSucursal
    inner join tb_status_traspaso st on t.id_status_traspaso = st.id
		where t.id_sucursal_origen = ?
		order by t.fecha_salida";
		$query = $this->db->query($sql, array($idSucursal) );
		return $query->result_array();
	}

	public function traspasoById($idTraspaso)
	{
		$sql = "SELECT
		t.*
		,so.nombre as sucursalOrigen
    ,st.status
		FROM tb_traspaso t
		inner join tb_sucursales so on t.id_sucursal_origen = so.idSucursal
    inner join tb_status_traspaso st on t.id_status_traspaso = st.id
		where t.id = ?
		order by t.fecha_salida";
		$query = $this->db->query($sql, array($idTraspaso) );
		return $query->row_array();
	}

	public function verificarSiHayTraspasosBySucursal($idSucursal)
	{
		$sql = "SELECT
		count(id) conteo
		FROM tb_traspaso
		WHERE id_status_traspaso != 0
		and id_status_traspaso != 2
		and id_sucursal_destino = ?";
		$query = $this->db->query($sql, array($idSucursal) );
		$conteo = $query->row();
		$conteo = $conteo->conteo;
		if ($conteo == 0) {
			return false;
		}
		return true;
	}

	public function getTextoTicket($suc,$tx)
	{
		$campo = "textoTicket1";
		if($tx == '2'){
			$campo = "textoTicket2";
		}
		$sql = "SELECT $campo as texto
		FROM tb_config
		where idSucursal = ?";
		$query = $this->db->query($sql, array($suc) );
		$resultado = $query->row_array();
		return $resultado['texto'];
	}

	public function getEntregasPendientesBySucursal($idSucursal)
	{
		$sql = "SELECT
		vts.*, cl.nombre as cliente
		FROM tb_ventas vts
		inner join tb_clientes cl on vts.idCliente = cl.id
		where vts.swc_pendienteEntregar = 1
		AND vts.idSucursal = $idSucursal
		";
		$query = $this->db->query($sql );
		return $query->result_array();
	}

	// public function getCreditos()
	// {
	// 	$sql = "SELECT
	// 	cr.idCredito,
	// 	vts.id as idVenta,
	// 	cl.nombre as cliente,
	// 	vts.Fecha,
	// 	cr.plazoNum,
	// 	cr.plazoTipo,
	// 	pt.unidad,
	// 	pt.nombre,
	// 	vts.Total,
	// 	sum(ab.monto) as abonos,
	// 	s.nombre as sucursal
	// 	FROM tb_ventas vts
	// 	inner join tb_creditos cr on vts.id = cr.idVenta
	// 	inner join tb_clientes cl on vts.idCliente = cl.id
	// 	inner join tb_plazo_tipo pt on pt.idPlazoTipo = cr.plazoTipo
	// 	inner join (select * from tb_abonos) ab on vts.id = ab.idVenta
	// 	inner join tb_sucursales s on vts.idSucursal = s.idSucursal
	// 	group by cr.idCredito
	// 	";
	// 	$query = $this->db->query($sql );
	// 	return $query->result_array();
	// }

	/**
	 * ===== FUNCIONES DE 2FA CON GOOGLE AUTHENTICATOR =====
	 * Agregadas el 9 de Febrero de 2026
	 */

	/**
	 * Obtener email del usuario
	 * @param int $idUsuario ID del usuario
	 * @return string Email del usuario
	 */
	public function getEmailUsuario($idUsuario)
	{
		$sql = "SELECT email FROM tb_usuarios WHERE id = ?";
		$resultado = $this->db->query($sql, [$idUsuario]);
		
		if ($resultado->num_rows() > 0) {
			return $resultado->row()->email;
		}
		return '';
	}

	/**
	 * Verificar si usuario tiene 2FA habilitado
	 * @param int $idUsuario ID del usuario
	 * @return bool True si tiene 2FA habilitado
	 */
	public function tiene2FA($idUsuario)
	{
		$sql = "SELECT habilitado FROM tb_usuario_2fa_google WHERE idUsuario = ?";
		$resultado = $this->db->query($sql, [$idUsuario]);
		
		if ($resultado->num_rows() > 0) {
			return (bool)$resultado->row()->habilitado;
		}
		return false;
	}

	/**
	 * Obtener configuración 2FA del usuario
	 * @param int $idUsuario ID del usuario
	 * @return object Datos de 2FA o null
	 */
	public function get2FAConfig($idUsuario)
	{
		$sql = "SELECT * FROM tb_usuario_2fa_google WHERE idUsuario = ?";
		$resultado = $this->db->query($sql, [$idUsuario]);
		
		if ($resultado->num_rows() > 0) {
			return $resultado->row();
		}
		return null;
	}

	/**
	 * Obtener códigos de backup disponibles
	 * @param int $idUsuario ID del usuario
	 * @return int Cantidad de códigos no usados
	 */
	public function getBackupCodesCount($idUsuario)
	{
		$sql = "SELECT COUNT(*) as cantidad FROM tb_2fa_backup_codes 
				WHERE idUsuario = ? AND usado = 0";
		$resultado = $this->db->query($sql, [$idUsuario]);
		return $resultado->row()->cantidad;
	}

	/**
	 * Actualizar última conexión del usuario
	 * @param int $idUsuario ID del usuario
	 * @return void
	 */
	public function actualizarUltimaConexion($idUsuario)
	{
		$this->db->update('tb_usuarios', 
			['ultima_conexion' => date('Y-m-d H:i:s')],
			['id' => $idUsuario]
		);
	}

	/**
	 * Registrar intento fallido de 2FA
	 * @param int $idUsuario ID del usuario
	 * @param string $ip Dirección IP
	 * @return void
	 */
	public function registrarIntentoFallido2FA($idUsuario, $ip)
	{
		$this->db->insert('tb_2fa_intentos_fallidos', [
			'idUsuario' => $idUsuario,
			'ip' => $ip,
			'timestamp' => date('Y-m-d H:i:s')
		]);
	}

	/**
	 * Contar intentos fallidos recientes de 2FA
	 * @param int $idUsuario ID del usuario
	 * @param int $minutos Ventana de tiempo en minutos
	 * @return int Cantidad de intentos fallidos
	 */
	public function contar2FAIntentosFallidos($idUsuario, $minutos = 15)
	{
		$sql = "SELECT COUNT(*) as cantidad FROM tb_2fa_intentos_fallidos 
				WHERE idUsuario = ? AND timestamp > DATE_SUB(NOW(), INTERVAL ? MINUTE)";
		$resultado = $this->db->query($sql, [$idUsuario, $minutos]);
		return $resultado->row()->cantidad;
	}

	/**
	 * Obtener estadísticas de 2FA del usuario
	 * @param int $idUsuario ID del usuario
	 * @return array Estadísticas
	 */
	public function getEstadisticas2FA($idUsuario)
	{
		// Códigos usados
		$codigosUsados = $this->db->query(
			"SELECT COUNT(*) as cantidad FROM tb_2fa_backup_codes 
			 WHERE idUsuario = ? AND usado = 1",
			[$idUsuario]
		)->row()->cantidad;

		// Códigos disponibles
		$codigosDisponibles = $this->db->query(
			"SELECT COUNT(*) as cantidad FROM tb_2fa_backup_codes 
			 WHERE idUsuario = ? AND usado = 0",
			[$idUsuario]
		)->row()->cantidad;

		// Validaciones exitosas
		$validacionesExitosas = $this->db->query(
			"SELECT COUNT(*) as cantidad FROM tb_2fa_auditoria 
			 WHERE idUsuario = ? AND resultado = 'EXITOSO'",
			[$idUsuario]
		)->row()->cantidad;

		// Validaciones fallidas
		$validacionesFallidas = $this->db->query(
			"SELECT COUNT(*) as cantidad FROM tb_2fa_auditoria 
			 WHERE idUsuario = ? AND resultado = 'FALLIDO'",
			[$idUsuario]
		)->row()->cantidad;

		// Última validación
		$ultimaValidacion = $this->db->query(
			"SELECT timestamp FROM tb_2fa_auditoria 
			 WHERE idUsuario = ? AND resultado = 'EXITOSO'
			 ORDER BY timestamp DESC LIMIT 1",
			[$idUsuario]
		);

		$fecha_ultima_validacion = null;
		if ($ultimaValidacion->num_rows() > 0) {
			$fecha_ultima_validacion = $ultimaValidacion->row()->timestamp;
		}

		return [
			'codigos_usados' => $codigosUsados,
			'codigos_disponibles' => $codigosDisponibles,
			'validaciones_exitosas' => $validacionesExitosas,
			'validaciones_fallidas' => $validacionesFallidas,
			'ultima_validacion' => $fecha_ultima_validacion
		];
	}

	/**
	 * Limpiar sesiones temporales de 2FA expiradas
	 * @return int Cantidad de sesiones eliminadas
	 */
	public function limpiarSesionesTempExpiradas()
	{
		$this->db->delete('tb_2fa_sesiones_temp', 
			['expiracion <' => date('Y-m-d H:i:s')]
		);
		return $this->db->affected_rows();
	}

	/**
	 * Limpiar intentos fallidos viejos (más de 30 días)
	 * @return int Cantidad de registros eliminados
	 */
	public function limpiarIntentosFallidosViejos()
	{
		$this->db->delete('tb_2fa_intentos_fallidos', 
			['timestamp <' => date('Y-m-d H:i:s', strtotime('-30 days'))]
		);
		return $this->db->affected_rows();
	}

	/**
	 * Limpiar auditoría de 2FA vieja (más de 90 días)
	 * @return int Cantidad de registros eliminados
	 */
	public function limpiarAuditoriaViejaOldA()
	{
		$this->db->delete('tb_2fa_auditoria', 
			['timestamp <' => date('Y-m-d H:i:s', strtotime('-90 days'))]
		);
		return $this->db->affected_rows();
	}

} // Fin Class
?>
