<?php

require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/permissoes.php';

require_once __DIR__ . '/../../config/conexao.php';
require_once __DIR__ . '/../../model/Logs.php';
require_once __DIR__ . '/../../controller/ControllerLogs.php';

$controllerLog = new ControllerLog($conexao);

$q = trim($_GET['q'] ?? '');
$logs = ($q !== '') ? $controllerLog->pesquisar($q) : $controllerLog->listar();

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

<?php

$mensagem = $_SESSION['mensagem'] ?? null;

unset($_SESSION['mensagem']);

?>

<!DOCTYPE html>
<html lang="pt">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Logs do Sistema</title>


    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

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

                <a href="#" class="nav-link d-flex align-items-center gap-3">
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
                    <a href="../pages/cadastroUsuario.php" class="nav-link d-flex align-items-center gap-3">
                        <i class="fa-solid fa-fw fa-user-gear"></i>
                        <span>Administração</span>
                    </a>
                <?php endif; ?>

                <?php if (podeVerLogs()): ?>
                    <a href="../pages/logsDoSistema.php" class="nav-link d-flex align-items-center gap-3 active">
                        <i class="fa-solid fa-fw fa-sliders"></i>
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
                    <h1 class="h2 fw-bold">Logs do Sistema</h1>
                    <p class="text-secondary small mb-0">
                        Registo das atividades realizadas no sistema
                    </p>
                </div>
                <div class="d-flex align-items-center gap-3">
<i class="fa-solid fa-user text-primary fs-5"></i>
<div class="d-flex flex-column lh-sm">
<strong class="small">
                            <?= htmlspecialchars($nomeUsuario . ' ' . $apelidoUsuario) ?>
                        </strong>
<span class="small text-secondary">
                            <?= htmlspecialchars($nomePerfil) ?>
                        </span>
</div>
</div>
            </header>

            <section class="card shadow-sm rounded-4 p-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h2 class="h5 mb-1">
                            Atividades
                        </h2>
                        <p class="text-secondary small mb-0">
                            <?= count($logs) ?> registos encontrados
                        </p>
                    </div>
                    <div class="rounded-3 bg-light text-primary p-2 fs-5">
                        <i class="fa-solid fa-clock-rotate-left"></i>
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
                                <th class="text-uppercase small text-primary">Ação</th>
                                <th class="text-uppercase small text-primary">Descrição</th>
                                <th class="text-uppercase small text-primary">Data e Hora</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($logs) > 0): ?>
                                <?php foreach ($logs as $log): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-light text-primary fs-6">
                                                #<?= $log->getCodigoLog() ?>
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
                                                            $log->getNomeUsuario() . ' ' .
                                                                $log->getApelidoUsuario()
                                                        ) ?>
                                                    </strong>
                                                    <span class="d-block small text-secondary">
                                                        @<?= htmlspecialchars($log->getUsernameUsuario()?? '') ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                            $classeAcao = strtolower(
                                                $log->getAcao()
                                            );
                                            ?>
                                            <span class="badge fs-6 fw-semibold <?= ['login' => 'bg-success-subtle text-success-emphasis', 'criar' => 'bg-success-subtle text-success-emphasis', 'apagar' => 'bg-danger-subtle text-danger-emphasis', 'logout' => 'bg-light text-secondary'][$classeAcao] ?? 'bg-light text-primary' ?>">
                                                <?php if ($log->getAcao() == "LOGIN"): ?>
                                                    <i class="fa-solid fa-right-to-bracket"></i>
                                                <?php elseif ($log->getAcao() == "LOGOUT"): ?>
                                                    <i class="fa-solid fa-right-from-bracket"></i>
                                                <?php elseif ($log->getAcao() == "CRIAR"): ?>
                                                    <i class="fa-solid fa-plus"></i>
                                                <?php elseif ($log->getAcao() == "EDITAR"): ?>
                                                    <i class="fa-solid fa-pen"></i>
                                                <?php elseif ($log->getAcao() == "APAGAR"): ?>
                                                    <i class="fa-solid fa-trash"></i>
                                                <?php endif; ?>
                                                <?= htmlspecialchars($log->getAcao()) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars(
                                                $log->getDescricao()
                                            ) ?>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <strong>
                                                    <?= date(
                                                        "Y-m-d",
                                                        strtotime($log->getDataHora())
                                                    ) ?>
                                                </strong>
                                                <span class="small text-secondary">
                                                    <?= date(
                                                        "H:i:s",
                                                        strtotime($log->getDataHora())
                                                    ) ?>
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan='5' class='text-center text-secondary p-5'>
                                        <img src='../images/file-searching-animate.svg' alt='' width=400px>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../js/validacoes.js"></script>
</body>

</html>