<?php
require_once '../app/models/User.php';
require_once '../app/core/Auth.php';
require_once '../app/core/Controller.php';

class AuthController extends Controller
{

    public function login()
    {
        $user = (new User())->findByEmail($_POST['email']);

        if ($user && password_verify($_POST['password'], $user['password'])) {
            Auth::login($user);

            if ($user['role'] == 'manufacturer') {
                $this->redirect('index.php?page=manufacturer');
            } else {
                $this->redirect('index.php?page=customer');
            }
        } else {
            echo "Invalid login";
        }
    }

    public function register()
    {
        (new User())->create([
            'name' => $_POST['name'],
            'email' => $_POST['email'],
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'role' => $_POST['role']
        ]);

        $this->redirect('index.php?page=login');
    }

    public function logout()
    {
        Auth::logout();
        $this->redirect('/');
    }
}