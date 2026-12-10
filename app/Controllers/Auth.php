<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if ($this->session->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function login()
    {
        $email = trim((string) $this->request->getPost('email'));
        $senha = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $usuario = $userModel->findByEmail($email);

        if (! $usuario || ! password_verify($senha, $usuario['password'])) {
            $this->session->setFlashdata('erro', 'E-mail ou senha inválidos.');

            return redirect()->to('/login')->withInput();
        }

        $this->session->set([
            'logged_in'  => true,
            'user_id'    => $usuario['id'],
            'user_name'  => $usuario['name'],
            'user_email' => $usuario['email'],
            'user_role'  => $usuario['role'],
        ]);

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        $this->session->destroy();

        return redirect()->to('/login');
    }
}
