<?php
/**
 * Librería GoogleAuthenticator 
 * Implementa TOTP (Time-based One-Time Password)
 * Compatible con Google Authenticator, Microsoft Authenticator, Authy, etc.
 * 
 * Archivo: application/libraries/GoogleAuthenticator.php
 * Fecha: 9 de Febrero de 2026
 * Autor: Sistema PVENTA2
 */

class GoogleAuthenticator
{
    /**
     * Tamaño del código OTP (6 dígitos estándar)
     */
    private $codeLength = 6;

    /**
     * Intervalo de tiempo en segundos (30 segundos estándar para TOTP)
     */
    private $timeStep = 30;

    /**
     * Algoritmo hash a usar
     */
    private $algorithm = 'sha1';

    /**
     * Generar un secreto aleatorio (base32)
     * Este secreto será escanneado como código QR por Google Authenticator
     * IMPORTANTE: Google Authenticator rechaza caracteres inválidos o mal formateados
     * 
     * @return string Secreto TOTP en base32 (SIN caracteres especiales)
     */
    public function generateSecret()
    {
        // Usar SOLO caracteres válidos para base32 (A-Z y 2-7, SIN números 0-1 8-9)
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        
        // Generar 32 caracteres aleatorios (40 bits de entropía tras decodificación)
        for ($i = 0; $i < 32; $i++) {
            $secret .= $chars[random_int(0, 31)];
        }
        
        // IMPORTANTE: No agregar padding ("=") porque Google Authenticator lo rechaza
        // Si el largo es múltiplo de 8, no necesita padding
        // 32 es múltiplo de 8, así que está bien
        
        return $secret;
    }

    /**
     * Generar código OTP basado en tiempo actual
     * 
     * @param string $secret Secreto TOTP en base32
     * @param int|null $time Timestamp Unix (null = tiempo actual)
     * @return string Código de 6 dígitos
     */
    public function generateCode($secret, $time = null)
    {
        if ($time === null) {
            $time = time();
        }

        // Decodificar secreto de base32 a bytes
        $secretBytes = $this->base32Decode($secret);

        // Calcular contador de tiempo
        $timeCounter = floor($time / $this->timeStep);

        // Convertir contador a bytes (big-endian)
        $timeBytes = pack('N', 0) . pack('N', $timeCounter);

        // Generar HMAC
        $hmac = hash_hmac($this->algorithm, $timeBytes, $secretBytes, true);

        // Extraer valor dinámico
        $offset = ord($hmac[strlen($hmac) - 1]) & 0x0f;
        $value = ord($hmac[$offset + 0]) & 0x7f;
        $value = ($value << 8) | (ord($hmac[$offset + 1]) & 0xff);
        $value = ($value << 8) | (ord($hmac[$offset + 2]) & 0xff);
        $value = ($value << 8) | (ord($hmac[$offset + 3]) & 0xff);

        // Extraer últimos 6 dígitos
        $code = $value % pow(10, $this->codeLength);

        return str_pad($code, $this->codeLength, '0', STR_PAD_LEFT);
    }

    /**
     * Validar un código OTP con margen de tolerancia
     * Permite códigos actuales + anteriores/siguientes por ventana de tiempo
     * 
     * @param string $secret Secreto TOTP en base32
     * @param string $code Código ingresado por usuario (6 dígitos)
     * @param int $window Ventanas de tiempo para tolerar (±1 = ±30 seg)
     * @return bool True si el código es válido
     */
    public function verifyCode($secret, $code, $window = 1)
    {
        $time = time();
        $timeCounter = floor($time / $this->timeStep);

        // Validar código actual y ventanas anteriores/posteriores
        for ($i = -$window; $i <= $window; $i++) {
            $generatedCode = $this->generateCode($secret, ($timeCounter + $i) * $this->timeStep);
            
            if ($generatedCode === $code) {
                return true;
            }
        }

        return false;
    }

    /**
     * Generar URL para código QR (usa QR Server API)
     * NOTA: Google Charts API fue descontinuada en 2022
     * 
     * @param string $secret Secreto TOTP en base32
     * @param string $email Email del usuario
     * @param string|null $appName Nombre de la aplicación (default: PVENTA2)
     * @param int $width Ancho del código QR en píxeles
     * @return string URL del código QR
     */
    public function getQRCodeUrl($secret, $email, $appName = 'PVENTA2', $width = 200)
    {
        // El URI otpauth DEBE tener este formato exacto:
        // otpauth://totp/APPNAME:email@domain.com?secret=BASESECRETAQUI&issuer=APPNAME
        // NO URL-encodear el secret porque es base32 puro
        
        // Escapar espacios y caracteres especiales SOLO en email y appName
        $appNameEscaped = str_replace(' ', '%20', $appName);
        $emailEscaped = str_replace(' ', '%20', $email);
        
        // Construir URI otpauth CORRECTAMENTE
        $otpauth = "otpauth://totp/{$appNameEscaped}:{$emailEscaped}?secret={$secret}&issuer={$appNameEscaped}";

        // Usar QR Server API (funcional y confiable)
        $qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=' . $width . 'x' . $width .
                  '&data=' . urlencode($otpauth);

        return $qr_url;
    }

    /**
     * Generar URL para código QR alternativa 
     * Usa mismo servicio y formato para consistencia
     * 
     * @param string $secret Secreto TOTP en base32
     * @param string $email Email del usuario
     * @param string|null $appName Nombre de la aplicación
     * @param int $width Ancho del código QR
     * @return string URL del código QR
     */
    public function getQRCodeUrlAlt($secret, $email, $appName = 'PVENTA2', $width = 200)
    {
        // Usar EXACTO mismo formato que getQRCodeUrl() para consistencia
        $appNameEscaped = str_replace(' ', '%20', $appName);
        $emailEscaped = str_replace(' ', '%20', $email);
        
        $otpauth = "otpauth://totp/{$appNameEscaped}:{$emailEscaped}?secret={$secret}&issuer={$appNameEscaped}";
        
        return 'https://api.qrserver.com/v1/create-qr-code/?size=' . $width . 'x' . $width .
               '&data=' . urlencode($otpauth);
    }

    /**
     * Generar códigos de contingencia/backup
     * Se usan si el usuario pierde acceso a su autenticador
     * 
     * @param int $count Cantidad de códigos a generar
     * @return array Array de códigos de 8 caracteres cada uno
     */
    public function generateBackupCodes($count = 10)
    {
        $codes = [];
        
        for ($i = 0; $i < $count; $i++) {
            // Generar código aleatorio de 8 caracteres
            $code = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8));
            $codes[] = $code;
        }
        
        return $codes;
    }

    /**
     * Decodificar base32 a bytes
     * Requerido para TOTP
     * CRÍTICO: Esta función debe ser 100% precisa
     * 
     * @param string $input Cadena en base32
     * @return string Bytes decodificados
     */
    private function base32Decode($input)
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $input = strtoupper($input);
        // Remover padding si existe
        $input = rtrim($input, '=');
        $bits = '';
        $output = '';

        foreach (str_split($input) as $c) {
            $pos = strpos($alphabet, $c);
            if ($pos === false) {
                // Carácter inválido - saltar
                continue;
            }
            $bits .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
        }

        // Procesar bits en grupos de 8
        for ($i = 0; $i + 8 <= strlen($bits); $i += 8) {
            $output .= chr(bindec(substr($bits, $i, 8)));
        }

        return $output;
    }

    /**
     * Codificar bytes a base32
     * 
     * @param string $input Bytes a codificar
     * @return string Cadena en base32
     */
    private function base32Encode($input)
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $bits = '';
        
        foreach (str_split($input) as $c) {
            $bits .= str_pad(decbin(ord($c)), 8, '0', STR_PAD_LEFT);
        }

        $bits = str_pad($bits, (int)(ceil(strlen($bits) / 5) * 5), '0', STR_PAD_RIGHT);
        $output = '';

        for ($i = 0; $i + 5 <= strlen($bits); $i += 5) {
            $output .= $alphabet[bindec(substr($bits, $i, 5))];
        }

        return $output;
    }

    /**
     * Obtener hora actual para debug
     * Útil para sincronizar relojes del servidor
     * 
     * @return array Información de tiempo
     */
    public function getTimeInfo()
    {
        $time = time();
        $timeCounter = floor($time / $this->timeStep);
        $timeLeft = $this->timeStep - ($time % $this->timeStep);

        return [
            'unix_timestamp' => $time,
            'time_counter' => $timeCounter,
            'seconds_left' => $timeLeft,
            'current_time' => date('Y-m-d H:i:s', $time)
        ];
    }
}
