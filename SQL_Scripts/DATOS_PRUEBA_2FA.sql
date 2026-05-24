-- ============================================================================
-- SCRIPT DE PRUEBA - DATOS DE EJEMPLO 2FA
-- ============================================================================
-- Ejecutar en PhpMyAdmin después de SETUP_2FA_GOOGLE_AUTHENTICATOR.sql
-- Para probar el sistema con usuario de ejemplo
-- ============================================================================

-- USUARIO DE PRUEBA: ID = 1 con 2FA HABILITADO
-- Contraseña: debe ser la misma del usuario 1 en tu BD

-- ============================================================================
-- OPCIÓN 1: Si NO tienes usuario con ID 1
-- ============================================================================

-- Crear usuario de prueba (si no existe)
-- INSERT INTO tb_usuarios (id, username, pass, nombre, email, idRol, idSucursal, estado, clave)
-- VALUES (999, 'testuser', 'testpass_encrypted', 'Usuario Prueba', 'test@prueba.com', 1, 1, 1, 'abc123');

-- ============================================================================
-- OPCIÓN 2: Habilitar 2FA PARA USUARIO EXISTENTE (ID = 1)
-- ============================================================================

-- Insertar configuración 2FA para usuario 1
-- Este secreto es SOLO para prueba - en producción se genera mediante QR
INSERT IGNORE INTO tb_usuario_2fa_google (idUsuario, secret_totp, habilitado, primer_login_2fa)
VALUES (1, 'TESTING123SECRETKEY456TEST789AB', 1, 0);

-- ============================================================================
-- Generar 10 códigos de backup para el usuario 1 (8 caracteres cada uno)
-- ============================================================================

INSERT IGNORE INTO tb_2fa_backup_codes (idUsuario, codigo, usado)
VALUES 
(1, 'ABC12345', 0),
(1, 'DEF67890', 0),
(1, 'GHI11111', 0),
(1, 'JKL22222', 0),
(1, 'MNO33333', 0),
(1, 'PQR44444', 0),
(1, 'STU55555', 0),
(1, 'VWX66666', 0),
(1, 'YZA77777', 0),
(1, 'BCD88888', 0);

-- ============================================================================
-- VERIFICACIÓN
-- ============================================================================

SELECT '✓ Verificación de configuración 2FA:' as 'Estado';

SELECT * FROM tb_usuario_2fa_google WHERE idUsuario = 1;

SELECT COUNT(*) as 'Códigos Backup Disponibles' FROM tb_2fa_backup_codes 
WHERE idUsuario = 1 AND usado = 0;

SELECT COUNT(*) as 'Tablas Creadas' FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = 'pventa' AND TABLE_NAME LIKE 'tb_2fa%';

-- ============================================================================
-- RESULTADO ESPERADO:
-- ✓ tb_usuario_2fa_google contiene fila con idUsuario = 1
-- ✓ 10 códigos de backup creados y disponibles
-- ✓ 5 tablas 2FA existen en base de datos
-- ============================================================================
