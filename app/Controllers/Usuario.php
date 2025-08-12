<?php
namespace App\Controllers;
use App\Models\UsuarioModel;

class Usuario extends BaseController {
    public function registro() {
        return view('registro');
    }

    public function registrar() {
        $usuarioModel = new UsuarioModel();

        $datos = [
            'nombre' => $this->request->getPost('nombre'),
            'email' => $this->request->getPost('email'),
            'contraseña' => password_hash($this->request->getPost('contraseña'), PASSWORD_DEFAULT)
        ];

        $usuarioModel->insert($datos);
        return redirect()->to('/usuario/login');
    }

    public function login() {
        return view('login');
    }

    public function iniciarSesion() {
        $usuarioModel = new UsuarioModel();
        $email = $this->request->getPost('email');
        $contraseña = $this->request->getPost('contraseña');

        $usuario = $usuarioModel->where('email', $email)->first();

        if ($usuario && password_verify($contraseña, $usuario['contraseña'])) {
            session()->set('usuario', $usuario);
            return redirect()->to('/');
        } else {
            return view('login', ['error' => 'Credenciales incorrectas']);
        }
    }
}
