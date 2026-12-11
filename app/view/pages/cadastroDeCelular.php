<?php

require_once __DIR__ . '/../../auth/log.php';
require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../config/conexao.php';
require_once __DIR__ . '/../../auth/permissoes.php';

require_once __DIR__ . '/../../model/celular.php';
require_once __DIR__ . '/../../controller/ControllerCelular.php';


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

$celularController = new ControllerCelular($conexao);
$q = trim($_GET['q'] ?? '');
$celulares = ($q !== '') ? $celularController->pesquisar($q) : $celularController->listar();
$fabricantes = $celularController->listarFabricantes();
$marcas = $celularController->listarMarcas();
$modelos = $celularController->listarModelos();
$cores = $celularController->listarCores();




if (isset($_POST['salvar'])) {
    exigirPermissao('celulares.criar');
    $preco = $_POST['preco'];
    $anoDeFabrico = $_POST['anoDeFabrico'];
    $codigoMarca = $_POST['codigoMarca'];
    $codigoFabricante = $_POST['codigoFabricante'];
    $codigoCor = $_POST['descricao'];
    $codigoModelo = $_POST['codigoModelo'];
    $celular = new celular(null, $preco, $anoDeFabrico, $codigoMarca, $codigoFabricante, $codigoCor, $codigoModelo);
    $result = $celularController->criar($celular);
    if ($result) {
        header("Location: cadastroDeCelular.php");
        exit;
    } else {
        echo "
        <div class='alert-danger'>
            Celular não registado!
        </div>";
    }
    $celulares = $celularController->listar();
}

//DELETE FOR REAL
if (isset($_POST['apagar'])) {
    exigirPermissao('celulares.apagar');
    $id = $_POST['id'];
    if ($celularController->remover($id)) {
        header("Location: cadastroDeCelular.php");
        exit;
    } else {
        echo "Celular não foi removida";
    }
}


$celularSelecionado = null;

if (isset($_GET['apagar']) && isset($_GET['id'])) {

    $id = $_GET['id'];

    foreach ($celulares as $celular) {

        if ($celular->getNumeroDeSerie() == $id) {
            $celularSelecionado = $celular;
            break;
        }
    }
}

$celularEditar = null;
if (isset($_GET['editar']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $celularEditar = $celularController->encontrarId($id);
}

if (isset($_POST['guardarEdicao'])) {
    exigirPermissao('celulares.editar');
    $id = $_POST['id'];
    $preco = $_POST['preco'];
    $anoDeFabrico = $_POST['anoDeFabrico'];
    $codigoMarca = $_POST['codigoMarca'];
    $codigoFabricante = $_POST['codigoFabricante'];
    $codigoCor = $_POST['codigoCor'];
    $codigoModelo = $_POST['codigoModelo'];

    $celular = new celular(
        $id,
        $preco,
        $anoDeFabrico,
        $codigoMarca,
        $codigoFabricante,
        $codigoCor,
        $codigoModelo
    );

    $resultado = $celularController->editar($celular);

    if ($resultado) {
        header("Location: cadastroDeCelular.php");
        exit;
    }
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

                <a href="#" class="nav-link d-flex align-items-center gap-3 active">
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
            </nav>
        </div>
        </aside>

        <main class="col-md-9 col-xl-10 p-4 p-xl-5">
            <header class="d-flex flex-wrap gap-3 align-items-start justify-content-between mb-4">
                <div>
                    <h1 class="h2 fw-bold">Celulares</h1>
                </div>
                <div class="d-flex align-items-center gap-3">
<i class="fa-solid fa-user text-primary fs-5"></i>
<div class="d-flex flex-column lh-sm">
<strong class="small"> <?= htmlspecialchars($nomeUsuario . ' ' . $apelidoUsuario) ?> </strong>
<span class="small text-secondary"> <?= htmlspecialchars($nomePerfil) ?> </span>
</div>
</div>
            </header>

            <section class="card shadow-sm rounded-4 p-4 mb-4">
                <form action="" method="post">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="codigoFabricante"> Fabricante </label>
                            <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-building"></i></span>
<select class="form-select" name="codigoFabricante" id="codigoFabricante" required>
                                    <option value=""> Selecione o fabricante </option>
                                    <?php foreach ($fabricantes as $fabricante) { ?>
                                        <option
                                            value="<?= $fabricante['codigoFabricante']; ?>"
                                            <?= isset($celular) &&
                                                $celular->getCodigoFabricante() == $fabricante['codigoFabricante']
                                                ? 'selected'
                                                : ''; ?>>
                                            <?= $fabricante['fabricante']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="codigoMarca"> Marca </label>
                            <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-tag"></i></span>
<select class="form-select" name="codigoMarca" id="codigoMarca" required>
                                    <option value=""> Selecione a marca </option>
                                    <?php foreach ($marcas as $marca) { ?>
                                        <option
                                            value="<?= $marca['codigoMarca']; ?>"
                                            <?= isset($celular) && $celular->getCodigoMarca() == $marca['codigoMarca'] ? 'selected' : ''; ?>>
                                            <?= $marca['marca']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
</div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="codigoModelo"> Modelo </label>
                            <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-box"></i></span>
<select class="form-select" name="codigoModelo" id="codigoModelo" required>
                                    <option value=""> Selecione o modelo </option>
                                    <?php foreach ($modelos as $modelo) { ?>
                                        <option
                                            value="<?= $modelo['codigoModelo']; ?>"
                                            <?= isset($celular) && $celular->getCodigoModelo() == $modelo['codigoModelo'] ? 'selected' : ''; ?>>
                                            <?= $modelo['modelo']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="descricao"> Cor </label>
                            <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-palette"></i></span>
<select class="form-select" name="descricao" id="descricao" required>
                                    <option value=""> Selecione a cor </option>
                                    <?php foreach ($cores as $cor) { ?>
                                        <option
                                            value="<?= $cor['codigoCor']; ?>"
                                            <?= isset($celular) && $celular->getDescricaoCor() == $cor['codigoCor'] ? 'selected' : ''; ?>>
                                            <?= $cor['descricao']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
</div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="preco"> Preço </label>
                            <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-money-bill"></i></span>
<input class="form-control" type="number" name="preco" id="preco" step="0.01" min="0" placeholder="Ex: 25000.00" value="<?= isset($celular)             ? $celular->getPreco()             : ''; ?>" required>
</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="anoDeFabrico"> Ano de fabrico </label>
                            <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-calendar"></i></span>
<input class="form-control" type="number" name="anoDeFabrico" id="anoDeFabrico" min="1900" max="<?= date('Y'); ?>" placeholder="Ex: 2025" value="<?= isset($celular)             ? $celular->getAnoDeFabrico()             : ''; ?>" required>
</div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-2">
                        <button type="reset" class="btn btn-light border">
                            <i class="fa-solid fa-eraser"></i>
                            Limpar
                        </button>
                        <?php if (isset($celular)): ?>
                            <?php if (podeEditar('celulares.editar')): ?>
                                <button type="submit" name="actualizar" class="btn btn-primary">
                                    <i class="fa-solid fa-rotate"></i>
                                    Actualizar
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <?php if (podeAdicionar('celulares.criar')): ?>
                                <button type="submit" name="salvar" class="btn btn-primary">
                                    <i class="fa-solid fa-plus"></i>
                                    Adicionar celular
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </form>
            </section>


            <section>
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
                <div class="table-responsive mt-3">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-uppercase small text-primary">ID</th>
                                <th class="text-uppercase small text-primary">Fabricante</th>
                                <th class="text-uppercase small text-primary">Marca</th>
                                <th class="text-uppercase small text-primary">Modelo</th>
                                <th class="text-uppercase small text-primary">Cor</th>
                                <th class="text-uppercase small text-primary">Preco</th>
                                <th class="text-uppercase small text-primary">Ano de fabrico</th>
                                <th class="text-uppercase small text-primary">Tempo de existência</th>
                                <th class="text-uppercase small text-primary">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (count($celulares) > 0) {
                                foreach ($celulares as $celular) {
                                    $botaoEditar = "";
                                    $botaoApagar = "";
                                    if (podeEditar('celulares.editar')) {
                                        $botaoEditar = "
                                    <form method='get'>
                                    <input type='hidden' name='id' value='{$celular->getNumeroDeSerie()}'>
                                    <button type='submit' name='editar' class='btn btn-sm btn-outline-primary'> <i class='fa-solid fa-pen'></i> Editar </button>
                                    </form>";
                                    }
                                    if (podeApagar('celulares.apagar')) {
                                        $botaoApagar = "
                                    <form method='get'>
                                    <input type='hidden' name='id' value='{$celular->getNumeroDeSerie()}'>
                                    <button type='submit' name='apagar' class='btn btn-sm btn-outline-danger'> <i class='fa-solid fa-trash'></i> Apagar </button>
                                    </form>";
                                    }

                                    $anoAtual = date("Y");
                                    $tempoExistencia = $anoAtual - $celular->getAnoDeFabrico();
                                    $textoExistencia = ($tempoExistencia == 1) ? "1 ano" : $tempoExistencia . " anos";
                                    echo "
                    <tr>
                        <td>
                            <span class='badge bg-light text-primary fs-6'>
                                #{$celular->getNumeroDeSerie()}
                            </span>
                        </td>
                        <td>
                            <span class='text-secondary small d-inline-flex align-items-center gap-2'>
                                <i class='fa-solid fa-building'></i>
                                {$celular->getFabricante()}
                            </span>
                        </td>
                        <td>
                            <span class='text-secondary small d-inline-flex align-items-center gap-2'>
                                <i class='fa-solid fa-tag'></i>
                                {$celular->getMarca()}
                            </span>
                        </td>
                        <td>
                            <span class='text-secondary small d-inline-flex align-items-center gap-2'>
                                <i class='fa-solid fa-box'></i>
                                {$celular->getModelo()}
                            </span>
                        </td>
                        <td>
                            <span class='text-secondary small d-inline-flex align-items-center gap-2'>
                                <i class='fa-solid fa-palette'></i>
                                {$celular->getDescricaoCor()}
                            </span>
                        </td>
                        <td>
                            <span class='text-secondary small d-inline-flex align-items-center gap-2'>
                                <i class='fa-solid fa-money-bill'></i>
                                {$celular->getPreco()}
                            </span>
                        </td>

                        <td>
                            <span class='text-secondary small d-inline-flex align-items-center gap-2'>
                                <i class='fa-solid fa-calendar'></i>
                                {$celular->getAnoDeFabrico()}
                            </span>
                        </td>
                        
                        <td>
                            <span class='text-secondary small d-inline-flex align-items-center gap-2'>
                                <i class='fa-solid fa-calendar'></i>
                                {$textoExistencia}
                            </span>
                        </td>
                        <td>
                            <div class='d-flex align-items-center gap-2'>
                                $botaoEditar
                                $botaoApagar
                            </div>
                        </td>
                    </tr>";
                                }
                            } else {
                                echo "
                <tr>
                    <td colspan='10' class='text-center text-secondary p-5'>
                        <img src='../images/file-searching-animate.svg' alt='' width=400px>
                    </td>
                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php if ($celularSelecionado !== null): ?>
                <?php
                $anoAtual = date("Y");
                $tempoExistencia = $anoAtual - $celularSelecionado->getAnoDeFabrico();
                $textoExistencia = ($tempoExistencia == 1) ? "1 ano" : $tempoExistencia . " anos"; ?>
                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content rounded-4 p-4">
                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Apagar celular</h2>
<p class="text-secondary small mb-0">Confirme os dados antes de continuar.</p>
</div>
<a href="cadastroDeCelular.php" class="btn-close" aria-label="Fechar"></a>
</div>
                        <div>
                            <div class="mb-3">
                                <label class="form-label">ID</label>
                                <input class="form-control" type="text" value="#<?= $celularSelecionado->getNumeroDeSerie() ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Fabricante</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($celularSelecionado->getFabricante()) ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Marca</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($celularSelecionado->getMarca()) ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Modelo</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($celularSelecionado->getModelo()) ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Cor</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($celularSelecionado->getDescricaoCor()) ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Preco</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($celularSelecionado->getPreco()) ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tempo de existência</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($textoExistencia) ?>" disabled>
                            </div>
                        </div>
                        <div class="alert alert-light d-flex gap-2 small mt-2 mb-0">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>Tem a certeza de que pretende eliminar este celular? </span>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="cadastroDeCelular.php" class="btn btn-sm btn-light border"> Cancelar </a>
                            <form method="post">
                                <input type="hidden" name="id" value="<?= $celularSelecionado->getNumeroDeSerie() ?>">
                                <button type="submit" name="apagar" class="btn btn-sm btn-danger"> <i class="fa-solid fa-trash"></i> Confirmar eliminação </button>
                            </form>
                        </div>
                    </div>
                </div>
</div>
            <?php endif; ?>


            <?php if ($celularEditar !== null): ?>
                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content rounded-4 p-4">
                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Editar celular</h2>
<p class="text-secondary small mb-0">Confirme os dados antes de continuar.</p>
</div>
<a href="cadastroDeCelular.php" class="btn-close" aria-label="Fechar"></a>
</div>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $celularEditar->getNumeroDeSerie() ?>">
                            <div class="mb-3">
                                <label class="form-label">ID</label>
                                <input class="form-control" type="text" value="<?= $celularEditar->getNumeroDeSerie() ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Fabricante</label>
                                <select class="form-select" name="codigoFabricante" required>
                                    <?php foreach ($fabricantes as $fabricante): ?>
                                        <option
                                            value="<?= $fabricante['codigoFabricante'] ?>"
                                            <?= $fabricante['codigoFabricante'] == $celularEditar->getCodigoFabricante() ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($fabricante['fabricante']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Marca</label>
                                <select class="form-select" name="codigoMarca" required>
                                    <?php foreach ($marcas as $marca): ?>
                                        <option
                                            value="<?= $marca['codigoMarca'] ?>"
                                            <?= $marca['codigoMarca'] == $celularEditar->getCodigoMarca() ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($marca['marca']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Modelo</label>
                                <select class="form-select" name="codigoModelo" required>
                                    <?php foreach ($modelos as $modelo): ?>
                                        <option
                                            value="<?= $modelo['codigoModelo'] ?>"
                                            <?= $modelo['codigoModelo'] == $celularEditar->getCodigoModelo() ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($modelo['modelo']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Cor</label>
                                <select class="form-select" name="codigoCor" required>
                                    <?php foreach ($cores as $cor): ?>
                                        <option
                                            value="<?= $cor['codigoCor'] ?>"
                                            <?= $cor['descricao'] == $celularEditar->getDescricaoCor() ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cor['descricao']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Preco</label>
                                <input class="form-control" type="text" name="preco" value="<?= htmlspecialchars($celularEditar->getPreco()) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ano de Fabrico</label>
                                <input class="form-control" type="text" name="anoDeFabrico" value="<?= htmlspecialchars($celularEditar->getAnoDeFabrico()) ?>" required>
                            </div>
                            <div class="alert alert-light d-flex gap-2 small mt-2 mb-0">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>
                                    Tem a certeza de que pretende guardar
                                    as alterações desta celular?
                                </span>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="cadastroDeCelular.php" class="btn btn-sm btn-light border"> Cancelar </a>
                                <button type="submit" name="guardarEdicao" class="btn btn-sm btn-danger"> Guardar alterações </button>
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