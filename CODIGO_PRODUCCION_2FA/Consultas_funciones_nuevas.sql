-- ============================================================================
-- FUNCIONES ADICIONALES PARA CONSULTAS.php
-- ============================================================================
-- Copiar estas funciones al final de application/models/Consultas.php
-- Colocar ANTES del } final de la clase
-- ============================================================================

/**
 * Obtener datos completos de usuario por ID
 * @param int $id ID del usuario
 * @return object Datos del usuario
 */
public function getUser($id)
{
    $sql = "SELECT * FROM tb_usuarios WHERE id = ?";
    $query = $this->db->query($sql, array($id));
    
    if ($query->num_rows() > 0) {
        return $query->row();
    }
    return false;
}

/**
 * Habilitar 2FA para usuario
 * @param int $idUser ID del usuario
 * @param string $telefono Teléfono del usuario
 * @param string $email Email alternativo
 * @param string $metodo SMS o EMAIL
 * @return bool
 */
public function habilitar_2fa($idUser, $telefono, $email, $metodo = 'SMS')
{
    // Verificar si ya existe
    $sql = "SELECT * FROM tb_usuario_2fa WHERE idUsuario = ?";
    $existe = $this->db->query($sql, array($idUser));
    
    if ($existe->num_rows() > 0) {
        // Actualizar
        $this->db->update('tb_usuario_2fa', array(
            'habilitado' => 1,
            'telefono' => $telefono,
            'email_alternativo' => $email,
            'metodo_preferido' => $metodo
        ), array('idUsuario' => $idUser));
    } else {
        // Insertar
        $this->db->insert('tb_usuario_2fa', array(
            'idUsuario' => $idUser,
            'habilitado' => 1,
            'telefono' => $telefono,
            'email_alternativo' => $email,
            'metodo_preferido' => $metodo
        ));
    }
    
    return true;
}

/**
 * Deshabilitar 2FA para usuario
 * @param int $idUser ID del usuario
 */
public function deshabilitar_2fa($idUser)
{
    $this->db->update('tb_usuario_2fa', array(
        'habilitado' => 0
    ), array('idUsuario' => $idUser));
}

/**
 * Verificar si usuario tiene 2FA habilitado
 * @param int $idUser ID del usuario
 * @return bool
 */
public function tiene_2fa_habilitado($idUser)
{
    $sql = "SELECT habilitado FROM tb_usuario_2fa WHERE idUsuario = ?";
    $resultado = $this->db->query($sql, array($idUser));
    
    if ($resultado->num_rows() > 0) {
        $row = $resultado->row();
        return $row->habilitado == 1;
    }
    return false;
}

/**
 * Obtener configuración 2FA del usuario
 * @param int $idUser ID del usuario
 * @return object Configuración 2FA
 */
public function obtener_config_2fa($idUser)
{
    $sql = "SELECT * FROM tb_usuario_2fa WHERE idUsuario = ?";
    $resultado = $this->db->query($sql, array($idUser));
    
    if ($resultado->num_rows() > 0) {
        return $resultado->row();
    }
    return false;
}

/**
 * Obtener logs de auditoría recientes
 * @param int $limit Número máximo de registros
 * @param int $idUsuario ID del usuario (opcional)
 * @return object Logs
 */
public function obtener_logs_auditoria($limit = 50, $idUsuario = null)
{
    $sql = "SELECT 
                la.id,
                la.accion,
                la.recurso,
                la.resultado,
                la.ip,
                la.timestamp,
                tu.username
            FROM tb_logs_auditoria la
            LEFT JOIN tb_usuarios tu ON la.idUsuario = tu.id";
    
    if ($idUsuario) {
        $sql .= " WHERE la.idUsuario = ?";
        $query = $this->db->query($sql . " ORDER BY la.timestamp DESC LIMIT ?", array($idUsuario, $limit));
    } else {
        $query = $this->db->query($sql . " ORDER BY la.timestamp DESC LIMIT ?", array($limit));
    }
    
    return $query->result();
}

/**
 * Obtener intentos de login fallidos
 * @param string $usuario Usuario a buscar
 * @param int $horas Últimas N horas
 * @return int Cantidad de intentos
 */
public function obtener_intentos_fallidos($usuario, $horas = 1)
{
    $sql = "SELECT COUNT(*) as count FROM tb_login_intentos 
            WHERE usuario = ? AND timestamp > DATE_SUB(NOW(), INTERVAL ? HOUR)";
    $resultado = $this->db->query($sql, array($usuario, $horas))->row();
    
    return $resultado->count;
}

/**
 * Limpiar intentos fallidos de un usuario
 * @param string $usuario Usuario
 */
public function limpiar_intentos_fallidos($usuario)
{
    $this->db->delete('tb_login_intentos', array('usuario' => $usuario));
}

/**
 * Limpiar intentos fallidos expirados (mayores a 24 horas)
 */
public function limpiar_intentos_expirados()
{
    $this->db->query("DELETE FROM tb_login_intentos WHERE timestamp < DATE_SUB(NOW(), INTERVAL 24 HOUR)");
}

/**
 * Limpiar tokens 2FA expirados
 */
public function limpiar_tokens_2fa_expirados()
{
    $this->db->query("DELETE FROM tb_2fa_tokens WHERE expiracion < NOW()");
}

/**
 * Obtener estadísticas de seguridad
 * @return object Estadísticas
 */
public function obtener_estadisticas_seguridad()
{
    $stats = new stdClass();
    
    // Logins exitosos hoy
    $sql = "SELECT COUNT(*) as count FROM tb_logs_auditoria 
            WHERE accion = 'login_exitoso' AND DATE(timestamp) = CURDATE()";
    $stats->logins_hoy = $this->db->query($sql)->row()->count;
    
    // Intentos fallidos hoy
    $sql = "SELECT COUNT(*) as count FROM tb_login_intentos 
            WHERE DATE(timestamp) = CURDATE()";
    $stats->intentos_fallidos_hoy = $this->db->query($sql)->row()->count;
    
    // Usuarios con 2FA habilitado
    $sql = "SELECT COUNT(*) as count FROM tb_usuario_2fa WHERE habilitado = 1";
    $stats->usuarios_2fa = $this->db->query($sql)->row()->count;
    
    // Tokens 2FA pendientes
    $sql = "SELECT COUNT(*) as count FROM tb_2fa_tokens 
            WHERE usado = FALSE AND expiracion > NOW()";
    $stats->tokens_2fa_pendientes = $this->db->query($sql)->row()->count;
    
    // Total de usuarios activos
    $sql = "SELECT COUNT(*) as count FROM tb_usuarios WHERE isActive = 1";
    $stats->usuarios_activos = $this->db->query($sql)->row()->count;
    
    return $stats;
}

// ============================================================================
// FIN DE LAS FUNCIONES NUEVAS
// ============================================================================
