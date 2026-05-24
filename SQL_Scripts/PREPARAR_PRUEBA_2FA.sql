-- ============================================================================
-- SCRIPT COMPLETO DE PREPARACIÓN PARA PRUEBA 2FA
-- ============================================================================
-- Ejecutar este script en PhpMyAdmin después de SETUP_2FA_GOOGLE_AUTHENTICATOR.sql
-- Limpiará datos anteriores e insertará nuevos datos de prueba
-- ============================================================================

-- ============================================================================
-- PASO 1: LIMPIAR DATOS ANTERIORES
-- ============================================================================

-- Limpiar sesiones temporales expiradas
DELETE FROM tb_2fa_sesiones_temp WHERE expiracion < NOW();

-- Limpiar intentos fallidos muy viejos (más de 1 hora)
DELETE FROM tb_2fa_intentos_fallidos WHERE timestamp < DATE_SUB(NOW(), INTERVAL 60 MINUTE);

-- Limpiar datos específicos del usuario de prueba (ID = 1)
DELETE FROM tb_2fa_sesiones_temp WHERE idUsuario = 1;
DELETE FROM tb_2fa_intentos_fallidos WHERE idUsuario = 1;
DELETE FROM tb_2fa_auditoria WHERE idUsuario = 1;
DELETE FROM tb_2fa_backup_codes WHERE idUsuario = 1;
DELETE FROM tb_usuario_2fa_google WHERE idUsuario = 1;

-- ============================================================================
-- PASO 2: VERIFICAR QUE USUARIO ID=1 EXISTE
-- ============================================================================

SELECT '✓ Información del Usuario ID=1:' as Verificacion;
SELECT id, username, nombre, idRol FROM tb_usuarios WHERE id = 1;

-- ============================================================================
-- PASO 3: INSERTAR CONFIGURACIÓN 2FA PARA USUARIO 1
-- ============================================================================

-- Crear configuración 2FA
-- Secreto: TESTING123SECRETKEY456TEST789AB (solo para prueba)
INSERT INTO tb_usuario_2fa_google (idUsuario, secret_totp, habilitado, primer_login_2fa)
VALUES (1, 'TESTING123SECRETKEY456TEST789AB', 1, 0);

SELECT '✓ Configuración 2FA insertada para usuario 1' as Resultado;

-- ============================================================================
-- PASO 4: GENERAR CÓDIGOS DE BACKUP (10 CÓDIGOS DE 8 CARACTERES)
-- ============================================================================

INSERT INTO tb_2fa_backup_codes (idUsuario, codigo, usado)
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

SELECT '✓ 10 códigos de backup (8 caracteres) insertados' as Resultado;

-- ============================================================================
-- PASO 5: VERIFICACIÓN COMPLETA
-- ============================================================================

SELECT '✓ ========== VERIFICACIÓN FINAL ==========' as Estado;

SELECT CONCAT('Códigos de backup para usuario 1: ', COUNT(*)) as Verificacion
FROM tb_2fa_backup_codes 
WHERE idUsuario = 1 AND usado = 0;

SELECT CONCAT('Primer código de backup: ', codigo, ' (', LENGTH(codigo), ' caracteres)') as Verificacion
FROM tb_2fa_backup_codes 
WHERE idUsuario = 1 
LIMIT 1;

-- ============================================================================
-- INFORMACIÓN PARA LA PRUEBA
-- ============================================================================

SELECT '🔐 INFORMACIÓN PARA PRUEBA 2FA:' as Info;

SELECT 'Usuario ID' as Parámetro, 1 as Valor
UNION ALL
SELECT 'Secreto TOTP', 'TESTING123SECRETKEY456TEST789AB'
UNION ALL
SELECT 'Códigos de Backup disponibles', COUNT(*) FROM tb_2fa_backup_codes WHERE idUsuario = 1
UNION ALL
SELECT 'Primer código para probar', 'ABC12345'
UNION ALL
SELECT 'Última fecha de prueba', NOW();

-- ============================================================================
-- INSTRUCCIONES DE PRUEBA
-- ============================================================================

/*
PASOS PARA PROBAR:

1. Abre en tu navegador: http://localhost/pventa2/login

2. Ingresa credenciales:
   - Usuario: admin (o el usuario ID=1)
   - Contraseña: (tu contraseña de BD)

3. Si todo está bien, verás la pantalla "Validar Identidad"

4. Elige una de estas opciones:
   
   OPCIÓN A - Código TOTP (6 dígitos):
   - Abre Google Authenticator / Microsoft Authenticator / Authy
   - Lee el código de 6 dígitos
   - Ingresa en la pestaña "Código TOTP"
   
   OPCIÓN B - Código de Backup (8 caracteres):
   - Usa uno de estos códigos: ABC12345, DEF67890, etc.
   - Ingresa en la pestaña "Código Backup"
   - NOTA: Cada código solo funciona UNA vez

5. Deberías acceder al sistema exitosamente

SOLUCIÓN DE PROBLEMAS:

- Si dice "Sesión expirada": Tienes 10 minutos para válida, intenta de nuevo
- Si dice "Código inválido": Verifica que lo escribiste correctamente
- Si dice "No tiene 2FA configurado": Revisa que se insertó en tb_usuario_2fa_google
- Si no se ve la pantalla de validación: Revisa que 2FA está habilitado para el usuario

*/

-- ============================================================================

SELECT '✅ PREPARACIÓN COMPLETADA - LISTO PARA PROBAR' as Estado;
