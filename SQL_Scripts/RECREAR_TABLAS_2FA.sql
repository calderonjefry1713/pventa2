-- ═════════════════════════════════════════════════════════════════════════
-- 🔴 RECREAR TODAS LAS TABLAS 2FA DESDE CERO
-- ═════════════════════════════════════════════════════════════════════════

-- 1. ELIMINAR TABLAS ANTIGUAS (si existen)
DROP TABLE IF EXISTS tb_2fa_auditoria;
DROP TABLE IF EXISTS tb_2fa_intentos_fallidos;
DROP TABLE IF EXISTS tb_2fa_sesiones_temp;
DROP TABLE IF EXISTS tb_2fa_backup_codes;
DROP TABLE IF EXISTS tb_usuario_2fa_google;

-- 2. CREAR TABLAS NUEVAS LIMPIAS

CREATE TABLE `tb_usuario_2fa_google` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT NOT NULL UNIQUE,
    `secret_totp` VARCHAR(32) NOT NULL COMMENT 'Base32 secret para TOTP',
    `habilitado` TINYINT(1) DEFAULT 1,
    `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `primer_login_2fa` TINYINT(1) DEFAULT 0,
    FOREIGN KEY (`idUsuario`) REFERENCES `tb_usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tb_2fa_backup_codes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT NOT NULL,
    `codigo_backup` VARCHAR(8) NOT NULL,
    `usado` TINYINT(1) DEFAULT 0,
    `fecha_uso` TIMESTAMP NULL,
    `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`idUsuario`) REFERENCES `tb_usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tb_2fa_intentos_fallidos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT NOT NULL,
    `intentos` INT DEFAULT 1,
    `fecha_primer_intento` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `fecha_ultimo_intento` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `bloqueado` TINYINT(1) DEFAULT 0,
    `fecha_desbloqueo` TIMESTAMP NULL,
    FOREIGN KEY (`idUsuario`) REFERENCES `tb_usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tb_2fa_sesiones_temp` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `token` VARCHAR(64) UNIQUE NOT NULL,
    `idUsuario` INT NOT NULL,
    `codigo_confirmacion` VARCHAR(10),
    `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `fecha_expiracion` TIMESTAMP NULL,
    `navegador` VARCHAR(255),
    FOREIGN KEY (`idUsuario`) REFERENCES `tb_usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tb_2fa_auditoria` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT NOT NULL,
    `evento` VARCHAR(100) NOT NULL,
    `descripcion` TEXT,
    `ip_address` VARCHAR(45),
    `navegador` VARCHAR(255),
    `fecha_evento` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`idUsuario`) REFERENCES `tb_usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. INSERTAR 2FA PARA ADMIN
INSERT INTO tb_usuario_2fa_google (idUsuario, secret_totp, habilitado, primer_login_2fa)
VALUES (1, 'JBSWY3DPEBLW64TMMQQ7CYVY57A63X3V', 1, 0);

-- 4. INSERTAR CÓDIGOS DE BACKUP PARA ADMIN
INSERT INTO tb_2fa_backup_codes (idUsuario, codigo_backup)
VALUES
    (1, 'ABC12345'),
    (1, 'DEF67890'),
    (1, 'GHI11111'),
    (1, 'JKL22222'),
    (1, 'MNO33333'),
    (1, 'PQR44444'),
    (1, 'STU55555'),
    (1, 'VWX66666'),
    (1, 'YZA77777'),
    (1, 'BCD88888');

-- 5. VERIFICAR QUE TODO ESTÁ BIEN
SELECT 'tb_usuario_2fa_google' as tabla, COUNT(*) as filas FROM tb_usuario_2fa_google
UNION ALL
SELECT 'tb_2fa_backup_codes', COUNT(*) FROM tb_2fa_backup_codes
UNION ALL
SELECT 'tb_2fa_intentos_fallidos', COUNT(*) FROM tb_2fa_intentos_fallidos
UNION ALL
SELECT 'tb_2fa_sesiones_temp', COUNT(*) FROM tb_2fa_sesiones_temp
UNION ALL
SELECT 'tb_2fa_auditoria', COUNT(*) FROM tb_2fa_auditoria;

-- Ver la configuración 2FA del admin
SELECT * FROM tb_usuario_2fa_google WHERE idUsuario = 1;

-- Ver códigos de backup
SELECT id, codigo_backup, usado FROM tb_2fa_backup_codes WHERE idUsuario = 1;

-- ═════════════════════════════════════════════════════════════════════════
-- ✅ PASOS A SEGUIR:
-- ═════════════════════════════════════════════════════════════════════════
-- 1. Abre phpMyAdmin: http://localhost/phpmyadmin
-- 2. Selecciona BD: pventa
-- 3. Pestaña: SQL
-- 4. Copia ESTE CONTENIDO
-- 5. Click: Ejecutar
-- 6. Deberías ver:
--    - Tablas eliminadas
--    - Tablas creadas
--    - 1 fila en tb_usuario_2fa_google (admin)
--    - 10 filas en tb_2fa_backup_codes (códigos de admin)
-- 7. Ahora prueba login en PVENTA2
-- ═════════════════════════════════════════════════════════════════════════
