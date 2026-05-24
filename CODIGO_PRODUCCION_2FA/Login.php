<?php
/**
 * ARCHIVO: application/controllers/Login.php
 * VERSIÓN: 2.0 CON 2FA
 * FECHA: 4 de Febrero de 2026
 * 
 * ESTE ES EL CÓDIGO COMPLETO PARA REEMPLAZAR Login.php
 * Incluye:
 * - Autenticación con XOR encryption
 * - Rate limiting (prevenir fuerza bruta)
 * - 2FA (autenticación de dos factores)
 * - Logs de auditoría
 */

defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Consultas');
        $this->load->database();
    }

    /**
     * Página principal de login
     */
    public function index()
    {
        // PASO 1: Si ya hay sesión, ir a Principal
        $idUser = $this->session->userdata('idUser');
        if ($idUser) {
            redirect(base_url());
        }

        // PASO 2: Procesar POST (formulario de login)
        if ($this->input->post()) {
            $usuario = $this->input->post('usuario');
            $pass = $this->encriptar($this->input->post('pass'));

            // SEGURIDAD: Obtener IP del usuario
            $ip = $_SERVER['REMOTE_ADDR'];

            // PASO 3: Verificar intentos fallidos recientes (Rate Limiting)
            $sql = "SELECT COUNT(*) as count FROM tb_login_intentos 
                    WHERE usuario = ? AND timestamp > DATE_SUB(NOW(), INTERVAL 15 MINUTE)";
            $intentos = $this->db->query($sql, array($usuario))->row();

            if ($intentos->count > 5) {
                // Rate limiting: Demasiados intentos
                $data['error'] = 'Demasiados intentos de login. Intenta en 15 minutos.';
                $this->load->view('login', $data);

                // Registrar en auditoría
                $this->registrar_auditoria('login_fallido_rate_limit', $usuario, 'Bloqueado por rate limiting', 'DENEGADO');
                return;
            }

            // PASO 4: Validar usuario y contraseña
            $isUser = $this->consultas->isUser($usuario, $pass);

            if ($isUser == "1") {
                // ✅ USUARIO Y CONTRASEÑA CORRECTOS

                // Limpiar intentos fallidos
                $this->db->delete('tb_login_intentos', array('usuario' => $usuario));

                // Obtener datos del usuario
                $usuario_data = $this->consultas->findIdUser($usuario, $pass);
                $idUser = $usuario_data->id;

                // PASO 5: Verificar si tiene 2FA habilitado
                $sql = "SELECT habilitado, telefono, email_alternativo, metodo_preferido 
                        FROM tb_usuario_2fa WHERE idUsuario = ?";
                $resultado = $this->db->query($sql, array($idUser));

                if ($resultado->num_rows() > 0) {
                    $usuario_2fa = $resultado->row();

                    if ($usuario_2fa->habilitado) {
                        // 2FA HABILITADO: Generar y enviar token

                        // Generar token de 6 dígitos
                        $token = $this->generar_token_2fa(6);

                        // Guardar token en BD
                        $sql = "INSERT INTO tb_2fa_tokens (idUsuario, token, tipo, expiracion) 
                                VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 5 MINUTE))";
                        $this->db->query($sql, array($idUser, $token, $usuario_2fa->metodo_preferido));

                        // Enviar token por SMS o Email
                        if ($usuario_2fa->metodo_preferido == 'SMS') {
                            $this->enviar_token_sms($usuario_2fa->telefono, $token);
                        } else if ($usuario_2fa->metodo_preferido == 'EMAIL') {
                            $this->enviar_token_email($usuario_2fa->email_alternativo, $token);
                        }

                        // Crear sesión TEMPORAL (sin permisos aún)
                        $this->session->set_userdata('idUser_temporal', $idUser);
                        $this->session->set_userdata('esperando_2fa', true);
                        $this->session->set_userdata('username_temporal', $usuario);

                        // Registrar en auditoría
                        $this->registrar_auditoria('login_exitoso_token_enviado', $usuario, 'Token 2FA generado y enviado', 'EXITOSO');

                        // Redirigir a página de validación 2FA
                        redirect(base_url('Login/validar2fa'));

                    } else {
                        // 2FA no habilitado: Login normal
                        $this->crear_sesion_usuario($usuario_data);
                    }

                } else {
                    // Usuario sin 2FA configurado: Login normal
                    $this->crear_sesion_usuario($usuario_data);
                }

            } else {
                // ❌ USUARIO O CONTRASEÑA INCORRECTOS

                // Registrar intento fallido
                $this->db->insert('tb_login_intentos', array(
                    'usuario' => $usuario,
                    'ip' => $ip,
                    'timestamp' => date('Y-m-d H:i:s')
                ));

                // Registrar en auditoría
                $this->registrar_auditoria('login_fallido_credenciales', $usuario, 'Credenciales incorrectas', 'FALLIDO');

                // Mensaje de error genérico (para no revelar si user existe)
                $data['error'] = 'Usuario o contraseña incorrectos.';
                $this->load->view('login', $data);
            }

        } else {
            // PASO 6: GET request (mostrar formulario)
            $this->load->view('login');
        }
    }

    /**
     * Crear sesión de usuario autenticado
     */
    private function crear_sesion_usuario($usuario_data)
    {
        $data = array(
            'idUser' => $usuario_data->id,
            'rol' => $usuario_data->idRol,
            'username' => $usuario_data->username,
            '2fa_verified' => false
        );
        $this->session->set_userdata($data);

        // Actualizar última conexión
        $this->db->update('tb_usuarios', 
            array('ultima_conexion' => date('Y-m-d H:i:s')), 
            array('id' => $usuario_data->id)
        );

        // Registrar en auditoría
        $this->registrar_auditoria('login_exitoso', $usuario_data->username, 'Usuario autenticado', 'EXITOSO');

        redirect(base_url());
    }

    /**
     * Validar token 2FA
     */
    public function validar2fa()
    {
        if ($this->input->post()) {
            $token_ingresado = $this->input->post('token');
            $idUser = $this->session->userdata('idUser_temporal');

            // Validar que hay sesión temporal
            if (!$idUser) {
                redirect(base_url('Login'));
            }

            // PASO 1: Validar que token sea 6 dígitos
            if (!preg_match('/^[0-9]{6}$/', $token_ingresado)) {
                $data['error'] = 'Token debe ser 6 dígitos.';
                $this->load->view('login_2fa', $data);
                return;
            }

            // PASO 2: Buscar token en BD
            $sql = "SELECT * FROM tb_2fa_tokens 
                    WHERE idUsuario = ? 
                    AND token = ? 
                    AND expiracion > NOW() 
                    AND usado = FALSE
                    LIMIT 1";
            $resultado = $this->db->query($sql, array($idUser, $token_ingresado));

            if ($resultado->num_rows() > 0) {
                // ✅ TOKEN VÁLIDO

                // Marcar token como usado
                $this->db->update('tb_2fa_tokens', 
                    array('usado' => TRUE), 
                    array('idUsuario' => $idUser, 'token' => $token_ingresado)
                );

                // Obtener datos del usuario
                $usuario_data = $this->consultas->getUser($idUser);

                // Crear sesión COMPLETA (con permisos)
                $data = array(
                    'idUser' => $usuario_data->id,
                    'rol' => $usuario_data->idRol,
                    'username' => $usuario_data->username,
                    '2fa_verified' => true
                );
                $this->session->set_userdata($data);

                // Actualizar última conexión
                $this->db->update('tb_usuarios', 
                    array('ultima_conexion' => date('Y-m-d H:i:s')), 
                    array('id' => $idUser)
                );

                // Limpiar variables temporales
                $this->session->unset_userdata('idUser_temporal');
                $this->session->unset_userdata('esperando_2fa');
                $this->session->unset_userdata('username_temporal');

                // Registrar en auditoría
                $this->registrar_auditoria('2fa_validado_exitoso', $usuario_data->username, 'Token 2FA validado correctamente', 'EXITOSO');

                redirect(base_url());

            } else {
                // ❌ TOKEN INVÁLIDO

                // Incrementar contador de intentos fallidos
                $sql = "UPDATE tb_2fa_tokens SET intentos_fallidos = intentos_fallidos + 1 
                        WHERE idUsuario = ? AND expiracion > NOW()";
                $this->db->query($sql, array($idUser));

                // Verificar si hay muchos intentos fallidos
                $sql = "SELECT SUM(intentos_fallidos) as total FROM tb_2fa_tokens 
                        WHERE idUsuario = ? AND expiracion > NOW()";
                $intentos = $this->db->query($sql, array($idUser))->row();

                if ($intentos && $intentos->total > 3) {
                    // Demasiados intentos, destruir sesión temporal
                    $this->session->sess_destroy();
                    redirect(base_url('Login'));
                }

                // Mostrar error
                $data['error'] = 'Token inválido. Intenta de nuevo.';
                $this->load->view('login_2fa', $data);

                // Registrar en auditoría
                $username = $this->session->userdata('username_temporal');
                $this->registrar_auditoria('2fa_validado_fallido', $username, 'Token 2FA inválido', 'FALLIDO');
            }

        } else {
            // GET request: mostrar formulario si hay sesión temporal
            $idUser = $this->session->userdata('idUser_temporal');
            if (!$idUser) {
                redirect(base_url('Login'));
            }
            $this->load->view('login_2fa');
        }
    }

    /**
     * Reenviar token 2FA
     */
    public function reenviar2fa()
    {
        $idUser = $this->session->userdata('idUser_temporal');
        
        if (!$idUser) {
            redirect(base_url('Login'));
        }

        // Generar nuevo token
        $token = $this->generar_token_2fa(6);

        // Guardar en BD
        $sql = "INSERT INTO tb_2fa_tokens (idUsuario, token, expiracion) 
                VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 5 MINUTE))";
        $this->db->query($sql, array($idUser, $token));

        // Obtener datos del usuario
        $sql = "SELECT telefono, email_alternativo, metodo_preferido FROM tb_usuario_2fa WHERE idUsuario = ?";
        $usuario_2fa = $this->db->query($sql, array($idUser))->row();

        // Enviar token
        if ($usuario_2fa->metodo_preferido == 'SMS') {
            $this->enviar_token_sms($usuario_2fa->telefono, $token);
        } else {
            $this->enviar_token_email($usuario_2fa->email_alternativo, $token);
        }

        // Redirigir a formulario con mensaje
        $data['mensaje_exito'] = 'Código reenviado. Revisa tu ' . 
                                ($usuario_2fa->metodo_preferido == 'SMS' ? 'SMS' : 'Email');
        $this->load->view('login_2fa', $data);
    }

    /**
     * Logout - Destruir sesión
     */
    public function logout()
    {
        $username = $this->session->userdata('username');
        
        // Registrar en auditoría
        $this->registrar_auditoria('logout', $username, 'Usuario cerró sesión', 'EXITOSO');
        
        // Destruir sesión
        $this->session->sess_destroy();
        
        redirect(base_url('Login'));
    }

    /**
     * Generar token aleatorio de N dígitos
     */
    private function generar_token_2fa($length = 6)
    {
        $token = '';
        for ($i = 0; $i < $length; $i++) {
            $token .= mt_rand(0, 9);
        }
        return $token;
    }

    /**
     * Enviar token por SMS (simulación para desarrollo)
     */
    private function enviar_token_sms($telefono, $token)
    {
        // TODO: En producción, integrar con servicio SMS real
        // $this->load->library('Twilio');
        // $this->twilio->send($telefono, "Tu código PVENTA2 es: $token");
        
        // Para desarrollo: loguear en error_log
        error_log("SMS enviado a $telefono: Tu código PVENTA2 es: $token. Válido por 5 minutos.");
    }

    /**
     * Enviar token por Email (simulación para desarrollo)
     */
    private function enviar_token_email($email, $token)
    {
        // TODO: En producción, integrar con SMTP real
        // $this->load->library('email');
        // $this->email->to($email);
        // $this->email->subject('Código 2FA PVENTA2');
        // $this->email->message("Tu código es: $token. Válido por 5 minutos.");
        // $this->email->send();
        
        // Para desarrollo: loguear en error_log
        error_log("Email enviado a $email: Tu código PVENTA2 es: $token. Válido por 5 minutos.");
    }

    /**
     * Registrar acción en auditoría
     */
    private function registrar_auditoria($accion, $usuario, $detalles = '', $resultado = 'EXITOSO')
    {
        $idUser = $this->session->userdata('idUser') ?: null;
        
        $this->db->insert('tb_logs_auditoria', array(
            'idUsuario' => $idUser,
            'accion' => $accion,
            'recurso' => $usuario,
            'detalles' => $detalles,
            'ip' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT'],
            'resultado' => $resultado,
            'timestamp' => date('Y-m-d H:i:s')
        ));
    }

    /**
     * Encriptar contraseña (XOR + Base64)
     * NOTA: Mantener IGUAL a la versión anterior
     */
    function encriptar($string)
    {
        $key = $this->config->item('mi_key');
        $result = '';
        
        for($i=0; $i<strlen($string); $i++) {
            $char = substr($string, $i, 1);
            $keychar = substr($key, ($i % strlen($key))-1, 1);
            $char = chr(ord($char)+ord($keychar));
            $result.=$char;
        }
        
        return base64_encode($result);
    }
}
