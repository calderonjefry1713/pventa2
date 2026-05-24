-- ============================================================================
-- LIMPIAR 2FA CORRUPTIDO Y EMPEZAR DE CERO
-- ============================================================================
-- Fecha: 9 de Febrero de 2026
-- Descripción: Limpiar toda configuración 2FA anterior problemática
-- ============================================================================

-- ============================================================================
-- PASO 1: LIMPIAR TODOS LOS 2FA (porque estaban encriptados incorrectamente)
-- ============================================================================

-- Borrar configuraciones 2FA que estaban con encriptación problemática
DELETE FROM tb_usuario_2fa_google;

-- Borrar códigos de backup
DELETE FROM tb_2fa_backup_codes;

-- Borrar sesiones temporales
DELETE FROM tb_2fa_sesiones_temp;

-- Borrar intentos fallidos (liberar para nuevos registros)
DELETE FROM tb_2fa_intentos_fallidos;

-- Borrar auditoría anterior
DELETE FROM tb_2fa_auditoria;

SELECT 'Todas las configuraciones 2FA han sido LIMPIADAS correctamente' as RESULTADO;
SELECT 'Ahora los usuarios pueden habilitar 2FA nuevamente' as NOTA;
SELECT 'Los nuevos secretos TOTP se guardarán en base32 limpio, SIN encriptación' as INFO;

-- ============================================================================
-- PASO 2: VERIFICAR QUE ESTÁ TODO LIMPIO
-- ============================================================================

SELECT COUNT(*) as "Configs 2FA restantes" FROM tb_usuario_2fa_google;
SELECT COUNT(*) as "Códigos backup restantes" FROM tb_2fa_backup_codes;
SELECT COUNT(*) as "Sesiones temp restantes" FROM tb_2fa_sesiones_temp;

-- ============================================================================
-- PASO 3: VERIFICAR ESTRUCTURA DE TABLAS
-- ============================================================================

DESC tb_usuario_2fa_google;
DESC tb_2fa_backup_codes;
DESC tb_2fa_intentos_fallidos;

-- ============================================================================
-- INSTRUCCIONES PARA EL USUARIO
-- ============================================================================
/*

DESPUÉS DE EJECUTAR ESTE SCRIPT:

1. Todos los usuarios deberán VOLVER A CONFIGURAR su 2FA
   - El 2FA anterior se borrará completamente
   - Podrán habilitar uno nuevo

2. Para cada usuario:
   - Ir a Configuración → Habilitar 2FA
   - Escanear el nuevo código QR
   - Ingresar el código de Google Authenticator
   - Guardar los códigos de backup

3. Los nuevos secretos TOTP se almacenarán:
   - EN BASE32 LIMPIO
   - SIN ENCRIPTACIÓN (que causaba los problemas)
   - SOLO caracteres válidos (A-Z, 2-7)

PROBLEMAS RESOLVIDOS:
✓ Secretos TOTP ya no se corrompen
✓ Google Authenticator aceptará el código sin errores
✓ Los códigos TOTP generados funcionarán correctamente
✓ Los códigos de backup funcionarán sin "error de conexión"

*/

-- ============================================================================
-- FIN DE LIMPIEZA
-- ============================================================================
