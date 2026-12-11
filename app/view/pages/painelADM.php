<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/permissoes.php';

require_once __DIR__ . '/../../config/conexao.php';
require_once __DIR__ . '/../../model/usuario.php';
require_once __DIR__ . '/../../controller/ControllerUsuario.php';

$controllerUsuario = new ControllerUsuario($conexao);


exigirGestaoUsuarios();

$mensagem = '';
$tipoMensagem = '';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['resetarSenha'])
) {
    $codigoUsuario = filter_input(INPUT_POST, 'codigoUsuario', FILTER_VALIDATE_INT);

    if (!$codigoUsuario || $codigoUsuario <= 0) {
        $mensagem = "Utilizador inválido.";
        $tipoMensagem = "erro";
    } else {
        $resultado = $controllerUsuario->resetarSenha(
            $codigoUsuario
        );

        if ($resultado) {
            $mensagem = "Senha reposta para a senha padrão com sucesso.";
            $tipoMensagem = "sucesso";
        } else {
            $mensagem = "Não foi possível repor a senha.";
            $tipoMensagem = "erro";
        }
    }
}


$q = trim($_GET['q'] ?? '');
$usuarios = ($q !== '') ? $controllerUsuario->pesquisar($q) : $controllerUsuario->listar();

$usuarioSelecionado = null;
$usuarioEditar = null;

// Carregar utilizador para o modal Apagar
if (isset($_GET['apagar'], $_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $usuarioSelecionado = $controllerUsuario->encontrarId($id);
    }
}

// Carregar utilizador para o modal Editar
if (isset($_GET['editar'], $_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $usuarioEditar = $controllerUsuario->encontrarId($id);
    }
}

// Confirmar eliminação
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmarApagar'])) {
    $id = filter_input(INPUT_POST, 'codigoUsuario', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        if ($controllerUsuario->remover($id)) {

            header('Location: painelADM.php?apagado=1');
            exit;
        }

        $erro = 'Não foi possível eliminar o utilizador.';
    }
}

// Guardar edição
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardarEdicao'])) {
    $id = filter_input(INPUT_POST, 'codigoUsuario', FILTER_VALIDATE_INT);

    $nome = trim($_POST['nome'] ?? '');
    $apelido = trim($_POST['apelido'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $contacto = trim($_POST['contacto'] ?? '');
    $bilhete = trim($_POST['bilhete'] ?? '');
    $estadoCivil = filter_input(INPUT_POST, 'estadoCivil', FILTER_VALIDATE_INT);
    $codigoPerfil = filter_input(INPUT_POST, 'codigoPerfil', FILTER_VALIDATE_INT);


    if ($id && $id > 0 && $nome !== '' && $apelido !== '' && $username !== '' && $email !== '' && $estadoCivil 
    && $estadoCivil > 0 && $codigoPerfil && $codigoPerfil > 0) {
        // Não alterar a senha através deste formulário.
        $usuarioAtual = $controllerUsuario->encontrarId($id);

        if ($usuarioAtual) {
            $usuario = new usuario($id, $nome, $apelido, $username, $email, $estadoCivil, $usuarioAtual->getNomePerfil(), $usuarioAtual->getNomeEstadoCivil(), $usuarioAtual->getGenero(), $bilhete, $contacto, '', $codigoPerfil, $usuarioAtual->getPrimeiroAcesso());

            if ($controllerUsuario->editar($usuario)) {
                header('Location: painelADM.php?editado=1');
                exit;
            }
            $erro = 'Não foi possível guardar as alterações.';
        } else {
            $erro = 'O utilizador selecionado não foi encontrado.';
        }
    } else {
        $erro = 'Preenche corretamente os campos obrigatórios.';
    }
}


$nomeUsuario = $_SESSION['nome'];
$apelidoUsuario = $_SESSION['apelido'];
$codigoPerfil = $_SESSION['codigoPerfil'];


switch ($codigoPerfil) {
    case 1:
        $nomePerfil = "Operador";
        break;

    case 2:
        $nomePerfil = "SuperOperador";
        break;

    case 3:
        $nomePerfil = "Administrador";
        break;

    case 4:
        $nomePerfil = "Auditor";
        break;

    default:
        $nomePerfil = "Utilizador";
}

?>



<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Page Title</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/tema.css">
</head>

<body class="bg-body-tertiary">
    <nav class="navbar bg-dark d-md-none" data-bs-theme="dark">
        <div class="container-fluid">
            <span class="navbar-brand">Gestão de Celulares</span>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuLateral" aria-controls="menuLateral" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>
    <div class="container-fluid">
    <div class="row">
        <aside id="menuLateral" class="offcanvas-md offcanvas-start col-md-3 col-xl-2 bg-dark text-white p-0" data-bs-theme="dark">
            <div class="d-flex flex-column sticky-top vh-100 overflow-auto p-3">
            <h3 class="h5 px-3 mb-4 mt-2">Gestão de Celulares</h3>

            <nav class="nav nav-pills flex-column gap-1 flex-grow-1">
                <a href="../pages/dashboard.php" class="nav-link d-flex align-items-center gap-3">
                    <i class="fa-solid fa-fw fa-house"></i>
                    <span>Dashboard</span>
                </a>

                <a href="../pages/cadastroDeCelular.php" class="nav-link d-flex align-items-center gap-3">
                    <i class="fa-solid fa-fw fa-mobile-screen"></i>
                    <span>Celulares</span>
                </a>

                <a href="../pages/cadastroDeContinente.php" class="nav-link d-flex align-items-center gap-3">
                    <i class="fa-solid fa-fw fa-earth-africa"></i>
                    <span>Continentes</span>
                </a>

                <a href="../pages/cadastroDePais.php" class="nav-link d-flex align-items-center gap-3">
                    <i class="fa-solid fa-fw fa-globe"></i>
                    <span>Países</span>
                </a>

                <a href="../pages/cadastroDeFabricante.php" class="nav-link d-flex align-items-center gap-3">
                    <i class="fa-solid fa-fw fa-building"></i>
                    <span>Fabricantes</span>
                </a>

                <a href="../pages/CadastroDeMarca.php" class="nav-link d-flex align-items-center gap-3">
                    <i class="fa-solid fa-fw fa-tag"></i>
                    <span>Marcas</span>
                </a>

                <a href="../pages/cadastroDeModelo.php" class="nav-link d-flex align-items-center gap-3">
                    <i class="fa-solid fa-fw fa-box"></i>
                    <span>Modelos</span>
                </a>

                <a href="../pages/cadastroDaCor.php" class="nav-link d-flex align-items-center gap-3">
                    <i class="fa-solid fa-fw fa-palette"></i>
                    <span>Cores</span>
                </a>

                <?php if (podeGerirUsuarios()): ?>
                    <a href="../pages/cadastroUsuario.php" class="nav-link d-flex align-items-center gap-3 active">
                        <i class="fa-solid fa-fw fa-user-gear"></i>
                        <span>Administração</span>
                    </a>
                <?php endif; ?>

                <?php if (podeGerirUsuarios()): ?>
                    <a href="../pages/cadastroDePerfil.php" class="nav-link d-flex align-items-center gap-3">
                        <i class="fa-solid fa-fw fa-shield-halved"></i>
                        <span>Perfis e permissões</span>
                    </a>
                <?php endif; ?>

                <?php if (podeVerLogs()): ?>
                    <a href="../pages/logsDoSistema.php" class="nav-link d-flex align-items-center gap-3">
                        <i class="fa-solid fa-fw fa-clock-rotate-left"></i>
                        <span>Logs do Sistema</span>
                    </a>
                <?php endif; ?>

                <a href="logout.php" class="nav-link d-flex align-items-center gap-3 mt-auto">
                    <i class="fa-solid fa-fw fa-sign-out-alt"></i>
                    <span>Log Out</span>
                </a>
            </nav>
        </div>
        </aside>

        <main class="col-md-9 col-xl-10 p-4 p-xl-5">
            <header class="d-flex flex-wrap gap-3 align-items-start justify-content-between mb-4">
                <div>
                    <h1 class="h2 fw-bold">Administração</h1>
                    <p class="text-secondary small mb-0">
                        Gestão de usuarios
                    </p>
                </div>
                <div class="d-flex align-items-center gap-3">
<i class="fa-solid fa-user text-primary fs-5"></i>
<div class="d-flex flex-column lh-sm">
<strong class="small"> <?= htmlspecialchars($nomeUsuario . ' ' . $apelidoUsuario) ?> </strong>
<span class="small text-secondary"> <?= htmlspecialchars($nomePerfil) ?> </span>
</div>
</div>
            </header>
            <section class="card shadow-sm rounded-4 p-4">
                <?php if ($mensagem !== ''): ?>
                    <p class="alert alert-<?= $tipoMensagem === 'sucesso' ? 'success' : 'danger' ?> d-flex align-items-center gap-2"> <?= htmlspecialchars($mensagem) ?> </p>
                <?php endif; ?>

                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h2 class="h5 mb-1"> Usuarios </h2>
                        <p class="text-secondary small mb-0">
                            <?= count($usuarios) ?> usuarios encontrados
                        </p>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="../pages/cadastroUsuario.php" class="btn btn-primary"> <i class="fa-solid fa-plus"></i> Adicionar Usuario </a>
                    </div>
                </div>

                <div class="table-responsive mt-3">
                    <form method="get" class="row g-2 align-items-center mb-3">
                        <div class="col-12 col-md-6 col-lg-4">
<div class="input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-magnifying-glass"></i></span>
<input class="form-control" type="text" name="q" placeholder="Pesquisar..." autocomplete="off"
                                value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
</div>
</div>

                        <div class="col-auto"><button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-magnifying-glass"></i> Pesquisar
                        </button></div>

                        <?php if (!empty($_GET['q'])): ?>
                            <div class="col-auto"><a href="?" class="btn btn-light border">
                                <i class="fa-solid fa-xmark"></i> Limpar
                            </a></div>
                        <?php endif; ?>
                    </form>
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-uppercase small text-primary">ID</th>
                                <th class="text-uppercase small text-primary">Utilizador</th>
                                <th class="text-uppercase small text-primary">Perfil</th>
                                <th class="text-uppercase small text-primary">Email</th>
                                <th class="text-uppercase small text-primary">Contacto</th>
                                <th class="text-uppercase small text-primary">Genero</th>
                                <th class="text-uppercase small text-primary">Estado civil</th>
                                <th class="text-uppercase small text-primary">Bilhete De Identidade</th>
                                <th class="text-uppercase small text-primary">Acões</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($usuarios) > 0): ?>
                                <?php foreach ($usuarios as $usuario): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-light text-primary fs-6">
                                                #<?= $usuario->getCodigoUsuario() ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-3 bg-light text-primary p-2 lh-1">
                                                    <i class="fa-solid fa-user"></i>
                                                </div>
                                                <div>
                                                    <strong>
                                                        <?= htmlspecialchars(
                                                            $usuario->getNome() . ' ' .
                                                                $usuario->getApelido()
                                                        ) ?>
                                                    </strong>
                                                    <span class="d-block small text-secondary">
                                                        @<?= htmlspecialchars(
                                                                $usuario->getUsername()
                                                            ) ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars(
                                                $usuario->getNomePerfil()
                                            ) ?>
                                        </td>

                                        <td> <?= htmlspecialchars(
                                                    $usuario->getEmail()
                                                ) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($usuario->getContacto()) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($usuario->getGenero()) ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($usuario->getNomeEstadoCivil()) ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($usuario->getBilhete()) ?>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <form method="GET" action="painelADM.php">
                                                    <input type="hidden" name="id" value="<?= (int) $usuario->getCodigoUsuario() ?>">
                                                    <button type="submit" name="editar" value="1" class="btn btn-sm btn-outline-primary"> <i class="fa-solid fa-pen"></i> Editar </button>
                                                </form>

                                                <form method="GET" action="painelADM.php">
                                                    <input type="hidden" name="id" value="<?= (int) $usuario->getCodigoUsuario() ?>">
                                                    <button type="submit" name="apagar" value="1" class="btn btn-sm btn-outline-danger"> <i class="fa-solid fa-trash"></i> Apagar</button>
                                                </form>

                                                <form method="POST" action="painelADM.php">
                                                    <input type="hidden" name="codigoUsuario" value="<?= (int) $usuario->getCodigoUsuario() ?>">
                                                    <button type="submit" name="resetarSenha" value="1" class="btn btn-sm btn-outline-primary"> <i class="fa-solid fa-arrows-rotate"></i> Reset </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan='5' class='text-center text-secondary p-5'>
                                        <img src='../images/file-searching-animate.svg' alt='' width=400px>
                                    </td>
                                </tr>"
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php if ($usuarioSelecionado !== null): ?>
                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content rounded-4 p-4">
                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Apagar utilizador</h2>
<p class="text-secondary small mb-0">Confirme os dados antes de continuar.</p>
</div>
<a href="painelADM.php" class="btn-close" aria-label="Fechar"></a>
</div>

                        <div class="mb-3">
                            <label class="form-label">ID</label>
                            <input class="form-control" type="text" value="#<?= (int) $usuarioSelecionado->getCodigoUsuario() ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nome completo</label>
                            <input class="form-control" type="text" value="<?= htmlspecialchars($usuarioSelecionado->getNome() . ' ' . $usuarioSelecionado->getApelido(), ENT_QUOTES, 'UTF-8') ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input class="form-control" type="text" value="<?= htmlspecialchars($usuarioSelecionado->getUsername(), ENT_QUOTES, 'UTF-8') ?>" disabled>
                        </div>

                        <div class="alert alert-light d-flex gap-2 small mt-2 mb-0">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span> Tem a certeza de que pretende eliminar este utilizador? Esta operação pode ser irreversível. </span>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="painelADM.php" class="btn btn-sm btn-light border"> Cancelar </a>

                            <form method="post">
                                <input type="hidden" name="codigoUsuario" value="<?= (int) $usuarioSelecionado->getCodigoUsuario() ?>">
                                <button type="submit" name="confirmarApagar" value="1" class="btn btn-sm btn-danger"> <i class="fa-solid fa-trash"></i> Confirmar eliminação </button>
                            </form>
                        </div>
                    </div>
                </div>
</div>
            <?php endif; ?>

            <?php if ($usuarioEditar !== null): ?>
                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content rounded-4 p-4">
                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Editar utilizador</h2>
<p class="text-secondary small mb-0">Actualize os dados do utilizador.</p>
</div>
<a href="painelADM.php" class="btn-close" aria-label="Fechar"></a>
</div>

                        <form method="post">
                            <input type="hidden" name="codigoUsuario" value="<?= (int) $usuarioEditar->getCodigoUsuario() ?>">

                            <div class="mb-3">
                                <label class="form-label">ID</label>
                                <input class="form-control" type="text" value="#<?= (int) $usuarioEditar->getCodigoUsuario() ?>" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nome</label>
                                <input class="form-control" type="text" name="nome" value="<?= htmlspecialchars($usuarioEditar->getNome(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Apelido</label>
                                <input class="form-control" type="text" name="apelido" value="<?= htmlspecialchars($usuarioEditar->getApelido(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input class="form-control" type="text" name="username" value="<?= htmlspecialchars($usuarioEditar->getUsername(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input class="form-control" type="email" name="email" value="<?= htmlspecialchars($usuarioEditar->getEmail(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="genero">Género</label>

                                <input class="form-control" type="genero" name="genero" value="<?= htmlspecialchars($usuarioEditar->getGenero(), ENT_QUOTES, 'UTF-8') ?>" disabled>

                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="estadoCivil">Estado civil</label>

                                <select class="form-select" name="estadoCivil" id="estadoCivil" required>
                                    <?php foreach ($controllerUsuario->listarEstadoCivil() as $estado): ?>
                                        <option
                                            value="<?= (int) $estado['codigoEstadoCivil'] ?>"
                                            <?= (int) $estado['codigoEstadoCivil'] === (int) $usuarioEditar->getEstadoCivil()
                                                ? 'selected'
                                                : '' ?>>
                                            <?= htmlspecialchars($estado['estado_civil'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="codigoPerfil">Perfil do utilizador</label>

                                <select class="form-select" name="codigoPerfil" id="codigoPerfil" required>
                                    <?php foreach ($controllerUsuario->listarPerfis() as $perfil): ?>
                                        <option
                                            value="<?= (int) $perfil['codigoPerfil'] ?>"
                                            <?= (int) $perfil['codigoPerfil'] === (int) $usuarioEditar->getCodigoPerfil()
                                                ? 'selected'
                                                : '' ?>>

                                            <?= htmlspecialchars(
                                                $perfil['nome'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>

                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contacto</label>
                                <input class="form-control" type="text" name="contacto" value="<?= htmlspecialchars($usuarioEditar->getContacto() ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Bilhete de Identidade</label>
                                <input class="form-control" type="text" name="bilhete" value="<?= htmlspecialchars($usuarioEditar->getBilhete() ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            </div>

                            <div class="alert alert-light d-flex gap-2 small mt-2 mb-0">
                                <i class="fa-solid fa-circle-info"></i>
                                <span>
                                    Confirme os dados antes de guardar as alterações.
                                </span>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="painelADM.php" class="btn btn-sm btn-light border"> Cancelar </a>
                                <button type="submit" name="guardarEdicao" value="1" class="btn btn-sm btn-danger"> 
                                    <i class="fa-solid fa-floppy-disk"></i> Guardar alterações </button>
                            </div>
                        </form>
                    </div>
                </div>
</div>
            <?php endif; ?>
        </main>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../js/validacoes.js"></script>
</body>

</html>