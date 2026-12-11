<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/../../auth/log.php';

require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/permissoes.php';

exigirGestaoUsuarios();

require_once __DIR__ . '/../../config/conexao.php';
require_once __DIR__ . '/../../model/usuario.php';
require_once __DIR__ . '/../../controller/ControllerUsuario.php';


$usuarioController = new ControllerUsuario($conexao);
$erro = "";
$sucesso = "";

$perfis = $usuarioController->listarPerfis();
$estados = $usuarioController->listarEstadoCivil();

if (isset($_POST['criar'])) {

    $nome = $_POST['nome'];
    $apelido = $_POST['apelido'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $contacto = $_POST['contacto'];
    $genero = $_POST['genero'];
    $estadoCivil = $_POST['estadoCivil'];
    $bilhete = $_POST['bilhete'];
    $codigoPerfil = $_POST['codigoPerfil'];


    // Verificar se os campos obrigatórios foram preenchidos

    if (empty($nome) || empty($apelido) || empty($username) || empty($email) || empty($contacto) 
        || empty($genero) || empty($estadoCivil)   || empty($bilhete) || empty($codigoPerfil)) {
        $erro = "Preencha todos os campos.";
    } else {

        $usuario = new usuario(null, $nome, $apelido, $username, $email, $estadoCivil, null, null, $genero, $bilhete, $contacto, '', $codigoPerfil, null);
        $resultado = $usuarioController->criar($usuario);
        if ($resultado) {
            registrarLog("CRIAR", "Criou o usuario: " . $nome ." " .$apelido);
            header("Location: cadastroUsuario.php");
            $sucesso = "Usuário criado com sucesso!";
        } else {
            $erro = "Não foi possível criar o usuário.";
        }
    }
}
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
    <title>Cadastro | Sistema de Gestão de Celulares</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/tema.css">
</head>

<body class="bg-body-tertiary">
<main class="container py-4">
<div class="row justify-content-center">
<div class="col-xl-10">
<div class="row g-0 shadow-lg rounded-4 overflow-hidden bg-light">
        <div class="col-lg-4 bg-body d-none d-lg-flex align-items-center">
            <img src="../images/sign-up-animate.svg" class="img-fluid" alt="">
        </div>

        <div class="col-lg-8 px-4 px-lg-5 py-4 overflow-auto">
            <form class="col-xl-9 mx-auto" id="cadastro" method="POST">

                <h2 class="h4 font-monospace fw-semibold text-center mb-4"><b>Criar Usuario</b></h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome</label>
                            <input name="nome" type="text" id="nome" class="form-control" placeholder="Anacleto">
                        </div>

                        <div class="mb-3">
                            <label for="apelido" class="form-label">Apelido</label>
                            <input name="apelido" type="text" id="apelido" class="form-control" placeholder="juvenal">
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input name="username" type="text" id="username" class="form-control" placeholder="AnacletoAgenteSecreto">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Género</label>
                            <div class="d-flex align-items-center gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="genero" id="generoM" value="Masculino" required>
                                    <label class="form-check-label" for="generoM">Masculino</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="genero" id="generoF" value="Feminino">
                                    <label class="form-check-label" for="generoF">Feminino</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="estadoCivil" class="form-label">Estado Civil</label>
                            <select name="estadoCivil" id="estadoCivil" class="form-select" required>
                                <option value=""> Selecione o estado civil</option>
                                <?php foreach ($estados as $estado): ?>
                                    <option value="<?= $estado['codigoEstadoCivil'] ?>"> <?= htmlspecialchars($estado['estado_civil']) ?> </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="contacto" class="form-label">Contacto</label>
                            <input name="contacto" type="text" id="contacto" class="form-control" placeholder="+258 84 1234 567" maxlength="9">
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input name="email" type="email" id="email" class="form-control" placeholder="Anacleto@gmail.com">
                        </div>

                        <div class="mb-3">
                            <label for="bilhete" class="form-label">Bilhete de Identidade</label>
                            <input name="bilhete" type="text" id="bilhete" class="form-control" placeholder="110100123456A" maxlength="13">
                        </div>

                        <div class="mb-3">
                            <label for="codigoPerfil" class="form-label">Perfil</label>
                            <select name="codigoPerfil" id="codigoPerfil" class="form-select" required>
                                <option value=""> Selecione o perfil </option>

                                <?php foreach ($perfis as $perfil): ?>
                                    <option value="<?= $perfil['codigoPerfil'] ?>">
                                        <?= htmlspecialchars($perfil['nome']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="senha" class="form-label">Palavra-passe</label>
                            <input type="text" id="senha" class="form-control" value="<?= htmlspecialchars(ControllerUsuario::SENHA_PADRAO) ?>" readonly>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column align-items-center gap-2 mt-4">
                    <button name="criar" type="submit" class="btn text-bg-dark rounded-pill px-5"> Criar conta </button>
                    <a class="small mt-2" href="../pages/dashboard.php"> Voltar ao dashboard </a>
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