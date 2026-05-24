<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    // if($this->session->userdata('rol')){
    //   redirect(base_url());
    // }
  }


  public function index()
  {
    $user = $this->input->post('usuario');
    // La funcion encriptar() sirve para encriptar la contraseña y despues de encriptar la compara para que las contraseñas cioncidan
    $pass = $this->encriptar($this->input->post('pass'));

    $isUser = $this->consultas->isUser($user, $pass);
    if($isUser=="1")
    {
      $idUser= $this->consultas->findIdUser($user, $pass);
      
      // ========== 2FA GOOGLE AUTHENTICATOR ==========
      // Verificar si usuario tiene 2FA habilitado
      $resultado_2fa = $this->db->get_where('tb_usuario_2fa_google', 
        ['idUsuario' => $idUser->id, 'habilitado' => 1]);
      
      if ($resultado_2fa->num_rows() > 0) {
        // Usuario tiene 2FA habilitado - Crear sesión temporal
        $tokenTemp = bin2hex(random_bytes(32));
        
        // Insertar sesión temporal (válida por 10 minutos)
        $this->db->insert('tb_2fa_sesiones_temp', [
          'idUsuario' => $idUser->id,
          'token' => $tokenTemp,
          'navegador' => substr($this->input->user_agent(), 0, 255),
          'fecha_expiracion' => date('Y-m-d H:i:s', time() + 600)
        ]);
        
        // Guardar token en sesión temporal (por seguridad)
        $this->session->set_userdata('temp_2fa_token', $tokenTemp);
        $this->session->set_userdata('2fa_usuario_id', $idUser->id);
        
        // Redirigir a página de validación 2FA
        redirect(base_url('TwoFactorAuth/login_verify'));
      }
      
      // ========== LOGIN NORMAL (SIN 2FA) ==========
      $data = array(
        'idUser' => $idUser->id,
        'rol' => $idUser->idRol,
        '2fa_validado' => true  // Usuario sin 2FA, considerar como validado
      );
      $this->session->set_userdata($data);
      redirect(base_url());
    }
    else{
      //$dataHeader['titulo']="Login";
      $data['error'] =$isUser;
      //$this->load->view('header',$dataHeader);
      $this->load->view('login',$data);
      $dataFooter=array(
        'scripts'=> ""
      );
      $this->load->view('footer',$dataFooter);
    }
  }


  // encriptar
  function encriptar($string) {
    $key=$this->config->item('mi_key');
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
