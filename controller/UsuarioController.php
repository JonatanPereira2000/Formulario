<?php

require_once __DIR__ . '/../model/Usuario.php';

use \model\Usuario;

class UsuarioController{

    public function listaUsuarios()
    {
        $usuario = new Usuario(null, null, null, null);
        $usuarios = $usuario->buscarUsuarios();

        include __DIR__ . '/../view/listausuarios.php';
    }

    public function cadastrarUsuario()
    {
        if (isset($_POST['txtnome'], $_POST['txtemail'], $_POST['txtpassword'])) {
            $codigo = null;
            $username = $_POST['txtnome'];
            $email = $_POST['txtemail'];
            $password = $_POST['txtpassword'];

            $usuarioModel = new Usuario($codigo, $username, $email, $password);
            $usuarioModel->cadastrarUsuario();

            header('Location: index.php');
            exit();
        } else {
            die('Erro: Dados do formulário não recebidos.');
        }
    }
}
