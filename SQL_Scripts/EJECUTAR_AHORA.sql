-- ═════════════════════════════════════════════════════════════════════════
-- 🔴 EJECUTA ESTO EN phpMyAdmin - VERSIÓN CORREGIDA
-- ═════════════════════════════════════════════════════════════════════════

-- 1. CREAR TABLAS SI NO EXISTEN (primero crearlas, luego limpiar)

CREATE TABLE IF NOT EXISTS `tb_usuario_2fa_google` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT NOT NULL UNIQUE,
    `secret_totp` VARCHAR(32) NOT NULL COMMENT 'Base32 secret para TOTP',
    `habilitado` TINYINT(1) DEFAULT 1,
    `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `primer_login_2fa` TINYINT(1) DEFAULT 0,
    FOREIGN KEY (`idUsuario`) REFERENCES `tb_usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tb_2fa_backup_codes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT NOT NULL,
    `codigo_backup` VARCHAR(8) NOT NULL,
    `usado` TINYINT(1) DEFAULT 0,
    `fecha_uso` TIMESTAMP NULL,
    `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`idUsuario`) REFERENCES `tb_usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tb_2fa_intentos_fallidos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT NOT NULL,
    `intentos` INT DEFAULT 1,
    `fecha_primer_intento` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `fecha_ultimo_intento` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `bloqueado` TINYINT(1) DEFAULT 0,
    `fecha_desbloqueo` TIMESTAMP NULL,
    FOREIGN KEY (`idUsuario`) REFERENCES `tb_usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tb_2fa_sesiones_temp` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `token` VARCHAR(64) UNIQUE NOT NULL,
    `idUsuario` INT NOT NULL,
    `codigo_confirmacion` VARCHAR(10),
    `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `fecha_expiracion` TIMESTAMP NULL,
    `navegador` VARCHAR(255),
    FOREIGN KEY (`idUsuario`) REFERENCES `tb_usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tb_2fa_auditoria` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT NOT NULL,
    `evento` VARCHAR(100) NOT NULL,
    `descripcion` TEXT,
    `ip_address` VARCHAR(45),
    `navegador` VARCHAR(255),
    `fecha_evento` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`idUsuario`) REFERENCES `tb_usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. LIMPIAR DATOS (ahora que la tabla existe)

DELETE FROM tb_usuario_2fa_google;
DELETE FROM tb_2fa_backup_codes;
DELETE FROM tb_2fa_intentos_fallidos;
DELETE FROM tb_2fa_sesiones_temp;
DELETE FROM tb_2fa_auditoria;

-- 3. VERIFICAR: Mostrar estado de las tablas

SELECT 
    'tb_usuario_2fa_google' as tabla, COUNT(*) as filas 
FROM tb_usuario_2fa_google
UNION ALL
SELECT 
    'tb_2fa_backup_codes', COUNT(*) 
FROM tb_2fa_backup_codes
UNION ALL
SELECT 
    'tb_2fa_intentos_fallidos', COUNT(*) 
FROM tb_2fa_intentos_fallidos
UNION ALL
SELECT 
    'tb_2fa_sesiones_temp', COUNT(*) 
FROM tb_2fa_sesiones_temp
UNION ALL
SELECT 
    'tb_2fa_auditoria', COUNT(*) 
FROM tb_2fa_auditoria;

-- 4. VERIFICAR: Usuarios de prueba

SELECT id, username, nombre FROM tb_usuarios LIMIT 5;

-- ═════════════════════════════════════════════════════════════════════════
-- ✅ SI VES ESTO SIN ERRORES, ESTÁ TODO HECHO
-- ═════════════════════════════════════════════════════════════════════════
