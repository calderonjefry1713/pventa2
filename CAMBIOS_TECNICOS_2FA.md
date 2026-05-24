# CAMBIOS TÉCNICOS DETALLADOS - 2FA PVENTA2

## ARCHIVO: application/config/config.php

### CAMBIOS REQUERIDOS:
```php
// Línea 1: Verificar que hooks estén habilitados
$config['enable_hooks'] = TRUE;

// Línea ~33: Verificar que la clave de encriptación esté definida  
$config['mi_key'] = "CtrlP_Key";
```

### PROPÓSITO:
- `enable_hooks`: Activar el hook Verify_2FA.php para validación en cada request
- `mi_key`: Clave XOR para encriptación de contraseñas (debe coincidir con Login.php)

---

## ARCHIVO: application/controllers/Login.php - MODIFICADO

### SECCIÓN QUE CAMBIÓ (después de validación de credenciales):
```php
// Obtener id_usuario después de validar credenciales
$idUsuario = $this->consultas->getUsuarioIdByName($data['usuario']);

// Verificar si usuario tiene 2FA habilitado
$this->db->from('tb_usuario_2fa_google');
$this->db->where('id_usuario', $idUsuario);
$this->db->where('habilitado', 1);
$query = $this->db->get();

if ($query->num_rows() > 0) {
    // Usuario tiene 2FA: crear sesión temporal
    $token = bin2hex(random_bytes(16));
    $this->db->insert('tb_2fa_sesiones_temp', [
        'idUsuario' => $idUsuario,
        'token' => $token,
        'navegador' => $this->input->user_agent(),
        'fecha_expiracion' => date('Y-m-d H:i:s', strtotime('+10 minutes'))
    ]);
    
    $this->session->set_userdata('temp_2fa_token', $token);
    $this->session->set_userdata('2fa_usuario_id', $idUsuario);
    redirect('TwoFactorAuth/login_verify');
} else {
    // Sin 2FA: acceso directo
    $this->session->set_userdata('2fa_validado', true);
    redirect('Principal');
}
```

### CAMBIOS PRINCIPALES:
1. Verificación de 2FA en tb_usuario_2fa_google
2. Generación de token temporal (16 bytes hex)
3. Inserción en tb_2fa_sesiones_temp
4. Redirección condicional

---

## ARCHIVO: application/controllers/TwoFactorAuth.php - CREADO NUEVO

### PUNTOS CLAVE:

#### 1. Cargar GoogleAuthenticator en __construct()
```php
public function __construct() {
    parent::__construct();
    $this->load->library('GoogleAuthenticator');
}
```

#### 2. login_verify() - Mostrar formulario
```php
$token = $this->session->userdata('temp_2fa_token');
$idUsuario = $this->session->userdata('2fa_usuario_id');

// Validar que el token existe y no está expirado
$this->db->from('tb_2fa_sesiones_temp')->where('token', $token)->where('idUsuario', $idUsuario);
// ... cargar view 2fa/login_verify.php
```

#### 3. verify_login() - AJAX endpoint
```php
$token = $this->input->post('token');
$codigo = $this->input->post('codigo');
$idUsuario = $this->session->userdata('2fa_usuario_id');

// Obtener secret
$this->db->select('secret_key')->from('tb_usuario_2fa_google')->where('id_usuario', $idUsuario);
$secreto = $this->db->get()->row()->secret_key;

// Opción A: Validar TOTP (6 dígitos)
if ($this->GoogleAuthenticator->verifyCode($secreto, $codigo)) {
    // Éxito
    $this->session->set_userdata('2fa_validado', true);
    $this->db->delete('tb_2fa_sesiones_temp', ['token' => $token]);
    return json_encode(['success' => true, 'mensaje' => 'Verificado']);
}

// Opción B: Validar backup code (8 caracteres)
$this->db->from('tb_2fa_backup_codes');
$this->db->where('id_usuario', $idUsuario);
$this->db->where('codigo', strtoupper($codigo));
$this->db->where('usado', 0);
if ($this->db->get()->num_rows() > 0) {
    $this->db->update('tb_2fa_backup_codes', ['usado' => 1, 'fecha_uso' => date('Y-m-d H:i:s')], ['codigo' => $codigo]);
    // Éxito
    return json_encode(['success' => true, 'mensaje' => 'Código backup validado']);
}

// Error
return json_encode(['success' => false, 'error' => 'Código inválido']);
```

---

## ARCHIVO: application/hooks/Verify_2FA.php - CREADO NUEVO

### LÓGICA PRINCIPAL:
```php
public function check_2fa() {
    // Rutas públicas (no requieren 2FA)
    $public_routes = ['Login', 'TwoFactorAuth'];
    $current_controller = $this->router->class;
    
    // Si es ruta pública → permitir
    if (in_array($current_controller, $public_routes)) {
        return;
    }
    
    // Si NO está logueado → redirect a Login
    $idUsuario = $this->session->userdata('id_usuario');
    if (!$idUsuario) {
        redirect('Login');
    }
    
    // VERIFICAR: ¿Usuario tiene 2FA configurado?
    $this->db->from('tb_usuario_2fa_google')->where('id_usuario', $idUsuario);
    $tiene_config = $this->db->get()->num_rows() > 0;
    
    if (!$tiene_config) {
        // NO tiene 2FA → enviar a setup
        redirect('TwoFactorAuth/setup');
    }
    
    // VERIFICAR: ¿2FA está validado?
    $esta_validado = $this->session->userdata('2fa_validado');
    
    if (!$esta_validado) {
        // NO está validado → enviar a verificación
        redirect('TwoFactorAuth/login_verify');
    }
    
    // TODO OK → acceso permitido
}
```

### INTEGRACIÓN EN config.php:
```php
$hook['post_controller_constructor'] = array(
    'class' => 'Verify_2FA',
    'function' => 'check_2fa',
    'filename' => 'Verify_2FA.php',
    'filepath' => 'hooks'
);
```

---

## ARCHIVO: application/views/2fa/login_verify.php - CREADO NUEVO

### CAMBIOS CLAVES:

```javascript
// Variable correcta (era $token_temp)
let tokenTemp = '<?php echo htmlspecialchars($token); ?>';

// AJAX POST correcto
$.ajax({
    url: '<?php echo base_url("TwoFactorAuth/verify_login"); ?>',
    type: 'POST',
    dataType: 'json',
    data: {
        token: tokenTemp,      // ← Debe coincidir con Login.php
        codigo: codigo        // POST param correcto
    },
    success: function(response) {
        if (response.success) {
            // Redirige a Principal
            window.location.href = '<?php echo base_url("Principal"); ?>';
        }
    }
});
```

---

## ARCHIVO: application/libraries/GoogleAuthenticator.php - CREADO NUEVO

### FUNCIONES CLAVE:

#### 1. base32Decode()
```php
private function base32Decode($input) {
    $alphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ234567";
    // Convierte de base32 a binary
}
```
**Nota:** Validar que SOLO usa A-Z y 2-7 (SIN 0,1,8,9)

#### 2. verifyCode()
```php
public function verifyCode($secret, $code, $discrepancy = 1) {
    // HMAC-SHA1 con tiempo actual
    // Tolerancia: ±$discrepancy * 30 segundos
    // Retorna bool
}
```
**Parámetro:** `$discrepancy = 1` permite ventana de ±30 segundos (estándar)

#### 3. generateSecret()
```php
public function generateSecret($length = 32) {
    // Genera string aleatorio en base32
    // Retorna solo A-Z, 2-7
}
```

#### 4. getQRCodeGoogleUrl()
```php
public function getQRCodeGoogleUrl($name, $secret, $issuer = "PVenta2") {
    // Genera URL para Google Charts API
    // Format: otpauth://totp/issuer:name?secret=XXXXX&issuer=XXXXX
}
```

---

## BASE DE DATOS - SCHEMA CORRECTO

### Tabla: tb_usuario_2fa_google
```sql
CREATE TABLE tb_usuario_2fa_google (
    id_usuario INT PRIMARY KEY,
    secret_key VARCHAR(32) UNIQUE NOT NULL,
    habilitado TINYINT DEFAULT 1,
    fecha_activacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES tb_usuarios(id)
);
```

### Tabla: tb_2fa_backup_codes
```sql
CREATE TABLE tb_2fa_backup_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    codigo VARCHAR(8) UNIQUE NOT NULL,
    usado TINYINT DEFAULT 0,
    fecha_uso DATETIME NULL,
    FOREIGN KEY (id_usuario) REFERENCES tb_usuarios(id)
);
```

### Tabla: tb_2fa_sesiones_temp
```sql
CREATE TABLE tb_2fa_sesiones_temp (
    token VARCHAR(64) PRIMARY KEY,
    idUsuario INT NOT NULL,
    navegador VARCHAR(255),
    fecha_expiracion DATETIME NOT NULL,
    FOREIGN KEY (idUsuario) REFERENCES tb_usuarios(id)
);
```

---

## PUNTOS CRÍTICOS A REVISAR

1. **Clave de encriptación coincide:**
   - config.php: $config['mi_key'] = "CtrlP_Key"
   - Login.php: Usa función encriptar() con esta clave
   - generar_contraseña_superadmin.php: Usa la misma clave

2. **Base32 válido (SOLO A-Z, 2-7):**
   - NO: 0, 1, 8, 9
   - Ejemplo válido: JBSWY3DPEBLW64TMMQQ7CYVY57A63X3V
   - Ejemplo inválido: TESTING123SECRETKEY456TEST789AB

3. **Nombres de columnas coinciden:**
   - token (no token_temp) en tb_2fa_sesiones_temp
   - codigo_backup (no codigo) en tb_2fa_backup_codes
   - secret_key (no secret) en tb_usuario_2fa_google

4. **Session variables correctas:**
   - temp_2fa_token → almacena token
   - 2fa_usuario_id → almacena id del usuario
   - 2fa_validado → flag de validación (true/false)

5. **URLs correctas:**
   - TwoFactorAuth/login_verify → muestra formulario
   - TwoFactorAuth/verify_login → AJAX endpoint (POST)
   - TwoFactorAuth/setup → configuración inicial (opcional)

---

## VALIDACIÓN POST-DESPLIEGUE

```bash
# 1. Verificar hooks activados
cat application/config/config.php | grep enable_hooks

# 2. Verificar clave
cat application/config/config.php | grep mi_key

# 3. Verificar tablas
mysql -u root pventa -e "SHOW TABLES LIKE 'tb_2fa%'; SHOW TABLES LIKE 'tb_usuario_2fa%';"

# 4. Verificar secret admin
mysql -u root pventa -e "SELECT id_usuario, secret_key, habilitado FROM tb_usuario_2fa_google;"

# 5. Acceder a generar_qr_debug.php
# http://localhost:8080/pventa2/generar_qr_debug.php
```

---

## MIGRACIÓN DESDE VERSIÓN ANTERIOR

Si hay un deployment anterior:

1. **Backup de data:**
   ```sql
   CREATE TABLE tb_usuarios_backup AS SELECT * FROM tb_usuarios;
   ```

2. **Ejecutar recreación:**
   ```bash
   mysql -u root pventa < SQL_Scripts/RECREAR_TABLAS_2FA.sql
   ```

3. **Verificar integridad:**
   ```bash
   # Las tablas 2FA deben estar vacías
   mysql -u root pventa -e "SELECT COUNT(*) FROM tb_usuario_2fa_google;"
   ```

4. **Setup admin:**
   ```bash
   # Ejecutar setup para admin (id=1)
   mysql -u root pventa < SQL_Scripts/SETUP_2FA_GOOGLE_AUTHENTICATOR.sql
   ```

---

## ERRORES COMUNES Y SOLUCIONES

| Error | Causa | Solución |
|-------|-------|----------|
| "Unknown column 'token_temp'" | Schema mismatch | Usar 'token' en lugar de 'token_temp' |
| "QR code not scanned" | Base32 inválido | Usar JBSWY3DPEBLW64TMMQQ7CYVY57A63X3V |
| "Header already sent" | Output antes de redirect | Verificar no hay echo antes de redirect() |
| "session not starting" | enable_hooks no activado | Poner $config['enable_hooks'] = TRUE |
| "Unknown user 2fa_usuario_id" | Session no creada | Verificar Login.php set_userdata |
| "AJAX returns empty" | Content-type no JSON | Header('Content-Type: application/json') en verify_login() |

