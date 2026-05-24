-- ============================================================================
-- SCRIPT DE CONFIGURACIÓN 2FA CON GOOGLE AUTHENTICATOR - PVENTA2
-- ============================================================================
-- Fecha: 9 de Febrero de 2026
-- Descripción: Crear tablas necesarias para 2FA con Google Authenticator
-- ============================================================================

-- Tabla 1: Configuración 2FA por usuario
-- Almacena el secreto TOTP y códigos de backup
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

-- Tabla 2: Códigos de contingencia/backup (en caso de perder acceso a Google Authenticator)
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

-- Tabla 3: Registro de intentos fallidos de validación 2FA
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

-- Tabla 4: Sesiones temporales de 2FA (durante login)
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

-- Tabla 5: Historial de validaciones 2FA exitosas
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
-- VERIFICACIÓN
-- ============================================================================

-- Consultas de verificación (ejecutar después de crear tablas)
-- SELECT NAME FROM mysql.proc WHERE db='pventa' AND NAME LIKE '2fa%';
-- SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = 'pventa' AND TABLE_NAME LIKE 'tb_2fa%';

-- RESULTADO ESPERADO:
-- ✓ Tabla tb_usuario_2fa_google creada (secrets TOTP)
-- ✓ Tabla tb_2fa_backup_codes creada (códigos de emergencia)
-- ✓ Tabla tb_2fa_intentos_fallidos creada (rate limiting)
-- ✓ Tabla tb_2fa_sesiones_temp creada (sesiones temporales)
-- ✓ Tabla tb_2fa_auditoria creada (logs de 2FA)

-- ============================================================================
-- NOTAS IMPORTANTES
-- ============================================================================
-- 1. Los secretos TOTP se almacenan encriptados en la BD
-- 2. Los códigos de backup deben imprimirse/descargarse después de habilitar 2FA
-- 3. El rate limiting previene ataques de fuerza bruta
-- 4. Las sesiones temporales expiran en 5-10 minutos
-- 5. Se mantiene auditoría completa de intentos de validación
