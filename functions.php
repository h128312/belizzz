<?php
// URL de tu base de datos Firebase Realtime (ajusta esto a tu proyecto)
define('FIREBASE_URL', 'https://bacone-5dac5-default-rtdb.firebaseio.com'); // sin barra final

// Sistema de caché mejorado para alto tráfico
class SimpleCache {
    private static $cache = [];
    private static $cache_time = [];
    private static $ttl = 30; // TTL más corto para redirecciones más rápidas
    private static $maxCacheSize = 1000; // Límite de caché
    
    public static function get($key) {
        // Limpiar caché si está muy grande
        if (count(self::$cache) > self::$maxCacheSize) {
            self::cleanup();
        }
        
        if (isset(self::$cache[$key]) && 
            isset(self::$cache_time[$key]) && 
            time() - self::$cache_time[$key] < self::$ttl) {
            return self::$cache[$key];
        }
        return null;
    }
    
    public static function set($key, $value) {
        self::$cache[$key] = $value;
        self::$cache_time[$key] = time();
    }
    
    public static function invalidate($key) {
        unset(self::$cache[$key]);
        unset(self::$cache_time[$key]);
    }
    
    // Invalidar selectivamente
    public static function invalidatePattern($pattern) {
        foreach (array_keys(self::$cache) as $key) {
            if (strpos($key, $pattern) !== false) {
                self::invalidate($key);
            }
        }
    }
    
    // Limpiar caché expirado
    private static function cleanup() {
        $now = time();
        foreach (self::$cache_time as $key => $time) {
            if ($now - $time >= self::$ttl) {
                self::invalidate($key);
            }
        }
    }
}

// -----------------------------------------------------------------------------
// FUNCIONES FIREBASE REST API
// -----------------------------------------------------------------------------

// Configuración optimizada para cURL
function firebase_get($path) {
    $url = FIREBASE_URL . '/' . $path . '.json';
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Promerica-App/1.0');
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        return null;
    }
    return json_decode($response, true);
}

function firebase_put($path, $data) {
    $url = FIREBASE_URL . '/' . $path . '.json';
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}

function firebase_patch($path, $data) {
    $url = FIREBASE_URL . '/' . $path . '.json';
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PATCH");
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    return json_decode($response, true);
}

// -----------------------------------------------------------------------------
// FUNCIONES DEL SISTEMA (Adaptadas a Firebase)
// -----------------------------------------------------------------------------

function load_data($use_cache = true) {
    if ($use_cache) {
        $cached = SimpleCache::get('all_users');
        if ($cached !== null) {
            return $cached;
        }
    }
    
    $data = firebase_get('users') ?? [];
    SimpleCache::set('all_users', $data);
    return $data;
}

function save_data($data) {
    foreach ($data as $deviceId => $userData) {
        firebase_put('users/' . $deviceId, $userData);
    }
    // Invalidar caché después de guardar
    SimpleCache::invalidate('all_users');
    SimpleCache::invalidatePattern('user_');
}

function update_user_field($deviceId, $field, $value) {
    // Función optimizada para actualizar solo un campo específico
    firebase_patch('users/' . $deviceId, [$field => $value]);
    SimpleCache::invalidate('user_' . $deviceId);
    SimpleCache::invalidate('all_users');
}

function get_user_data($deviceId, $use_cache = true) {
    if ($use_cache) {
        $cached = SimpleCache::get('user_' . $deviceId);
        if ($cached !== null) {
            return $cached;
        }
    }
    
    $user = firebase_get('users/' . $deviceId);
    if ($user) {
        SimpleCache::set('user_' . $deviceId, $user);
    }
    return $user;
}

function get_real_ip() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
    } else {
        return $_SERVER['REMOTE_ADDR'] ?? 'Desconocido';
    }
}

function get_device_id() {
    if (!isset($_COOKIE['device_id'])) {
        $deviceId = bin2hex(random_bytes(16));
        setcookie('device_id', $deviceId, time() + (86400 * 365), "/");
    } else {
        $deviceId = $_COOKIE['device_id'];
    }
    return $deviceId;
}

function get_user_info() {
    $ip = get_real_ip();
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        $ipInfo = @json_decode(file_get_contents("https://ipinfo.io/{$ip}/json"), true) ?: [];
    } else {
        $ipInfo = [];
    }
    return [
        'ip' => $ip,
        'location' => isset($ipInfo['city'], $ipInfo['country']) 
            ? "{$ipInfo['city']}, {$ipInfo['country']}" 
            : 'Ubicación desconocida'
    ];
}

function assign_cyclic_color($data) {
    $colors = ['#FF0000', '#000000', '#008000', '#0000FF'];
    $assignedCount = 0;
    foreach ($data as $user) {
        if (!empty($user['submissions']) && !empty($user['color'])) {
            $assignedCount++;
        }
    }
    return $colors[$assignedCount % count($colors)];
}

function update_user($ip, $location, $currentPage) {
    $deviceId = get_device_id();
    
    // Verificar si existe el usuario directamente
    $user = firebase_get('users/' . $deviceId);
    
    if ($user !== null) {
        // Usuario existente - solo actualizar campos necesarios
        firebase_patch('users/' . $deviceId, [
            'location'    => $location,
            'currentPage' => $currentPage,
            'status'      => 'online',
            'last_active' => time()
        ]);
    } else {
        // Nuevo usuario
        $newEntry = [
            'device_id'   => $deviceId,
            'ip'          => $ip,
            'location'    => $location,
            'currentPage' => $currentPage,
            'submissions' => [],
            'color'       => '',
            'state'       => 'active',
            'status'      => 'online',
            'created_at'  => time()
        ];
        firebase_put('users/' . $deviceId, $newEntry);
    }
    
    // Invalidar caché
    SimpleCache::invalidate('all_users');
}

function set_user_state($deviceId, $state) {
    firebase_patch('users/' . $deviceId, ['state' => $state]);
}

function get_user_state($deviceId) {
    $user = firebase_get('users/' . $deviceId);
    return $user['state'] ?? 'active';
}

// -----------------------------------------------------------------------------
// PING / HEARTBEAT para online/offline
// -----------------------------------------------------------------------------

if (isset($_GET['action'])) {
    $deviceId = get_device_id();
    if ($_GET['action'] === 'offline') {
        firebase_patch('users/' . $deviceId, ['status' => 'offline']);
        SimpleCache::invalidate('all_users');
    } elseif ($_GET['action'] === 'ping') {
        // Solo actualizar cada 60 segundos para reducir escrituras
        $lastPing = SimpleCache::get('last_ping_' . $deviceId);
        if ($lastPing === null || time() - $lastPing > 60) {
            firebase_patch('users/' . $deviceId, [
                'status'      => 'online',
                'last_active' => time()
            ]);
            SimpleCache::set('last_ping_' . $deviceId, time());
            // No invalidar caché completo para mejorar rendimiento
        }
    }
    
    // Respuesta rápida
    http_response_code(204);
    exit();
}

/**
 * Elimina completamente un nodo en Firebase usando DELETE.
 */
function firebase_delete($path) {
    $url = FIREBASE_URL . '/' . $path . '.json';
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $response = curl_exec($ch);
    curl_close($ch);
    // Firebase responde con null JSON si fue OK
    return json_decode($response, true) === null;
}

/**
 * Borra el usuario identificado por deviceId/IP.
 */
function delete_user($deviceId) {
    // Devuelve true si se borró con éxito
    return firebase_delete('users/' . $deviceId);
}

