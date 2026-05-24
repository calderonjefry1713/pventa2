<?php
/**
 * Generador de Contraseña para Superadmin
 * Este script genera la contraseña encriptada para el usuario superadmin (id=2)
 */

// Clave de encriptación (igual a la de config.php)
$mi_key = "CtrlP_Key";

// Función encriptar (igual a la del controlador Login.php)
function encriptar($string, $key) {
    $result = '';
    for ($i = 0; $i < strlen($string); $i++) {
        $char = substr($string, $i, 1);
        $keychar = substr($key, ($i % strlen($key)) - 1, 1);
        $char = chr(ord($char) + ord($keychar));
        $result .= $char;
    }
    return base64_encode($result);
}

// Nueva contraseña para superadmin
$nueva_contraseña = "SuperAdmin@2024";

// Generar valor encriptado
$pass_encriptada = encriptar($nueva_contraseña, $mi_key);

// Crear contenido del SQL
$sql_content = "-- ═════════════════════════════════════════════════════════════════════════
-- ACTUALIZAR CONTRASEÑA PARA SUPERADMIN
-- ═════════════════════════════════════════════════════════════════════════

-- Nueva contraseña: SuperAdmin@2024
-- Usuario: superadmin (id = 2)

UPDATE tb_usuarios
SET pass = '" . addslashes($pass_encriptada) . "'
WHERE id = 2;

-- Verificar que se actualizó
SELECT id, username, pass FROM tb_usuarios WHERE id = 2;

-- ═════════════════════════════════════════════════════════════════════════
-- ✅ INSTRUCCIONES:
-- ═════════════════════════════════════════════════════════════════════════
-- 1. Copia el SQL UPDATE de arriba
-- 2. Abre phpMyAdmin: http://localhost/phpmyadmin
-- 3. Selecciona BD: pventa
-- 4. Pestaña: SQL
-- 5. Pega el UPDATE
-- 6. Click: Ejecutar
-- 7. Verifica que se ejecutó correctamente
-- 8. Ahora puedes hacer login como superadmin con:
--    Usuario: superadmin
--    Contraseña: SuperAdmin@2024
-- ═════════════════════════════════════════════════════════════════════════
";

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador Contraseña Superadmin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            max-width: 700px;
            width: 100%;
            padding: 40px;
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #1565c0;
            line-height: 1.6;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
            font-size: 14px;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: monospace;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.5);
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-primary {
            background: #667eea;
            color: white;
        }
        .btn-primary:hover {
            background: #5568d3;
        }
        .btn-copy {
            background: #4caf50;
            color: white;
        }
        .btn-copy:hover {
            background: #45a049;
        }
        .output-section {
            margin-top: 30px;
            padding: 20px;
            background: #f5f5f5;
            border-radius: 4px;
            display: none;
        }
        .output-section.active {
            display: block;
        }
        .output-label {
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
            font-size: 13px;
            text-transform: uppercase;
        }
        .output-code {
            background: white;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
            overflow-x: auto;
            white-space: pre-wrap;
            word-wrap: break-word;
            max-height: 300px;
            overflow-y: auto;
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 12px;
            border-radius: 4px;
            color: #856404;
            margin-top: 15px;
            font-size: 13px;
            line-height: 1.6;
        }
        .success {
            background: #d4edda;
            border: 1px solid #28a745;
            padding: 12px;
            border-radius: 4px;
            color: #155724;
            margin-top: 15px;
            font-size: 13px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Generador Contraseña Superadmin</h1>
        <p class="subtitle">PVENTA2 - Gestión de Credenciales Segura</p>

        <div class="info-box">
            <strong>ℹ️ Información:</strong> Este generador crea el SQL necesario para actualizar la contraseña del usuario superadmin (id=2). La nueva contraseña es: <strong>SuperAdmin@2024</strong>
        </div>

        <form id="form-generator" onsubmit="generarSQL(event)">
            <div class="form-group">
                <label for="usuario">Usuario (Solo lectura):</label>
                <input type="text" id="usuario" value="superadmin" readonly style="background: #f0f0f0; cursor: not-allowed;">
            </div>

            <div class="form-group">
                <label for="id-usuario">ID Usuario (Solo lectura):</label>
                <input type="text" id="id-usuario" value="2" readonly style="background: #f0f0f0; cursor: not-allowed;">
            </div>

            <div class="form-group">
                <label for="nueva-contraseña">Nueva Contraseña (Solo lectura):</label>
                <input type="text" id="nueva-contraseña" value="SuperAdmin@2024" readonly style="background: #f0f0f0; cursor: not-allowed;">
            </div>

            <div class="form-group">
                <label for="pass-encriptada">Valor Encriptado (Para Base de Datos):</label>
                <input type="text" id="pass-encriptada" value="<?php echo htmlspecialchars($pass_encriptada); ?>" readonly style="background: #f0f0f0; cursor: not-allowed;">
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary">✓ Generar SQL</button>
                <button type="button" class="btn btn-copy" onclick="copiarSQL()">📋 Copiar SQL</button>
            </div>
        </form>

        <div class="output-section active" id="output-section">
            <div class="output-label">SQL a Ejecutar en phpMyAdmin:</div>
            <div class="output-code" id="output-code"><?php echo htmlspecialchars($sql_content); ?></div>

            <div class="warning">
                <strong>⚠️ Instrucciones:</strong><br>
                1. Selecciona y copia TODO el SQL de arriba<br>
                2. Abre phpMyAdmin → BD pventa → SQL<br>
                3. Pega el SQL y click en Ejecutar<br>
                4. La contraseña se actualizará automáticamente
            </div>

            <div class="success">
                <strong>✓ Credenciales de Acceso:</strong><br>
                Usuario: <strong>superadmin</strong><br>
                Contraseña: <strong>SuperAdmin@2024</strong><br>
                Será válido después de ejecutar el SQL en phpMyAdmin
            </div>
        </div>
    </div>

    <script>
        function generarSQL(e) {
            e.preventDefault();
            // SQL ya está generado en PHP y mostrado
            document.getElementById('output-section').classList.add('active');
        }

        function copiarSQL() {
            const codigo = document.getElementById('output-code');
            const text = codigo.innerText;
            
            navigator.clipboard.writeText(text).then(() => {
                alert('✓ SQL copiado al portapapeles');
            }).catch(err => {
                alert('Error al copiar: ' + err);
            });
        }
    </script>
</body>
</html>
