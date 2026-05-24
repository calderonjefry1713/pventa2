<?php
/**
 * Hook de Seguridad 2FA
 * Bloquea acceso a cualquier página si el usuario no ha validado 2FA
 * 
 * Archivo: application/hooks/Verify_2FA.php
 * Fecha: 9 de Febrero de 2026
 */

defined('BASEPATH') OR exit('No direct script access allowed');

class Verify_2FA
{
    private $CI;
    
    public function __construct()
    {
        $this->CI =& get_instance();
    }
    
    /**
     * Verificar que usuario tenga sesión COMPLETA (con 2FA validado)
     * Este hook se ejecuta en cada request
     */
    public function validate_session()
    {
        // Páginas que NO requieren sesión (públicas)
        $public_pages = [
            'login',
            'Login',
            'Login/index',
            'TwoFactorAuth/login_verify',
            'TwoFactorAuth/verify_login',
            'welcome',
            'login_verify'
        ];
        
        // Obtener controlador y acción actual
        $controller = $this->CI->router->class;
        $method = $this->CI->router->method;
        $current_page = $controller . '/' . $method;
        
        // Si es página pública, permitir acceso
        if (in_array($controller, ['Login', 'login'])) {
            return; // Permitir acceso a login
        }
        
        if (in_array($current_page, $public_pages)) {
            return; // Permitir acceso a páginas públicas
        }
        
        // AQUÍ EMPIEZA LA VALIDACIÓN DE SESIÓN COMPLETA
        $idUser = $this->CI->session->userdata('idUser');
        
        if (!$idUser) {
            // No hay sesión, redirigir a login
            redirect(base_url('Login'));
            return;
        }
        
        // REQUERIR 2FA PARA TODOS LOS USUARIOS
        // Si el usuario no tiene 2FA configurado, forzarlo a setup
        // Si tiene 2FA pero no validado, redirigir a login_verify
        $tiene_config_2fa = $this->CI->db->get_where('tb_usuario_2fa_google',
            ['idUsuario' => $idUser, 'habilitado' => 1])->num_rows() > 0;

        if (! $tiene_config_2fa) {
            // Usuario NO tiene 2FA configurado: obligarlo a configurar
            // Permitir acceso sólo a las rutas de TwoFactorAuth para completar el setup
            if ($controller === 'TwoFactorAuth') {
                return; // permitir acceder a setup/verify en TwoFactorAuth
            }
            // Redirigir a setup para que configure 2FA
            redirect(base_url('TwoFactorAuth/setup'));
            return;
        }

        // Si llegó aquí, el usuario tiene 2FA configurado. Verificar flag de sesión.
        $validado_2fa = $this->CI->session->userdata('2fa_validado');
        if (! $validado_2fa) {
            $this->CI->session->set_flashdata('error', 'Debes validar 2FA para continuar');
            if ($controller === 'TwoFactorAuth') {
                return; // permitir páginas de TwoFactorAuth
            }
            redirect(base_url('TwoFactorAuth/login_verify'));
            return;
        }
        
        // Sesión válida - Permitir acceso
    }
}
