<?php
/**
 * Controlador TwoFactorAuth
 * Maneja todo el flujo de 2FA con Google Authenticator
 * 
 * Archivo: application/controllers/TwoFactorAuth.php
 * Fecha: 9 de Febrero de 2026
 * Autor: Sistema PVENTA2
 */

defined('BASEPATH') OR exit('No direct script access allowed');

class TwoFactorAuth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('GoogleAuthenticator');
        $this->load->model('Consultas');
        $this->load->helper('url');
    }

    /**
     * Página principal para habilitar 2FA
     * Muestra QR para escanear con Google Authenticator
     */
    public function setup()
    {
        // Verificar que usuario esté logueado
        if (!$this->session->userdata('idUser')) {
            redirect('login');
        }

        $idUsuario = $this->session->userdata('idUser');
        
        // Obtener nombre de usuario desde BD (la tabla no tiene email)
        $usuario = $this->db->get_where('tb_usuarios', ['id' => $idUsuario])->row();
        $nombre_usuario = $usuario ? $usuario->username : 'usuario';
        // Usar nombre de usuario para el QR si no hay email disponible
        $email = $nombre_usuario . '@empresa.local';

        // Generar nuevo secreto
        $secret = $this->googleauthenticator->generateSecret();
        
        // Mostrar vista con código QR
        $data['secret'] = $secret;
        $data['qr_url'] = $this->googleauthenticator->getQRCodeUrl($secret, $email);
        $data['qr_url_alt'] = $this->googleauthenticator->getQRCodeUrlAlt($secret, $email);
        $data['email'] = $email;

        $this->load->view('2fa/setup_qr', $data);
    }

    /**
     * Verificar el código TOTP ingresado por el usuario en setup
     * Si es válido, genera códigos de backup y guarda configuración
     */
    public function verify_setup()
    {
        if (!$this->session->userdata('idUser')) {
            redirect('login');
        }

        $idUsuario = $this->session->userdata('idUser');
        $code = $this->input->post('codigo');
        $secret = $this->input->post('secret');

        // Validar código ingresado
        if (!$code || !$secret) {
            echo json_encode([
                'success' => false,
                'message' => 'Código o secreto vacío'
            ]);
            return;
        }

        // Verificar código TOTP
        if (!$this->googleauthenticator->verifyCode($secret, $code)) {
            echo json_encode([
                'success' => false,
                'message' => 'Código incorrecto. Intenta de nuevo'
            ]);
            return;
        }

        // Guardar secreto en BD (SIN ENCRIPTACIÓN)
        // NOTA: El secreto base32 es pseudo-aleatorio y seguro por sí mismo
        // Encriptarlo causaba problemas de corrupción de datos
        $data2fa = [
            'idUsuario' => $idUsuario,
            'secret_totp' => $secret,  // Guardar directamente, SIN encriptación
            'habilitado' => 1,
            'primer_login_2fa' => 0
        ];

        // Verificar si ya tiene 2FA configurado
        $resultado = $this->db->get_where('tb_usuario_2fa_google', ['idUsuario' => $idUsuario]);

        if ($resultado->num_rows() > 0) {
            // Actualizar
            $this->db->where('idUsuario', $idUsuario);
            $this->db->update('tb_usuario_2fa_google', $data2fa);
        } else {
            // Insertar
            $this->db->insert('tb_usuario_2fa_google', $data2fa);
        }

        // Generar códigos de backup
        $backupCodes = $this->googleauthenticator->generateBackupCodes(10);
        
        // Eliminar códigos previos
        $this->db->delete('tb_2fa_backup_codes', ['idUsuario' => $idUsuario]);

        // Guardar nuevos códigos (sin encriptar para que puedan ser consultados)
        foreach ($backupCodes as $code) {
            $this->db->insert('tb_2fa_backup_codes', [
                'idUsuario' => $idUsuario,
                'codigo_backup' => $code,
                'usado' => 0
            ]);
        }

        // Registrar en auditoría
        $this->db->insert('tb_2fa_auditoria', [
            'idUsuario' => $idUsuario,
            'tipo_validacion' => 'TOTP',
            'ip' => $this->input->ip_address(),
            'user_agent' => $this->input->user_agent(),
            'resultado' => 'EXITOSO'
        ]);

        echo json_encode([
            'success' => true,
            'message' => 'Google Authenticator habilitado correctamente',
            'backup_codes' => $backupCodes
        ]);
    }

    /**
     * Página temporal de login - Validar código TOTP después de credenciales
     * Se muestra durante el login cuando el usuario tiene 2FA habilitado
     */
    public function login_verify()
    {
        // Obtener token temporal de sesión
        $tokenTemp = $this->session->userdata('temp_2fa_token');
        $idUsuario = $this->session->userdata('2fa_usuario_id');

        if (!$tokenTemp || !$idUsuario) {
            $this->session->set_flashdata('error', 'Sesión no válida. Intenta login nuevamente.');
            redirect('login');
        }

        // Verificar que token temporal exista en BD y sea válido
        // Construir consulta de forma segura comprobando qué columnas existen
        $hasToken = $this->db->field_exists('token', 'tb_2fa_sesiones_temp');
        $hasTokenTemp = $this->db->field_exists('token_temp', 'tb_2fa_sesiones_temp');
        $hasFechaExp = $this->db->field_exists('fecha_expiracion', 'tb_2fa_sesiones_temp');
        $hasExpiracion = $this->db->field_exists('expiracion', 'tb_2fa_sesiones_temp');

        $tokenClauses = [];
        $bindings = [];
        if ($hasToken) {
            $tokenClauses[] = 'token = ?';
            $bindings[] = $tokenTemp;
        }
        if ($hasTokenTemp) {
            $tokenClauses[] = 'token_temp = ?';
            $bindings[] = $tokenTemp;
        }

        if (empty($tokenClauses)) {
            // No hay columnas válidas para token en la tabla -> forzar salida
            $this->session->set_flashdata('error', 'Error de sesión (token no encontrado).');
            redirect('login');
            return;
        }

        $sql = "SELECT * FROM tb_2fa_sesiones_temp WHERE (" . implode(' OR ', $tokenClauses) . ") AND idUsuario = ?";
        $bindings[] = $idUsuario;

        if ($hasFechaExp) {
            $sql .= " AND fecha_expiracion > NOW()";
        } elseif ($hasExpiracion) {
            $sql .= " AND expiracion > NOW()";
        }

        $resultado = $this->db->query($sql, $bindings);

        if ($resultado->num_rows() === 0) {
            $this->session->set_flashdata('error', 'Sesión expirada. Intenta de nuevo.');
            redirect('login');
        }

        // Mostrar vista para ingresar código
        $data['token'] = $tokenTemp;
        $this->load->view('2fa/login_verify', $data);
    }

    /**
     * Procesar validación de código TOTP en login
     */
    public function verify_login()
    {
        $tokenTemp = $this->input->post('token');
        $code = $this->input->post('codigo');
        $idUsuario = $this->session->userdata('2fa_usuario_id');
        
        // Validar código ingresado
        if (!$code || !$tokenTemp || !$idUsuario) {
            echo json_encode([
                'success' => false,
                'message' => 'Datos incompletos'
            ]);
            return;
        }

        // Verificar token temporal (construcción segura dependiendo de columnas disponibles)
        $hasToken = $this->db->field_exists('token', 'tb_2fa_sesiones_temp');
        $hasTokenTemp = $this->db->field_exists('token_temp', 'tb_2fa_sesiones_temp');
        $hasFechaExp = $this->db->field_exists('fecha_expiracion', 'tb_2fa_sesiones_temp');
        $hasExpiracion = $this->db->field_exists('expiracion', 'tb_2fa_sesiones_temp');

        $tokenClauses = [];
        $bindings = [];
        if ($hasToken) {
            $tokenClauses[] = 'token = ?';
            $bindings[] = $tokenTemp;
        }
        if ($hasTokenTemp) {
            $tokenClauses[] = 'token_temp = ?';
            $bindings[] = $tokenTemp;
        }

        if (empty($tokenClauses)) {
            echo json_encode([
                'success' => false,
                'message' => 'Error de sesión (token no disponible en DB)'
            ]);
            return;
        }

        $sql = "SELECT * FROM tb_2fa_sesiones_temp WHERE (" . implode(' OR ', $tokenClauses) . ") AND idUsuario = ?";
        $bindings[] = $idUsuario;

        if ($hasFechaExp) {
            $sql .= " AND fecha_expiracion > NOW()";
        } elseif ($hasExpiracion) {
            $sql .= " AND expiracion > NOW()";
        }

        $resultado = $this->db->query($sql, $bindings);

        if ($resultado->num_rows() === 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Sesión expirada'
            ]);
            return;
        }

        // Obtener secreto TOTP del usuario
        $usuario2fa = $this->db->get_where('tb_usuario_2fa_google', ['idUsuario' => $idUsuario]);
        
        if ($usuario2fa->num_rows() === 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Usuario no tiene 2FA configurado'
            ]);
            return;
        }

        $dat2fa = $usuario2fa->row();
        
        // Obtener secreto directamente (NO está encriptado)
        $secret = $dat2fa->secret_totp;

        // Validar código TOTP
        if ($this->googleauthenticator->verifyCode($secret, $code)) {
            // Código válido - Completar login
            // Obtener datos del usuario para la sesión
            $usuario = $this->db->get_where('tb_usuarios', ['id' => $idUsuario])->row();
            
            // Establecer sesión de usuario COMPLETA
            $credenciales = [
                'idUser' => $usuario->id,
                'rol' => $usuario->idRol,
                '2fa_validado' => true
            ];
            $this->session->set_userdata($credenciales);
            
            // Eliminar sesión temporal
            // Eliminar sesión temporal (comprobar columnas antes de usar)
            $hasToken = $this->db->field_exists('token', 'tb_2fa_sesiones_temp');
            $hasTokenTemp = $this->db->field_exists('token_temp', 'tb_2fa_sesiones_temp');
            if ($hasToken && $hasTokenTemp) {
                $this->db->group_start();
                $this->db->where('token', $tokenTemp);
                $this->db->or_where('token_temp', $tokenTemp);
                $this->db->group_end();
                $this->db->delete('tb_2fa_sesiones_temp');
            } elseif ($hasToken) {
                $this->db->delete('tb_2fa_sesiones_temp', ['token' => $tokenTemp]);
            } elseif ($hasTokenTemp) {
                $this->db->delete('tb_2fa_sesiones_temp', ['token_temp' => $tokenTemp]);
            } else {
                // No hay columnas token en la tabla; nada que eliminar
            }

            // Registrar en auditoría
            $this->db->insert('tb_2fa_auditoria', [
                'idUsuario' => $idUsuario,
                'evento' => 'LOGIN_2FA_TOTP',
                'descripcion' => 'Login exitoso con código TOTP',
                'ip_address' => $this->input->ip_address(),
                'navegador' => substr($this->input->user_agent(), 0, 255)
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Login exitoso',
                'redirect' => base_url('Principal')
            ]);
            return;
        }

        // Validar código de backup
        $codigoBackup = $this->db->get_where('tb_2fa_backup_codes', [
            'idUsuario' => $idUsuario,
            'codigo_backup' => strtoupper($code),
            'usado' => 0
        ]);

        if ($codigoBackup->num_rows() > 0) {
            // Código de backup válido - Marcar como usado
            $this->db->update('tb_2fa_backup_codes', 
                ['usado' => 1, 'fecha_uso' => date('Y-m-d H:i:s')],
                ['idUsuario' => $idUsuario, 'codigo_backup' => strtoupper($code)]
            );

            // Obtener datos del usuario para la sesión
            $usuario = $this->db->get_where('tb_usuarios', ['id' => $idUsuario])->row();
            
            // Completar login
            $credenciales = [
                'idUser' => $usuario->id,
                'rol' => $usuario->idRol,
                '2fa_validado' => true
            ];
            $this->session->set_userdata($credenciales);
            
            $this->db->delete('tb_2fa_sesiones_temp', ['token' => $tokenTemp]);

            // Eliminar sesión temporal
            $this->db->delete('tb_2fa_sesiones_temp', ['token' => $tokenTemp]);

            // Registrar en auditoría
            $this->db->insert('tb_2fa_auditoria', [
                'idUsuario' => $idUsuario,
                'evento' => 'LOGIN_2FA_BACKUP_CODE',
                'descripcion' => 'Login exitoso con código de backup',
                'ip_address' => $this->input->ip_address(),
                'navegador' => substr($this->input->user_agent(), 0, 255)
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'Login exitoso (código de backup)',
                'redirect' => base_url('Principal')
            ]);
            return;
        }

        // Código inválido - Registrar intento fallido
        $existeIntento = $this->db->get_where('tb_2fa_intentos_fallidos', 
            ['idUsuario' => $idUsuario])->row();
        
        if ($existeIntento) {
            // Actualizar intento existente
            $this->db->update('tb_2fa_intentos_fallidos',
                [
                    'intentos' => $existeIntento->intentos + 1,
                    'fecha_ultimo_intento' => date('Y-m-d H:i:s')
                ],
                ['idUsuario' => $idUsuario]
            );
        } else {
            // Crear nuevo registro de intento
            $this->db->insert('tb_2fa_intentos_fallidos', [
                'idUsuario' => $idUsuario,
                'intentos' => 1
            ]);
        }

        // Registrar en auditoría
        $this->db->insert('tb_2fa_auditoria', [
            'idUsuario' => $idUsuario,
            'evento' => 'LOGIN_2FA_FALLIDO',
            'descripcion' => 'Intento fallido de validación 2FA',
            'ip_address' => $this->input->ip_address(),
            'navegador' => substr($this->input->user_agent(), 0, 255)
        ]);

        // Verificar si hay demasiados intentos (rate limiting)
        $intentosFallidos = $this->db->get_where('tb_2fa_intentos_fallidos',
            ['idUsuario' => $idUsuario])->row();

        if ($intentosFallidos && $intentosFallidos->intentos > 5) {
            // Bloquear la cuenta
            $this->db->update('tb_2fa_intentos_fallidos',
                [
                    'bloqueado' => 1,
                    'fecha_desbloqueo' => date('Y-m-d H:i:s', time() + 900) // 15 minutos
                ],
                ['idUsuario' => $idUsuario]
            );

            echo json_encode([
                'success' => false,
                'message' => 'Demasiados intentos fallidos. Intenta de nuevo en 15 minutos.'
            ]);
            return;
        }

        echo json_encode([
            'success' => false,
            'message' => 'Código incorrecto. Intenta de nuevo'
        ]);
    }

    /**
     * Ver códigos de backup del usuario
     */
    public function view_backup_codes()
    {
        if (!$this->session->userdata('idUsuario')) {
            redirect('login');
        }

        $idUsuario = $this->session->userdata('idUsuario');

        $codigos = $this->db->get_where('tb_2fa_backup_codes', 
            ['idUsuario' => $idUsuario]);

        $data['backup_codes'] = $codigos->result();

        $this->load->view('2fa/backup_codes', $data);
    }

    /**
     * Deshabilitar 2FA
     */
    public function disable()
    {
        if (!$this->session->userdata('idUsuario')) {
            redirect('login');
        }

        $idUsuario = $this->session->userdata('idUsuario');
        $password = $this->input->post('password');

        // Verificar contraseña del usuario
        $usuario = $this->db->get_where('tb_usuarios', ['id' => $idUsuario])->row();
        
        if (!password_verify($password, $usuario->clave)) {
            echo json_encode([
                'success' => false,
                'message' => 'Contraseña incorrecta'
            ]);
            return;
        }

        // Deshabilitar 2FA
        $this->db->update('tb_usuario_2fa_google',
            ['habilitado' => 0],
            ['idUsuario' => $idUsuario]
        );

        // Eliminar códigos de backup
        $this->db->delete('tb_2fa_backup_codes', ['idUsuario' => $idUsuario]);

        // Registrar en auditoría
        $this->db->insert('tb_2fa_auditoria', [
            'idUsuario' => $idUsuario,
            'tipo_validacion' => 'TOTP',
            'ip' => $this->input->ip_address(),
            'user_agent' => $this->input->user_agent(),
            'resultado' => 'EXITOSO'
        ]);

        echo json_encode([
            'success' => true,
            'message' => '2FA deshabilitado correctamente'
        ]);
    }
}
