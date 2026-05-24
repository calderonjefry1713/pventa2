<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	https://codeigniter.com/user_guide/general/hooks.html
|
*/

// =========================================================================
// HOOK DE SEGURIDAD 2FA
// Valida que usuarios con 2FA habilitado hayan completado la verificación
// Ejecuta en: post_controller_constructor (después de instanciar controlador)
// =========================================================================
$hook['post_controller_constructor'] = [
    [
        'class'    => 'Verify_2FA',
        'function' => 'validate_session',
        'filename' => 'Verify_2FA.php',
        'filepath' => 'hooks',
        'params'   => []
    ]
];

/* End of file hooks.php */
/* Location: ./application/config/hooks.php */
