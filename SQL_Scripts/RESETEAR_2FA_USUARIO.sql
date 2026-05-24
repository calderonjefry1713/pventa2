-- ============================================================================
-- RESETEAR 2FA PARA UN USUARIO ESPECÍFICO
-- ============================================================================
-- Usa este script si 2FA está dañado para UN usuario
-- Cambia el número 1 por el ID del usuario
-- ============================================================================

-- ANTES DE EJECUTAR:
-- 1. Reemplaza "1" por el ID real del usuario
-- 2. Ejecuta el script
-- 3. El usuario tendrá que habilitar 2FA nuevamente

-- ============================================================================
-- RESETEAR USUARIO ID = 1
-- ============================================================================

-- PASO 1: Obtener información del usuario
SELECT id, username, idRol FROM tb_usuarios WHERE id = 1;

-- PASO 2: Limpiar configuración 2FA del usuario
DELETE FROM tb_usuario_2fa_google WHERE idUsuario = 1;
DELETE FROM tb_2fa_backup_codes WHERE idUsuario = 1;
DELETE FROM tb_2fa_intentos_fallidos WHERE idUsuario = 1;
DELETE FROM tb_2fa_sesiones_temp WHERE idUsuario = 1;
DELETE FROM tb_2fa_auditoria WHERE idUsuario = 1;

-- PASO 3: Confirmar que fue limpiado
SELECT 'Usuario 1 - 2FA BORRADO COMPLETAMENTE' as ESTADO;
SELECT COUNT(*) as config_2fa FROM tb_usuario_2fa_google WHERE idUsuario = 1;
SELECT COUNT(*) as codigos_backup FROM tb_2fa_backup_codes WHERE idUsuario = 1;
SELECT COUNT(*) as intentos_fallidos FROM tb_2fa_intentos_fallidos WHERE idUsuario = 1;

-- ============================================================================
-- EL USUARIO AHORA PUEDE:
-- 1. Iniciar sesión normalmente sin 2FA
-- 2. Ir a Configuración > Habilitar 2FA nuevamente
-- 3. Escanear el nuevo código QR
-- ============================================================================

-- ============================================================================
-- PARA OTRO USUARIO, REEMPLAZA EN TODAS LAS LÍNEAS 1 POR SU ID
-- EJEMPLO: Para usuario 5
-- ============================================================================
/*
DELETE FROM tb_usuario_2fa_google WHERE idUsuario = 5;
DELETE FROM tb_2fa_backup_codes WHERE idUsuario = 5;
DELETE FROM tb_2fa_intentos_fallidos WHERE idUsuario = 5;
DELETE FROM tb_2fa_sesiones_temp WHERE idUsuario = 5;
DELETE FROM tb_2fa_auditoria WHERE idUsuario = 5;
*/

-- ============================================================================
-- SCRIPT AVANZADO: VER TODOS LOS USUARIOS CON 2FA
-- ============================================================================

SELECT 
    u.id,
    u.username,
    CASE WHEN g.id IS NOT NULL THEN 'SÍ' ELSE 'NO' END as tiene_2fa,
    CASE WHEN g.habilitado = 1 THEN 'HABILITADO' WHEN g.habilitado = 0  THEN 'DESHABILITADO' ELSE 'SIN CONFIGURAR' END as estado_2fa,
    (SELECT COUNT(*) FROM tb_2fa_backup_codes WHERE idUsuario = u.id AND usado = 0) as codigos_backup_disponibles
FROM tb_usuarios u
LEFT JOIN tb_usuario_2fa_google g ON u.id = g.idUsuario
WHERE u.id NOT IN (SELECT DISTINCT idUsuario FROM tb_usuarios WHERE username IN ('admin', 'system'))
ORDER BY u.id;

-- ============================================================================
-- SCRIPT: RESETEAR TODOS LOS 2FA (PELIGRO - USAR CON CUIDADO)
-- ============================================================================
/*
DELETE FROM tb_usuario_2fa_google;
DELETE FROM tb_2fa_backup_codes;
DELETE FROM tb_2fa_intentos_fallidos;
DELETE FROM tb_2fa_sesiones_temp;
DELETE FROM tb_2fa_auditoria;

SELECT 'TODOS LOS 2FA HAN SIDO ELIMINADOS' as ADVERTENCIA;
*/
