-- ═════════════════════════════════════════════════════════════════════════
-- DIAGNÓSTICO: VER QUÉ TABLAS DE 2FA EXISTEN
-- ═════════════════════════════════════════════════════════════════════════

-- 1. Ver todas las tablas de 2FA
SHOW TABLES LIKE 'tb_2fa%';
SHOW TABLES LIKE 'tb_usuario_2fa%';

-- 2. Si tb_2fa_backup_codes existe, ver su estructura
DESCRIBE tb_2fa_backup_codes;

-- 3. Si tb_usuario_2fa_google existe, ver su estructura
DESCRIBE tb_usuario_2fa_google;

-- 4. Si tb_2fa_intentos_fallidos existe, ver su estructura
DESCRIBE tb_2fa_intentos_fallidos;

-- 5. Si tb_2fa_sesiones_temp existe, ver su estructura
DESCRIBE tb_2fa_sesiones_temp;

-- 6. Si tb_2fa_auditoria existe, ver su estructura
DESCRIBE tb_2fa_auditoria;

-- ═════════════════════════════════════════════════════════════════════════
-- ✅ PASOS A SEGUIR:
-- ═════════════════════════════════════════════════════════════════════════
-- 1. Abre phpMyAdmin: http://localhost/phpmyadmin
-- 2. Selecciona BD: pventa
-- 3. Pestaña: SQL
-- 4. Copia ESTE CONTENIDO
-- 5. Click: Ejecutar
-- 6. Verás:
--    - Qué tablas de 2FA existen
--    - La estructura de cada una
-- 7. Comparte el resultado conmigo para saber qué está mal
-- ═════════════════════════════════════════════════════════════════════════
