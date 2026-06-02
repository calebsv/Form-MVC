<?php

$message = "";

if($_SERVER["REQUEST_METHOD"] === "POST"){

    $name = $_POST["name"];

    $senha = $_POST["senha"];

    $user = new UserModel(
        $name,
        $senha
    );

    $resultadoNome =
        $user->validarNome();

    $resultadoSenha =
        $user->validarSenha();

  $view = new UserView();
    
$message =
$view->exibirMensagem(
    $resultadoNome .
    " | " .
    $resultadoSenha
);
}

?>