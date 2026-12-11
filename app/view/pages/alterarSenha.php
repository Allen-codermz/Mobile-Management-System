<?php
session_start();

if (!isset($_SESSION['codigoUsuario'])) {
    header("Location: login.php");
    exit;
}

include_once __DIR__ . '/../../config/conexao.php';
include_once __DIR__ . '/../../controller/ControllerUsuario.php';

$controllerUsuario = new ControllerUsuario($conexao);

$erro = "";
$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alterarSenha'])) {

    $senhaAntiga = $_POST['senhaAntiga'] ?? '';
    $senhaNova = $_POST['senhaNova'] ?? '';
    $confirmarSenha = $_POST['confirmarSenha'] ?? '';
    $codigoUsuario = $_SESSION['codigoUsuario'];

    if (empty($senhaAntiga) || empty($senhaNova) || empty($confirmarSenha)) {
        $erro = "Preencha todos os campos.";
    } elseif ($senhaNova !== $confirmarSenha) {
        $erro = "As novas senhas não coincidem.";
    } elseif (strlen($senhaNova) < 6) {
        $erro = "A nova senha deve ter pelo menos 6 caracteres.";
    } elseif ($senhaAntiga === $senhaNova) {
        $erro = "A nova senha deve ser diferente da senha actual.";
    } else {
        $usuario = $controllerUsuario->encontrarId($codigoUsuario);

        if ($usuario === null) {
            $erro = "Utilizador não encontrado.";
        } elseif (!password_verify($senhaAntiga, $usuario->getSenha())) {
            $erro = "A senha actual está incorrecta.";
        } else {
            $resultado = $controllerUsuario->alterarSenha(
                $codigoUsuario,
                $senhaNova
            );

            if ($resultado) {
                $_SESSION['primeiro_acesso'] = 0;
                header("Location: dashboard.php");
                exit;
            } else {
                $erro = "Não foi possível alterar a senha.";
            }
        }
    }
}

$primeiroAcesso = (int) ($_SESSION['primeiro_acesso'] ?? 0);

?>

<?php

$mensagem = $_SESSION['mensagem'] ?? null;

unset($_SESSION['mensagem']);

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar senha | Sistema de Gestão de Celulares</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/tema.css">
</head>

<body class="bg-body-tertiary">
<main class="container py-4">
<div class="row justify-content-center">
<div class="col-xl-10">
<div class="row g-0 shadow-lg rounded-4 overflow-hidden bg-light">
        <div class="col-md-5 bg-body d-none d-md-flex align-items-center">
            <img src="../images/login-animate.svg" class="img-fluid" alt="">
        </div>

        <div class="col-md-7 d-flex flex-column justify-content-center px-4 px-lg-5 py-4">
            <form class="col-xl-9 mx-auto" id="alterarSenha" method="POST">
                <h2 class="h4 font-monospace fw-semibold text-center mb-4"> <?= $primeiroAcesso === 1 ? 'Defina a sua nova senha' : 'Alterar a minha senha' ?> </h2>

                <?php if ($primeiroAcesso === 1): ?>
                    <h4 class="h6 text-center mb-4">Por segurança, deve alterar a <br> senha padrão antes de continuar.</h4>
                <?php endif; ?>

                <?php if (!empty($erro)): ?>
                    <p class="alert alert-danger"> <?= htmlspecialchars($erro) ?> </p>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="senhaAntiga" class="form-label">Senha actual</label>
                    <input type="password" id="senhaAntiga" name="senhaAntiga" class="form-control" placeholder="Introduza a senha actual" autocomplete="current-password" required>
                </div>

                <div class="mb-3">
                    <label for="senhaNova" class="form-label">Nova senha</label>
                    <input type="password" id="senhaNova" name="senhaNova" class="form-control" placeholder="Introduza a nova senha" minlength="6" autocomplete="new-password" required>
                </div>

                <div class="mb-3">
                    <label for="confirmarSenha" class="form-label">Confirmar nova senha</label>
                    <input type="password" id="confirmarSenha" name="confirmarSenha" class="form-control" placeholder="Repita a nova senha" minlength="6" autocomplete="new-password" required>
                </div>

                <div class="d-flex flex-column align-items-center gap-2 mt-4">
                    <button type="submit" name="alterarSenha" class="btn text-bg-dark rounded-pill px-5 w-100"> Alterar senha </button>

                    <?php if ($primeiroAcesso !== 1): ?>
                        <a class="small mt-2" href="../pages/dashboard.php"> Voltar ao dashboard </a>
                    <?php endif; ?>
                </div>
            </form>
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