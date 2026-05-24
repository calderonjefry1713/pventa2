-- ═════════════════════════════════════════════════════════════════════════
-- CONFIGURAR 2FA PARA USUARIO ADMIN
-- ═════════════════════════════════════════════════════════════════════════

-- Secret VÁLIDO que ya ingresaste en Google Authenticator
-- JBSWY3DPEBLW64TMMQQ7CYVY57A63X3V

-- Limpiar datos antiguos del admin
DELETE FROM tb_usuario_2fa_google WHERE idUsuario = 1;
DELETE FROM tb_2fa_backup_codes WHERE idUsuario = 1;

-- Habilitar 2FA para usuario admin (id = 1)
INSERT INTO tb_usuario_2fa_google (idUsuario, secret_totp, habilitado, primer_login_2fa)
VALUES (1, 'JBSWY3DPEBLW64TMMQQ7CYVY57A63X3V', 1, 0);

-- Generar códigos de backup para admin (por si pierde el celular)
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

-- Verificar que se insertó correctamente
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
--    - Consulta exitosa
--    - Fila con idUsuario=1, secret=JBSWY3DPEBLW64TMMQQ7CYVY57A63X3V
--    - 10 códigos de backup
-- 7. Ahora vuelve a probar login en PVENTA2
-- ═════════════════════════════════════════════════════════════════════════
