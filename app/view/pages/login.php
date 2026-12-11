<?php
session_start();

if (isset($_SESSION['codigoUsuario'])) {
    if (isset($_SESSION['primeiro_acesso']) && $_SESSION['primeiro_acesso'] == 1) {
        header("Location: alterarSenha.php");
        exit;
    }
    header("Location: dashboard.php");
    exit;
}

include_once __DIR__ . '/../../config/conexao.php';
include_once __DIR__ . '/../../controller/controllerLogin.php';
require_once __DIR__ . '/../../model/Logs.php';
require_once __DIR__ . '/../../controller/ControllerLogs.php';

$controllerUsuario = new controllerLogin($conexao);
$erro = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $senha = $_POST['senha'];
    $usuario = $controllerUsuario->login($username, $senha);
    if ($usuario !== null) {
        session_regenerate_id(true);
        $_SESSION['codigoUsuario'] = $usuario->getCodigoUsuario();
        $_SESSION['nome'] = $usuario->getNome();
        $_SESSION['apelido'] = $usuario->getApelido();
        $_SESSION['username'] = $usuario->getUsername();
        $_SESSION['email'] = $usuario->getEmail();
        $_SESSION['codigoPerfil'] = $usuario->getCodigoPerfil();
        $_SESSION['primeiro_acesso'] = $usuario->getPrimeiroAcesso();
        $logController = new ControllerLog($conexao);
        $log = new Logs(null, $_SESSION['codigoUsuario'], "LOGIN", "Iniciou sessão no sistema");
        $logController->criar($log);
        if ($usuario->getPrimeiroAcesso() == 1) {
            header("Location: alterarSenha.php");
            exit;
        }
        header("Location: dashboard.php");
        exit;
    } else {
        $erro = "Username ou senha incorretos.";
    }
}
?>

<?php

$mensagem = $_SESSION['mensagem'] ?? null;

unset($_SESSION['mensagem']);

?>

<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Login | Sistema de Gestão de Celulares</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/tema.css">
</head>

<body class="bg-body-tertiary">
<main class="container py-4">
<div class="row justify-content-center">
<div class="col-xl-10">
<div class="row g-0 shadow-lg rounded-4 overflow-hidden bg-light">
        <div class="col-md-7 d-flex flex-column justify-content-center px-4 px-lg-5 py-4">
            <form class="col-xl-9 mx-auto" id="cadastro" method="POST">
                <h2 class="h4 font-monospace fw-semibold text-center mb-5"><b>Seja bem vindo de volta</b></h2>

                <div class="mb-3">
                    <label for="nome" class="form-label">Username</label>
                    <input type="text" id="nome" class="form-control" placeholder="Anacleto" name="username">
                </div>

                <div class="mb-3">
                    <label for="pw" class="form-label">Palavra-passe</label>
                    <input type="password" name="senha" id="pw" class="form-control" placeholder="Sua senha" minlength="6">
                </div>

                <div class="d-flex flex-column align-items-center gap-1 mt-5">
                    <button type="submit" name="login" class="btn text-bg-dark rounded-pill px-5 w-100" form="cadastro">Entrar</button>
                    <p class="small mt-3 mb-0 text-center">esqueceu a sua senha? Contacte o Administrador do sistema</p>
                </div>
            </form>
        </div>
        <div class="col-md-5 d-none d-md-flex align-items-center">
            <img src="../images/tablet-login-animate.svg" class="img-fluid" alt="">
        </div>
</div>
</div>
</div>
</main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../js/validacoes.js"></script>
</body>

</html>