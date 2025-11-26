<?php
namespace App\Core;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Auth {
    private static $secret_key = JWT_SECRET;
    private static $encrypt = ['HS256'];

    public static function createToken($data) {
        $token = array(
            "iss" => "http://arca.erp",
            "aud" => "http://arca.erp",
            "iat" => time(),
            "nbf" => time(),
            "data" => $data
        );
        return JWT::encode($token, self::$secret_key, 'HS256');
    }

    public static function verifyToken($token) {
        if(empty($token)) {
            return false;
        }
        try {
            $decode = JWT::decode($token, new Key(self::$secret_key, 'HS256'));
            return $decode->data;
        } catch (\Exception $e) {
            return false;
        }
    }
}
?>