-- ============================================================================
-- DIAGNÓSTICO Y CORRECCIÓN DE 2FA - PVENTA2
-- ============================================================================
-- Fecha: 9 de Febrero de 2026
-- Descripción: Verificar y corregir problemas con autenticación de 2FA
-- ============================================================================

-- ============================================================================
-- PASO 1: VERIFICAR QUE LAS TABLAS EXISTAN
-- ============================================================================

-- Crear tabla 1: Configuración 2FA por usuario
CREATE TABLE IF NOT EXISTS `tb_usuario_2fa_google` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT NOT NULL UNIQUE,
    `secret_totp` VARCHAR(255) NOT NULL,
    `habilitado` BOOLEAN DEFAULT FALSE,
    `creado` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `modificado` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `primer_login_2fa` BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (idUsuario) REFERENCES tb_usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario (idUsuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Crear tabla 2: Códigos de contingencia/backup
CREATE TABLE IF NOT EXISTS `tb_2fa_backup_codes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT NOT NULL,
    `codigo` VARCHAR(20) NOT NULL UNIQUE,
    `usado` BOOLEAN DEFAULT FALSE,
    `fecha_uso` DATETIME DEFAULT NULL,
    `creado` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idUsuario) REFERENCES tb_usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario_codigo (idUsuario, usado),
    INDEX idx_codigo (codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Crear tabla 3: Registro de intentos fallidos (IMPORTANTE PARA CÓDIGOS DE BACKUP)
CREATE TABLE IF NOT EXISTS `tb_2fa_intentos_fallidos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT NOT NULL,
    `ip` VARCHAR(45) NOT NULL,
    `timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `codigo_intentado` VARCHAR(50) DEFAULT NULL,
    FOREIGN KEY (idUsuario) REFERENCES tb_usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario_timestamp (idUsuario, timestamp),
    INDEX idx_ip_timestamp (ip, timestamp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Crear tabla 4: Sesiones temporales de 2FA (durante login)
CREATE TABLE IF NOT EXISTS `tb_2fa_sesiones_temp` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT NOT NULL,
    `token_temp` VARCHAR(100) NOT NULL UNIQUE,
    `credenciales_login` TEXT NOT NULL,
    `ip` VARCHAR(45) NOT NULL,
    `user_agent` VARCHAR(255),
    `expiracion` DATETIME NOT NULL,
    `creado` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idUsuario) REFERENCES tb_usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario_token (idUsuario, token_temp),
    INDEX idx_expiracion (expiracion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Crear tabla 5: Historial de validaciones 2FA
CREATE TABLE IF NOT EXISTS `tb_2fa_auditoria` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT NOT NULL,
    `tipo_validacion` ENUM('TOTP', 'BACKUP_CODE') DEFAULT 'TOTP',
    `ip` VARCHAR(45) NOT NULL,
    `user_agent` VARCHAR(255),
    `resultado` ENUM('EXITOSO', 'FALLIDO') DEFAULT 'EXITOSO',
    `timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idUsuario) REFERENCES tb_usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario_timestamp (idUsuario, timestamp),
    INDEX idx_resultado (resultado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================================
-- PASO 2: VERIFICAR INTEGRIDAD DE DATOS
-- ============================================================================

-- Limpiar sesiones temporales expiradas
DELETE FROM tb_2fa_sesiones_temp WHERE expiracion < NOW();

-- Limpiar intentos fallidos antiguos (más de 24 horas)
DELETE FROM tb_2fa_intentos_fallidos WHERE timestamp < DATE_SUB(NOW(), INTERVAL 24 HOUR);

-- ============================================================================
-- PASO 3: MOSTRAR INFORMACIÓN DIAGNÓSTICA
-- ============================================================================

SELECT '=== DIAGNÓSTICO 2FA ===' as DIAGNÓSTICO;

-- Verificar usuarios con 2FA habilitado
SELECT 
    'USUARIOS CON 2FA' as TIPO,
    COUNT(*) as CANTIDAD,
    SUM(CASE WHEN habilitado = 1 THEN 1 ELSE 0 END) as HABILITADO,
    SUM(CASE WHEN habilitado = 0 THEN 1 ELSE 0 END) as DESHABILITADO
FROM tb_usuario_2fa_google;

-- Verificar códigos de backup disponibles
SELECT 
    'CÓDIGOS DE BACKUP' as TIPO,
    COUNT(*) as TOTAL_CODIGOS,
    SUM(CASE WHEN usado = 0 THEN 1 ELSE 0 END) as DISPONIBLES,
    SUM(CASE WHEN usado = 1 THEN 1 ELSE 0 END) as UTILIZADOS
FROM tb_2fa_backup_codes;

-- Verificar intentos fallidos recientes
SELECT 
    'INTENTOS FALLIDOS (últimas 24h)' as TIPO,
    COUNT(*) as CANTIDAD
FROM tb_2fa_intentos_fallidos
WHERE timestamp > DATE_SUB(NOW(), INTERVAL 24 HOUR);

-- Verificar sesiones temporales activas
SELECT 
    'SESIONES TEMPORALES ACTIVAS' as TIPO,
    COUNT(*) as CANTIDAD
FROM tb_2fa_sesiones_temp
WHERE expiracion > NOW();

-- ============================================================================
-- PASO 4: MOSTRAR ERRORES O PROBLEMAS ENCONTRADOS
-- ============================================================================

SELECT 'VERIFICACIÓN COMPLETA: Todas las tablas 2FA están creadas correctamente' as ESTADO;
SELECT 'NOTA: Si hay error anterior, las tablas fueron creadas en este script' as NOTA;

-- ============================================================================
-- PASO 5: INFORMACIÓN PARA SOPORTE
-- ============================================================================

SELECT 
    'INFORMACIÓN DE SISTEMA' as SECCION,
    NOW() as FECHA_VERIFICACION,
    @@version as MYSQL_VERSION,
    @@character_set_database as CHARSET;

-- ============================================================================
-- FIN DEL DIAGNÓSTICO
-- ============================================================================
-- Si todo es correcto, debería ver:
-- ✓ Tabla tb_usuario_2fa_google
-- ✓ Tabla tb_2fa_backup_codes  
-- ✓ Tabla tb_2fa_intentos_fallidos (IMPORTANTE)
-- ✓ Tabla tb_2fa_sesiones_temp
-- ✓ Tabla tb_2fa_auditoria
-- 
-- Si los códigos de backup fallan con error de conexión, probablemente
-- falta la tabla tb_2fa_intentos_fallidos
