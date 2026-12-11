<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/permissoes.php';
require_once __DIR__ . '/../../config/conexao.php';
require_once __DIR__ . '/../../controller/ControllerDashboard.php';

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


$dashboardController = new ControllerDashboard($conexao);

$totalCelulares = $dashboardController->contarCelulares();
$totalFabricantes = $dashboardController->contarFabricantes();
$totalMarcas = $dashboardController->contarMarcas();
$totalModelos = $dashboardController->contarModelos();
$totalCores = $dashboardController->contarCores();
$totalUsuarios = $dashboardController->contarUsuarios();

$fabricantes = $dashboardController->celularesPorFabricante();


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
                <a href="../pages/dashboard.php" class="nav-link d-flex align-items-center gap-3 active">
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
                    <a href="../pages/painelADM.php" class="nav-link d-flex align-items-center gap-3">
                        <i class="fa-solid fa-fw fa-user-gear"></i>
                        <span>Administração</span>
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
                <a href="../pages/alterarSenha.php" class="nav-link d-flex align-items-center gap-3">
                    <i class="fa-solid fa-fw fa-key"></i>
                    <span>Alterar senha</span>
                </a>
            </nav>
        </div>
        </aside>

        <main class="col-md-9 col-xl-10 p-4 p-xl-5">
            <header class="d-flex flex-wrap gap-3 align-items-start justify-content-between mb-4">

                <div class="welcome">
                    <span class="small fw-bold text-primary">VAMOS GERIR CELULARES DE MANEIRA EFICIENTE??</span>
                    <h1 class="h2 fw-bold"> Olá, <span class="nome-typing"> <?= htmlspecialchars($nomeUsuario) ?>!</span> </h1>
                    <p class="text-secondary small mt-2"> Bem-vindo ao Sistema de Gestão de Celulares. Aqui está a visão geral do catálogo. </p>
                </div>
                <div class="d-flex align-items-center gap-3">
<i class="fa-solid fa-user text-primary fs-5"></i>
<div class="d-flex flex-column lh-sm">
<strong class="small"> <?= htmlspecialchars($nomeUsuario . ' ' . $apelidoUsuario) ?> </strong>
<span class="small text-secondary"> <?= htmlspecialchars($nomePerfil) ?> </span>
</div>
</div>
            </header>

            <section class="row g-3">
                <div class="col-lg-5">
<div class="card text-bg-dark border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center">
<span class="small fw-bold text-uppercase text-white-50">CATÁLOGO</span>
<i class="fa-solid fa-mobile-screen"></i>
</div>
                    <div class="display-1 fw-semibold lh-1 mt-4">
                        <?= $totalCelulares ?>
                    </div>
                    <p class="text-white-50 small mt-1"> <?= $totalCelulares == 1 ? 'celular registado' : 'celulares registados' ?> </p>
                    <div class="d-flex gap-4 border-top border-secondary mt-4 pt-3">
                        <div class="d-flex flex-column">
<strong class="fs-5"><?= $totalFabricantes ?></strong>
<span class="small text-white-50">Fabricantes</span>
</div>
                        <div class="d-flex flex-column">
<strong class="fs-5"><?= $totalMarcas ?></strong>
<span class="small text-white-50">Marcas</span>
</div>
                        <div class="d-flex flex-column">
<strong class="fs-5"><?= $totalModelos ?></strong>
<span class="small text-white-50">Modelos</span>
</div>
                    </div>
                </div>
                </div>
<div class="col-lg-7">
<div class="card shadow-sm rounded-4 p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <span class="small fw-bold text-uppercase text-secondary d-block">FABRICANTES</span>
                            <h3 class="h6 fw-semibold mb-0">Presença no catálogo</h3>
                        </div>
                        <i class="fa-solid fa-building text-secondary"></i>
                    </div>
                    <div class="d-flex flex-column gap-3">
                        <?php if (count($fabricantes) > 0): ?>
                            <?php foreach ($fabricantes as $fabricante): ?>
                                <?php
                                $total = $fabricante['total'];
                                if ($totalCelulares > 0) {
                                    $percentagem = ($total / $totalCelulares) * 100;
                                } else {
                                    $percentagem = 0;
                                }
                                ?>
                                <div class="row align-items-center g-2 small">
<span class="col-3">
                                        <?= htmlspecialchars($fabricante['fabricante']) ?>
                                    </span>
<div class="col"><div class="progress" style="height: 6px"><div class="progress-bar bg-primary" style="width: <?= $percentagem ?>%;"></div></div></div>
<strong class="col-2 text-end">
                                        <?= $total ?>
                                    </strong>
</div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-secondary">
                                Nenhum fabricante registado.
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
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