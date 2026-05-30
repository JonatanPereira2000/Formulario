<?php
require_once __DIR__ . '/controller/UsuarioController.php';

$controller = new UsuarioController();

// 1. Rota para PROCESSAR o cadastro (Vindo do formulário via POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'cadastrar') {
    $controller->cadastrarUsuario();
}
// 2. Rota para APENAS MOSTRAR o formulário (Vindo do link via GET)
else if (isset($_GET['acao']) && $_GET['acao'] === 'formcadastro') {
    include __DIR__ . '/view/formcadastro.php';
}
// 3. Rota padrão (Listagem)
else {
    $controller->listaUsuarios();
}
