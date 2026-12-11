<?php

require_once __DIR__ . '/../../auth/log.php';
require_once __DIR__ . '/../../auth/auth.php';

require_once __DIR__ . '/../../config/conexao.php';
require_once __DIR__ . '/../../auth/permissoes.php';

require_once __DIR__ . '/../../model/fabricante.php';
require_once __DIR__ . '/../../controller/ControllerFabricante.php';

exigirPermissao('fabricantes.listar');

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


$fabricanteController = new ControllerFabricante($conexao);

$fabricantes = $fabricanteController->listar();
$pesquisa = trim($_GET['q'] ?? '');
$resultados = [];
foreach ($fabricantes as $itemFabricante) {
    if (
        $pesquisa === '' ||
        stripos($itemFabricante->getNome(), $pesquisa) !== false ||
        stripos($itemFabricante->getPais(), $pesquisa) !== false ||
        stripos($itemFabricante->getContinente(), $pesquisa) !== false
    ) {
        $resultados[] = $itemFabricante;
    }
}
$paises = array();
$continetes = $fabricanteController->listarContinentes();
// CREATE
if (isset($_POST['salvar'])) {
    exigirPermissao('fabricantes.criar');
    $nome = trim($_POST['nome'] ?? '');
    $codigoPais = (int) ($_POST['codigoPais'] ?? 0);
    if ($nome === '' || $codigoPais <= 0) {
        $_SESSION['mensagem'] = [
            'tipo' => 'erro',
            'texto' => 'Preenche todos os campos correctamente.'
        ];
    } else {
        $fabricante = new Fabricante(null, $nome, $codigoPais, null, null, null);
        if ($fabricanteController->criar($fabricante)) {
            registrarLog("CRIAR", "Criou o fabricante: " . $nome);
            $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Fabricante registado com sucesso!'];
        } else {
            $_SESSION['mensagem'] = ['tipo' => 'erro', 'texto' => 'Não foi possível registar o fabricante. Verifica se já existe.'];
        }
    }
    header("Location: cadastroDeFabricante.php");
    exit;
}


// DELETE
if (isset($_POST['apagar'])) {
    exigirPermissao('fabricantes.apagar');
    $id = (int) ($_POST['id'] ?? 0);
    $fabricante = $fabricanteController->encontraId($id);
    if ($fabricante && $fabricanteController->remover($id)) {
        registrarLog("APAGAR", "Apagou o fabricante: " . $fabricante->getNome());
        $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Fabricante apagado com sucesso!'];
    } else {
        $_SESSION['mensagem'] = ['tipo' => 'erro', 'texto' => 'Não foi possível apagar o fabricante.'];
    }
    header("Location: cadastroDeFabricante.php");
    exit;
}

//

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $fabricanteEncontrado = $fabricanteController->encontraId($id);
    if ($fabricanteEncontrado) {
        $paises = $fabricanteController->listarPaises(
            $conexao,
            $fabricanteEncontrado->getCodigoContinente()
        );
    }
}

if (isset($_GET['codigoContinente'])) {
    $codigoContinente = $_GET['codigoContinente'];
    $paises = $fabricanteController->listarPaises($conexao, $codigoContinente);
}

$fabricanteSelecionado = null;
if (isset($_GET['apagar'], $_GET['id'])) {
    $id = (int) $_GET['id'];
    $fabricanteSelecionado = $fabricanteController->encontraId($id);
}

$fabricanteEditar = null;
if (isset($_GET['editar']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $fabricanteEditar = $fabricanteController->encontraId($id);
}


// UPDATE
if (isset($_POST['guardarEdicao'])) {

    exigirPermissao('fabricantes.editar');
    $id = (int) ($_POST['id'] ?? 0);
    $nome = trim($_POST['nome'] ?? '');
    $codigoPais = (int) ($_POST['codigoPais'] ?? 0);
    if ($id <= 0 || $nome === '' || $codigoPais <= 0) {
        $_SESSION['mensagem'] = ['tipo' => 'erro', 'texto' => 'Dados inválidos. Verifica os campos.'];
    } else {
        $fabricante = new Fabricante($id, $nome, $codigoPais, null, null, null);
        if ($fabricanteController->editar($fabricante)) {
            registrarLog("EDITAR", "Editou o fabricante: " . $nome);
            $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Fabricante actualizado com sucesso!'];
        } else {
            $_SESSION['mensagem'] = ['tipo' => 'erro', 'texto' => 'Não foi possível actualizar o fabricante.'];
        }
    }
    header("Location: cadastroDeFabricante.php");
    exit;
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

                <a href="#" class="nav-link d-flex align-items-center gap-3 active">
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
                    <h1 class="h2 fw-bold">Fabricantes</h1>
                </div>
                <div class="d-flex align-items-center gap-3">
<i class="fa-solid fa-user text-primary fs-5"></i>
<div class="d-flex flex-column lh-sm">
<strong class="small"> <?= htmlspecialchars($nomeUsuario . ' ' . $apelidoUsuario) ?> </strong>
<span class="small text-secondary"> <?= htmlspecialchars($nomePerfil) ?> </span>
</div>
</div>
            </header>

            <?php if ($mensagem !== null): ?>

                <div class="alert alert-<?= $mensagem['tipo'] === 'sucesso' ? 'success' : 'danger' ?> d-flex align-items-center gap-2" role="status" aria-live="polite">
                    <?php if ($mensagem['tipo'] === 'sucesso'): ?>
                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    <?php elseif ($mensagem['tipo'] === 'erro'): ?>
                        <i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>
                    <?php else: ?>
                        <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                    <?php endif; ?>
                    <span> <?= htmlspecialchars($mensagem['texto'], ENT_QUOTES, 'UTF-8') ?> </span>
                </div>
            <?php endif; ?>

            <section class="card shadow-sm rounded-4 p-4 mb-4">
                <form method="get">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="codigoContinente"> Continente</label>
                        <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-earth-africa"></i></span>
<select class="form-select" name="codigoContinente" id="codigoContinente" onchange="this.form.submit()">
                                <option value=""> Selecione o continente</option>
                                <?php foreach ($continetes as $continente) { ?>
                                    <option value="<?= $continente['codigoContinente']; ?>" <?= isset($_GET['codigoContinente']) && $_GET['codigoContinente'] == $continente['codigoContinente'] ? 'selected' : ''; ?>> <?= $continente['continente']; ?> </option>
                                <?php } ?>
                            </select>
</div>
                    </div>
                </form>

                <form action="" method="post">
                    <input type="hidden" name="id" value="<?= isset($fabricante) ? $fabricante->getCodigoFabricante() : ''; ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="codigoPais">País de origem</label>
                            <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-location-dot"></i></span>
<select class="form-select" name="codigoPais" id="codigoPais" required>
                                    <option value="">Selecione o país</option>
                                    <?php foreach ($paises as $pais) { ?>
                                        <option
                                            value="<?= $pais['codigoPais']; ?>"
                                            <?= isset($fabricante) && $fabricanteEditar->getCodigoPais() == $pais['codigoPais'] ? 'selected' : ''; ?>> <?= $pais['pais']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fabricante">Fabricante</label>
                            <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-building"></i></span>
<input class="form-control" type="text" id="fabricante" name="nome" placeholder="Ex: Samsung Eletronics" value="<?= isset($fabricante) ? $fabricanteEditar->getNome() : ''; ?>" required>
</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-2">
                        <button type="reset" class="btn btn-light border">
                            <i class="fa-solid fa-eraser"></i>
                            Limpar
                        </button>
                        <?php if (isset($fabricante)): ?>
                            <?php if (podeEditar('fabricantes.editar')): ?>
                                <button type="submit" name="actualizar" class="btn btn-primary">
                                    <i class="fa-solid fa-rotate"></i>
                                    Actualizar
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <?php if (podeAdicionar('fabricantes.criar')): ?>
                                <button type="submit" name="salvar" class="btn btn-primary">
                                    <i class="fa-solid fa-plus"></i>
                                    Adicionar fabricante
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </form>
            </section>


            <section>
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
                                <th class="text-uppercase small text-primary">Fabricante</th>
                                <th class="text-uppercase small text-primary">País</th>
                                <th class="text-uppercase small text-primary">Continente</th>
                                <th class="text-uppercase small text-primary">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (count($resultados) > 0) {
                                foreach ($resultados as $fabricante) {
                                    $botaoEditar = "";
                                    $botaoApagar = "";
                                    if (podeEditar('fabricantes.editar')) {
                                        $botaoEditar = "
                                    <form method='get'>
                                    <input type='hidden' name='id' value='{$fabricante->getCodigoFabricante()}'>
                                    <button type='submit' name='editar' class='btn btn-sm btn-outline-primary'> <i class='fa-solid fa-pen'></i> Editar </button>
                                    </form>";
                                    }
                                    if (podeApagar('fabricantes.apagar')) {
                                        $botaoApagar = "
                                    <form method='get'>
                                    <input type='hidden' name='id' value='{$fabricante->getCodigoFabricante()}'>
                                    <button type='submit' name='apagar' class='btn btn-sm btn-outline-danger'> <i class='fa-solid fa-trash'></i> Apagar </button>
                                    </form>";
                                    }
                                    echo "
                    <tr>
                        <td>
                            <span class='badge bg-light text-primary fs-6'>
                                #{$fabricante->getCodigoFabricante()}
                            </span>
                        </td>
                        <td class='fw-semibold text-body'>
                            {$fabricante->getNome()}
                        </td>
                        <td>
                            <span class='text-secondary small d-inline-flex align-items-center gap-2'>
                                <i class='fa-solid fa-location-dot'></i>
                                {$fabricante->getPais()}
                            </span>
                        </td>
                        <td>
                            <span class='text-secondary small d-inline-flex align-items-center gap-2'>
                                <i class='fa-solid fa-earth-africa'></i>
                                {$fabricante->getContinente()}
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
                    <td colspan='5' class='text-center text-secondary p-5'>
                        <img src='../images/file-searching-animate.svg' alt='' width=400px>
                    </td>
                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php if ($fabricanteSelecionado !== null): ?>
                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content rounded-4 p-4">
                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Apagar fabricante</h2>
<p class="text-secondary small mb-0">Confirme os dados antes de continuar.</p>
</div>
<a href="cadastroDeFabricante.php" class="btn-close" aria-label="Fechar"></a>
</div>
                        <div>
                            <div class="mb-3">
                                <label class="form-label">ID</label>
                                <input class="form-control" type="text" value="#<?= $fabricanteSelecionado->getCodigoFabricante() ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Fabricante</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($fabricanteSelecionado->getNome()) ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">País</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($fabricanteSelecionado->getPais()) ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Continente</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($fabricanteSelecionado->getContinente()) ?>" disabled>
                            </div>
                        </div>
                        <div class="alert alert-light d-flex gap-2 small mt-2 mb-0">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>
                                Tem a certeza de que pretende eliminar
                                este fabricante?
                            </span>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="cadastroDeFabricante.php" class="btn btn-sm btn-light border"> Cancelar </a>
                            <form method="post">
                                <input type="hidden" name="id" value="<?= $fabricanteSelecionado->getCodigoFabricante() ?>">
                                <button type="submit" name="apagar" class="btn btn-sm btn-danger"> <i class="fa-solid fa-trash"></i> Confirmar eliminação </button>
                            </form>
                        </div>
                    </div>
                </div>
</div>
            <?php endif; ?>


            <?php if ($fabricanteEditar !== null): ?>
                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content rounded-4 p-4">
                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Editar fabricante</h2>
<p class="text-secondary small mb-0">Confirme os dados antes de continuar.</p>
</div>
<a href="cadastroDeFabricante.php" class="btn-close" aria-label="Fechar"></a>
</div>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $fabricanteEditar->getCodigoFabricante() ?>">
                            <div class="mb-3">
                                <label class="form-label">ID</label>
                                <input class="form-control" type="text" value="<?= $fabricanteEditar->getCodigoFabricante() ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Fabricante</label>
                                <input class="form-control" type="text" name="nome" value="<?= htmlspecialchars($fabricanteEditar->getNome()) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">País</label>
                                <select class="form-select" name="codigoPais" required>
                                    <?php foreach ($paises as $pais): ?>
                                        <option
                                            value="<?= $pais['codigoPais'] ?>"
                                            <?= $pais['codigoPais'] == $fabricanteEditar->getCodigoPais() ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($pais['pais']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Continente</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($fabricanteEditar->getContinente()) ?>" disabled>
                            </div>
                            <div class="alert alert-light d-flex gap-2 small mt-2 mb-0">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>
                                    Tem a certeza de que pretende editar
                                    este fabricante?
                                </span>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="cadastroDeFabricante.php" class="btn btn-sm btn-light border"> Cancelar </a>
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