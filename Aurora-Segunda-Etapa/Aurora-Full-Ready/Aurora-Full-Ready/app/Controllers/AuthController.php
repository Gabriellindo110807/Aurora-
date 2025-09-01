<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Repositories\UserRepository;
class AuthController extends Controller {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $pass = $_POST['password'] ?? '';
            $repo = new UserRepository();
            $user = $repo->findByEmail($email);
            if ($user && password_verify($pass, $user['password_hash'])) {
                $_SESSION['user_id'] = (int)$user['id'];
                $this->redirect('/');
            } else {
                $this->view('auth/login', ['error' => 'invalid_credentials']);
            }
            return;
        }
        $this->view('auth/login', []);
    }
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $name = $_POST['name'] ?? '';
            $pass = $_POST['password'] ?? '';
            $repo = new UserRepository();
            $exists = $repo->findByEmail($email);
            if ($exists) { $this->view('auth/register', ['error'=>'email_exists']); return; }
            $id = $repo->create($email, password_hash($pass, PASSWORD_DEFAULT), $name);
            $_SESSION['user_id'] = $id;
            $this->redirect('/');
        }
        $this->view('auth/register', []);
    }
    public function logout() {
        session_destroy();
        $this->redirect('/');
    }
}
