# ¿QUÉ PASARLE A CLAUDE PARA CONTINUACIÓN?

## OPCIÓN A: RESUMEN RÁPIDO (5 minutos para Claude)

Pasa lo siguiente en la próxima sesión:

```
Mi proyecto PVENTA2 tiene implementado Google Authenticator 2FA funcional. 
Aquí está el estado:

**Archivos CREADOS/MODIFICADOS para 2FA:**

Controllers:
- application/controllers/Login.php (modificado)
- application/controllers/TwoFactorAuth.php (nuevo, 17KB)

Views (2FA):
- application/views/2fa/setup_qr.php
- application/views/2fa/login_verify.php  
- application/views/2fa/backup_codes.php

Hooks:
- application/hooks/Verify_2FA.php (validación obligatoria en cada request)

Libraries:
- application/libraries/GoogleAuthenticator.php (TOTP implementado)

Utilidades:
- generar_qr_debug.php (en raíz para testing)
- generar_contraseña_superadmin.php (en raíz para generar SQL)

Base de Datos: 5 tablas 2FA creadas (tb_usuario_2fa_google, tb_2fa_backup_codes, etc)

Configuración:
- config.php: enable_hooks = TRUE, mi_key = "CtrlP_Key"
- Secret base32 válido: JBSWY3DPEBLW64TMMQQ7CYVY57A63X3V (solo A-Z, 2-7)
- Puerto: 8080
- Autenticación: Todo usuario DEBE completar 2FA (no solo admin)

Status: 2FA funcional, QR scaneable, TOTP validando, backup codes funcionando.

Necesito: [Tu solicitud específica]
```

---

## OPCIÓN B: RESUMEN TÉCNICO (10 minutos para Claude)

Pasa estos dos archivos que recién creé:

1. **RESUMEN_2FA_PARA_CLAUDE.md** 
   - Arquitectura completa
   - Qué archivo hace qué
   - Flujo de autenticación
   - Tablas de DB
   - Problemas resueltos

2. **CAMBIOS_TECNICOS_2FA.md**
   - Código exacto modificado
   - Schema de DB con SQL
   - Funciones clave explicadas
   - Errores comunes y soluciones
   - Validación post-despliegue

---

## OPCIÓN C: ACCESO DIRECTO A ARCHIVOS (si Claude necesita ver código)

Items principales para Claude:

**Controllers:**
```
application/controllers/Login.php          [Lee las últimas 50 líneas]
application/controllers/TwoFactorAuth.php  [Archivo completo]
```

**Hooks:**
```
application/hooks/Verify_2FA.php           [Archivo completo - 100 líneas]
```

**Libraries:**
```
application/libraries/GoogleAuthenticator.php [Primera mitad - base32]
```

**Views:**
```
application/views/2fa/login_verify.php     [AJAX section]
```

**Config:**
```
application/config/config.php              [Líneas 1-50: enable_hooks, mi_key]
```

---

## OPCIÓN D: INFORMACIÓN CRÍTICA PARA REFERENCIA

Si Claude necesita información rápida sin leer código:

```markdown
## Estado Funcional
✅ 2FA obligatorio para TODO usuario
✅ QR generado correctamente (base32 válido)
✅ Google Authenticator lee el código
✅ TOTP se valida en 6 dígitos
✅ Backup codes funcionan (8 caracteres)
✅ Hook bloquea acceso sin 2fa_validado=true
✅ Sesiones temporales con token expirable
✅ Auditoría de intentos registrada

## Clave de Encriptación
XOR basado en: "CtrlP_Key"

## Base32 Secret Válido
JBSWY3DPEBLW64TMMQQ7CYVY57A63X3V

## Usuario Admin
- ID: 1
- Este usuario ya tiene 2FA configurado

## Usuario Superadmin
- ID: 2
- Contraseña: SuperAdmin@2024
- Requiere: ejecutar generar_contraseña_superadmin.php

## Tablas Base de Datos
1. tb_usuario_2fa_google (secret, habilitado, fecha)
2. tb_2fa_backup_codes (código, usado, fecha_uso)
3. tb_2fa_sesiones_temp (token temporal, expiración)
4. tb_2fa_intentos_fallidos (auditoría de fallos)
5. tb_2fa_auditoria (log completo)

## Flujo de Login
Usuario → valida credenciales → ¿tiene 2FA? 
├─ SÍ → genera token → TwoFactorAuth/login_verify
└─ NO → acceso directo a Principal

## Flujo de Validación
POST código a TwoFactorAuth/verify_login
├─ Valida GoogleAuthenticator::verifyCode()
├─ Si falla, intenta backup code
└─ Si OK → setea 2fa_validado=true
```

---

## RECOMENDACIÓN: QUÉ PASAR SEGÚN TU NECESIDAD

### Si necesitas BUG FIX:
→ Pasa **OPCIÓN C** (acceso directo a líneas específicas) + descripción del bug

### Si necesitas FEATURE NUEVA:
→ Pasa **OPCIÓN B** (técnico completo) + tu solicitud

### Si necesitas MANTENIMIENTO:
→ Pasa **OPCIÓN A** (resumen rápido) + cambio solicitado

### Si necesitas REVISIÓN SEGURIDAD:
→ Pasa **OPCIÓN B** + pide code review de Verify_2FA.php y TwoFactorAuth.php

### Si necesitas DOCUMENTACIÓN:
→ Pasa **OPCIÓN D** (referencia crítica)

---

## ARCHIVOS DE REFERENCIA EN PROYECTO

```
c:\xampp\htdocs\pventa2\
├── RESUMEN_2FA_PARA_CLAUDE.md          ← PASA ESTO
├── CAMBIOS_TECNICOS_2FA.md             ← Y ESTO  
├── generar_qr_debug.php                ← Testing QR
├── generar_contraseña_superadmin.php   ← Setup superadmin
├── SQL_Scripts/                        ← Scripts para DB
│   └── RECREAR_TABLAS_2FA.sql
│   └── SETUP_2FA_GOOGLE_AUTHENTICATOR.sql
│   └── [10 más...]
│
├── application/
│   ├── controllers/
│   │   ├── Login.php                   ← Modificado
│   │   └── TwoFactorAuth.php           ← Nuevo
│   ├── views/2fa/                      ← Nuevo
│   │   ├── setup_qr.php
│   │   ├── login_verify.php
│   │   └── backup_codes.php
│   ├── hooks/
│   │   └── Verify_2FA.php              ← Nuevo, crítico
│   ├── libraries/
│   │   └── GoogleAuthenticator.php     ← Nuevo
│   └── config/config.php               ← Modificado (hooks, mi_key)
```

---

## CHECKLIST ANTES DE PASAR A CLAUDE

- [ ] ¿Identifiqué el problema/necesidad exacta?
- [ ] ¿Dije qué quiero lograr?
- [ ] ¿Incluí el nivel de detalle que Claude necesita?
- [ ] ¿Mencioné qué archivos ya fueron alterados?
- [ ] ¿Especifiqué si es mantenimiento, feature, bug o revisión?

---

## FORMATO RECOMENDADO PARA MENSAJE A CLAUDE

```
El proyecto PVENTA2 tiene 2FA con Google Authenticator implementado.

Estado actual: [descripción breve]

Necesito: [qué hacer exactamente]

Información de referencia:
- Resumen: RESUMEN_2FA_PARA_CLAUDE.md
- Técnico: CAMBIOS_TECNICOS_2FA.md

Archivos modificados:
- application/controllers/Login.php
- application/controllers/TwoFactorAuth.php
- application/hooks/Verify_2FA.php
- application/libraries/GoogleAuthenticator.php
- application/config/config.php

[ESPECÍFICO DE TU NECESIDAD]
```

