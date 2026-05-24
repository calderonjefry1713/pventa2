<?php
/**
 * Controlador Perfil
 * Maneja opciones de perfil, seguridad y configuración de usuario
 * 
 * Archivo: application/controllers/Perfil.php
 * Fecha: 9 de Febrero de 2026
 */

defined('BASEPATH') OR exit('No direct script access allowed');

class Perfil extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Consultas');
        
        // Verificar que usuario esté logueado
        if (!$this->session->userdata('idUser')) {
            redirect('Login');
        }
    }

    /**
     * Página principal de perfil
     */
    public function index()
    {
        $this->seguridad();
    }

    /**
     * Página de seguridad - Gestión de 2FA
     */
    public function seguridad()
    {
        $idUsuario = $this->session->userdata('idUser');
        
        // Verificar si usuario tiene 2FA habilitado
        $tiene_2fa = $this->consultas->tiene2FA($idUsuario);
        
        // Cargar vistas
        $data['titulo'] = 'Seguridad';
        $data['tiene_2fa'] = $tiene_2fa;
        
        $this->load->view('header', $data);
        $this->load->view('perfil_seguridad', $data);
        $this->load->view('footer');
    }
}
