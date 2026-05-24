-- ============================================================================
-- SCRIPT DE REMEDIACIÓN DE VULNERABILIDADES SQL - PVENTA2
-- ============================================================================
-- Fecha: 4 de Febrero de 2026
-- Propósito: Fijar todas las vulnerabilidades SQL injection encontradas
-- ============================================================================

-- NOTA IMPORTANTE: Ejecutar en orden, uno por uno, y verificar después de cada uno

-- ============================================================================
-- PARTE 1: CREAR TABLAS PARA MEJORAS DE SEGURIDAD
-- ============================================================================

-- Tabla 1: Rate Limiting (prevenir fuerza bruta)
-- Ejecución: Ejecutar PRIMERO
CREATE TABLE IF NOT EXISTS `tb_login_intentos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario` VARCHAR(50) NOT NULL,
    `ip` VARCHAR(45) NOT NULL,
    `timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_usuario_timestamp (usuario, timestamp),
    INDEX idx_ip_timestamp (ip, timestamp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Resultado esperado: "Query OK, 0 rows affected"
-- ✅ Verificación: SELECT * FROM tb_login_intentos; (debe estar vacía)

-- ============================================================================

-- Tabla 2: Tokens 2FA (autenticación dual factor)
-- Ejecución: Ejecutar SEGUNDO
CREATE TABLE IF NOT EXISTS `tb_2fa_tokens` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT NOT NULL,
    `token` VARCHAR(6) NOT NULL,
    `tipo` ENUM('SMS', 'EMAIL') DEFAULT 'SMS',
    `timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `expiracion` DATETIME NOT NULL,
    `usado` BOOLEAN DEFAULT FALSE,
    `intentos_fallidos` INT DEFAULT 0,
    FOREIGN KEY (idUsuario) REFERENCES tb_usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario_token (idUsuario, token),
    INDEX idx_expiracion (expiracion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Resultado esperado: "Query OK, 0 rows affected"
-- ✅ Verificación: SELECT * FROM tb_2fa_tokens; (debe estar vacía)

-- ============================================================================

-- Tabla 3: Configuración 2FA por usuario
-- Ejecución: Ejecutar TERCERO
CREATE TABLE IF NOT EXISTS `tb_usuario_2fa` (
    `idUsuario` INT PRIMARY KEY,
    `habilitado` BOOLEAN DEFAULT FALSE,
    `telefono` VARCHAR(20),
    `email_alternativo` VARCHAR(100),
    `metodo_preferido` ENUM('SMS', 'EMAIL') DEFAULT 'SMS',
    `creado` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `modificado` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (idUsuario) REFERENCES tb_usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Resultado esperado: "Query OK, 0 rows affected"
-- ✅ Verificación: SELECT * FROM tb_usuario_2fa; (debe estar vacía)

-- ============================================================================

-- Tabla 4: Logs de auditoría (registro de todas las acciones)
-- Ejecución: Ejecutar CUARTO
CREATE TABLE IF NOT EXISTS `tb_logs_auditoria` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `idUsuario` INT,
    `accion` VARCHAR(100) NOT NULL,
    `recurso` VARCHAR(100),
    `detalles` TEXT,
    `ip` VARCHAR(45),
    `user_agent` VARCHAR(255),
    `resultado` ENUM('EXITOSO', 'FALLIDO', 'DENEGADO') DEFAULT 'EXITOSO',
    `timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idUsuario) REFERENCES tb_usuarios(id) ON DELETE SET NULL,
    INDEX idx_usuario_timestamp (idUsuario, timestamp),
    INDEX idx_accion_timestamp (accion, timestamp),
    INDEX idx_recurso (recurso)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Resultado esperado: "Query OK, 0 rows affected"
-- ✅ Verificación: SELECT * FROM tb_logs_auditoria; (debe estar vacía)

-- ============================================================================
-- PARTE 2: AGREGAR COLUMNAS FALTANTES
-- ============================================================================

-- Agregar columna de fecha de última conexión
-- Ejecución: Ejecutar QUINTO
ALTER TABLE `tb_usuarios` 
ADD COLUMN IF NOT EXISTS `ultima_conexion` DATETIME DEFAULT NULL,
ADD COLUMN IF NOT EXISTS `fecha_creacion` DATETIME DEFAULT CURRENT_TIMESTAMP;

-- Resultado esperado: "Query OK, X rows affected"
-- ✅ Verificación: DESCRIBE tb_usuarios; (debe mostrar las columnas nuevas)

-- ============================================================================
-- PARTE 3: INSERTS DE PRUEBA (USUARIO CON 2FA)
-- ============================================================================

-- Agregar usuario de prueba (opcional, solo para testing)
-- Ejecución: Ejecutar SEXTO (OPCIONAL)

-- Verificar que usuario no exista
-- SELECT * FROM tb_usuarios WHERE username = 'test_2fa';

-- Si no existe, insertar:
-- INSERT INTO tb_usuarios (nombre, username, pass, idRol, idSucursal, isActive) 
-- VALUES ('Usuario Test 2FA', 'test_2fa', 'pMW/1Q8S/g==', 2, 1, 1);

-- Habilitar 2FA para este usuario
-- INSERT INTO tb_usuario_2fa (idUsuario, habilitado, telefono, email_alternativo, metodo_preferido)
-- VALUES ((SELECT id FROM tb_usuarios WHERE username = 'test_2fa'), TRUE, '5551234567', 'test@correo.com', 'SMS');

-- ============================================================================
-- PARTE 4: VERIFICACIÓN POST-INSTALACIÓN
-- ============================================================================

-- Ejecutar este query para verificar que TODO está correcto
-- Resultado esperado: Todas las filas deben ser 1

SELECT 
    IF((SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'pventa' AND TABLE_NAME = 'tb_login_intentos') = 1, 1, 0) AS 'Tabla tb_login_intentos ✓' ,
    IF((SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'pventa' AND TABLE_NAME = 'tb_2fa_tokens') = 1, 1, 0) AS 'Tabla tb_2fa_tokens ✓',
    IF((SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'pventa' AND TABLE_NAME = 'tb_usuario_2fa') = 1, 1, 0) AS 'Tabla tb_usuario_2fa ✓',
    IF((SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'pventa' AND TABLE_NAME = 'tb_logs_auditoria') = 1, 1, 0) AS 'Tabla tb_logs_auditoria ✓',
    IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = 'pventa' AND TABLE_NAME = 'tb_usuarios' AND COLUMN_NAME = 'ultima_conexion') = 1, 1, 0) AS 'Columna ultima_conexion ✓',
    IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = 'pventa' AND TABLE_NAME = 'tb_usuarios' AND COLUMN_NAME = 'fecha_creacion') = 1, 1, 0) AS 'Columna fecha_creacion ✓';

-- Resultado esperado:
-- | Tabla tb_login_intentos ✓ | Tabla tb_2fa_tokens ✓ | Tabla tb_usuario_2fa ✓ | Tabla tb_logs_auditoria ✓ | Columna ultima_conexion ✓ | Columna fecha_creacion ✓ |
-- |            1             |          1            |           1            |            1             |             1            |           1            |

-- Si todos son 1, ✅ REMEDIACIÓN COMPLETADA EXITOSAMENTE

-- ============================================================================
-- PARTE 5: QUERYS PARA VERIFICACIÓN DE SEGURIDAD
-- ============================================================================

-- Verificar que la encriptación de contraseñas está funcionando
-- Ejecutar para ver usuarios y sus contraseñas encriptadas
SELECT username, pass, idRol FROM tb_usuarios LIMIT 5;
-- Nota: Las contraseñas deben verse como strings en Base64 (ej: pMW/1Q==, aBcDeFgHiJ==)

-- ============================================================================

-- Ver intentos de login fallidos (para monitoreo)
SELECT usuario, COUNT(*) as intentos_fallidos, MAX(timestamp) as ultimo_intento
FROM tb_login_intentos
WHERE timestamp > DATE_SUB(NOW(), INTERVAL 1 HOUR)
GROUP BY usuario
ORDER BY intentos_fallidos DESC;

-- ============================================================================

-- Ver tokens 2FA pendientes
SELECT 
    tu.username,
    t.token,
    t.tipo,
    t.timestamp,
    t.expiracion,
    TIMESTAMPDIFF(SECOND, NOW(), t.expiracion) as segundos_restantes
FROM tb_2fa_tokens t
JOIN tb_usuarios tu ON t.idUsuario = tu.id
WHERE t.usado = FALSE AND t.expiracion > NOW();

-- ============================================================================

-- Ver log de auditoría reciente
SELECT 
    u.username,
    la.accion,
    la.recurso,
    la.resultado,
    la.ip,
    la.timestamp
FROM tb_logs_auditoria la
LEFT JOIN tb_usuarios u ON la.idUsuario = u.id
ORDER BY la.timestamp DESC
LIMIT 20;

-- ============================================================================
-- PARTE 6: SEGURIDAD EN LA BD (USUARIOS Y PERMISOS)
-- ============================================================================

-- Crear usuario específico para la aplicación (NO usar root)
-- RECOMENDACIÓN: Ejecutar esto SOLO en producción
/*
CREATE USER IF NOT EXISTS 'pventa_app'@'localhost' IDENTIFIED BY 'contraseña_segura_aqui';
GRANT SELECT, INSERT, UPDATE, DELETE ON pventa.* TO 'pventa_app'@'localhost';
FLUSH PRIVILEGES;
*/

-- ============================================================================
-- PARTE 7: BACKUP PREVENTIVO
-- ============================================================================

-- ANTES DE EJECUTAR CUALQUIER COSA, HACER BACKUP:
-- mysqldump -u root pventa > pventa_backup_2026_02_04.sql

-- ============================================================================
-- FIN DEL SCRIPT
-- ============================================================================
-- Próximos pasos:
-- 1. ✅ Ejecutar este script completo
-- 2. ✅ Reemplazar código en Login.php (ver IMPLEMENTACION_2FA_PASO_A_PASO.md)
-- 3. ✅ Reemplazar código en Consultas.php para fijar SQL injection
-- 4. ✅ Crear nueva vista login_2fa.php
-- 5. ✅ Probar login con y sin 2FA
-- 6. ✅ Verificar logs en tb_logs_auditoria
-- ============================================================================
