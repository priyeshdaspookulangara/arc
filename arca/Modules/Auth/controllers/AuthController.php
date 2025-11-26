<?php
namespace App\Modules\Auth\Controllers;

use App\Core\Controller;
use App\Modules\Auth\Models\AuthModel;
use App\Core\Response;
use App\Core\Auth;

class AuthController extends Controller {
    private $authModel;

    public function __construct() {
        $this->authModel = new AuthModel();
    }

    public function register() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->authModel->register($data['name'], $data['email'], $data['password'])) {
            Response::json(true, "User registered successfully");
        } else {
            Response::json(false, "Failed to register user", null, 500);
        }
    }

    public function login() {
        $data = json_decode(file_get_contents('php://input'), true);
        $user = $this->authModel->login($data['email'], $data['password']);
        if ($user) {
            $token = Auth::createToken(['user_id' => $user['user_id'], 'role' => $user['role']]);
            Response::json(true, "Login successful", ['token' => $token, 'user' => ['id' => $user['user_id'], 'name' => $user['name'], 'role' => $user['role']]]);
        } else {
            Response::json(false, "Invalid credentials", null, 401);
        }
    }

    public function me() {
        $headers = getallheaders();
        $token = str_replace('Bearer ', '', $headers['Authorization']);
        $user_data = Auth::verifyToken($token);
        if ($user_data) {
            Response::json(true, "User data", [
                'role' => $user_data->role,
                'permissions' => [
                    'GL.VIEW',
                    'GL.JOURNAL.CREATE',
                    'AP.INVOICE.READ'
                ]
            ]);
        } else {
            Response::json(false, "Invalid token", null, 401);
        }
    }
}
?>