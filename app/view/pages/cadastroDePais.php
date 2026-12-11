<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../auth/log.php';
require_once __DIR__ . '/../../auth/auth.php';

require_once __DIR__ . '/../../config/conexao.php';
require_once __DIR__ . '/../../auth/permissoes.php';


require_once __DIR__ . '/../../model/pais.php';
require_once __DIR__ . '/../../controller/ControllerPais.php';


$nomeUsuario = $_SESSION['nome'];
$apelidoUsuario = $_SESSION['apelido'];
$codigoPerfil = (int) $_SESSION['codigoPerfil'];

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


$paisController = new ControllerPais($conexao);

$mensagem = '';
$tipoMensagem = '';


// CREATE
if (isset($_POST['salvar'])) {
    if (podeAdicionar('paises.criar')) {
        $nome = trim($_POST['pais'] ?? '');
        $codigoContinente = (int) ($_POST['codigoContinente'] ?? 0);

        if ($nome !== '' && $codigoContinente > 0) {

            $pais = new ModelPais(
                null,
                $nome,
                $codigoContinente
            );

            if ($paisController->criar($pais)) {

                registrarLog(
                    "CRIAR",
                    "Criou o país: " . $nome
                );

                header("Location: cadastroDePais.php?sucesso=criado");
                exit;
            } else {
                $mensagem = "Não foi possível adicionar o país. Verifique se já existe nesse continente.";
                $tipoMensagem = "erro";
            }
        } else {
            $mensagem = "Preencha o nome do país e selecione um continente.";
            $tipoMensagem = "erro";
        }
    }
}


// UPDATE
if (isset($_POST['guardarEdicao'])) {
    if (podeEditar('paises.editar')) {
        $id = (int) ($_POST['id'] ?? 0);
        $nome = trim($_POST['pais'] ?? '');
        $codigoContinente = (int) ($_POST['codigoContinente'] ?? 0);
        if ($id > 0 && $nome !== '' && $codigoContinente > 0) {
            $pais = new ModelPais(
                $id,
                $nome,
                $codigoContinente
            );
            if ($paisController->editar($pais)) {
                registrarLog(
                    "EDITAR",
                    "Editou o país: " . $nome
                );
                header("Location: cadastroDePais.php?sucesso=editado");
                exit;
            } else {
                $mensagem = "Não foi possível editar. Verifique se o país já existe nesse continente.";
                $tipoMensagem = "erro";
            }
        } else {
            $mensagem = "Preencha todos os campos.";
            $tipoMensagem = "erro";
        }
    }
}


// DELETE
if (isset($_POST['apagar'])) {

    if (podeApagar('paises.apagar')) {

        $id = (int) ($_POST['id'] ?? 0);
        $paisApagar = $paisController->encontraId($id);

        if ($paisApagar !== null) {

            if ($paisController->remover($id)) {

                registrarLog(
                    "APAGAR",
                    "Apagou o país: " . $paisApagar->getnome()
                );

                header("Location: cadastroDePais.php?sucesso=apagado");
                exit;
            } else {
                $mensagem = "Não foi possível apagar este país. Pode estar associado a um fabricante.";
                $tipoMensagem = "erro";
            }
        } else {
            $mensagem = "O país selecionado não foi encontrado.";
            $tipoMensagem = "erro";
        }
    }
}


// Mensagens após redirecionamento
if (isset($_GET['sucesso'])) {
    switch ($_GET['sucesso']) {
        case 'criado':
            $mensagem = "País adicionado com sucesso!";
            break;
        case 'editado':
            $mensagem = "País actualizado com sucesso!";
            break;
        case 'apagado':
            $mensagem = "País apagado com sucesso!";
            break;
    }
    $tipoMensagem = 'sucesso';
}

$continentes = $paisController->listarContinentes();
$paises = $paisController->listar();

$pesquisa = trim($_GET['q'] ?? '');
$resultados = [];

foreach ($paises as $itemPais) {

    if (
        $pesquisa === '' ||
        stripos($itemPais->getnome(), $pesquisa) !== false ||
        stripos($itemPais->getNomeContinente(), $pesquisa) !== false ||
        stripos((string) $itemPais->getcodigoPais(), $pesquisa) !== false
    ) {
        $resultados[] = $itemPais;
    }
}


// País selecionado para edição
$paisEditar = null;

if (isset($_GET['editar'], $_GET['id']) && podeEditar('paises.editar')) {
    $paisEditar = $paisController->encontraId(
        (int) $_GET['id']
    );
}


// País selecionado para eliminação
$paisSelecionado = null;

if (isset($_GET['apagar'], $_GET['id']) && podeApagar('paises.apagar')) {
    $paisSelecionado = $paisController->encontraId(
        (int) $_GET['id']
    );
}

?>


<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Países | Gestão de Celulares</title>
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

                <a href="../pages/cadastroDePais.php" class="nav-link d-flex align-items-center gap-3 active">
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
                    <h1 class="h2 fw-bold">Países</h1>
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


            <?php if ($mensagem !== ''): ?>
                <div class="alert alert-<?= $tipoMensagem === 'sucesso' ? 'success' : 'danger' ?> d-flex align-items-center gap-2">
                    <?= htmlspecialchars($mensagem) ?>
                </div>
            <?php endif; ?>


            <section class="card shadow-sm rounded-4 p-4 mb-4">
                <form action="cadastroDePais.php" method="post">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="codigoContinente">Continente</label>
                            <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-earth-africa"></i></span>
<select class="form-select" name="codigoContinente" id="codigoContinente" required>
                                    <option value="">Selecione o continente</option>
                                    <?php foreach ($continentes as $continente): ?>
                                        <option value="<?= (int) $continente['codigoContinente'] ?>">
                                            <?= htmlspecialchars($continente['continente']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="pais">Nome do país</label>
                            <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-location-dot"></i></span>
<input class="form-control" type="text" id="pais" name="pais" placeholder="Ex: Moçambique" maxlength="100" required>
</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-2">
                        <a href="cadastroDePais.php" class="btn btn-light border"> <i class="fa-solid fa-eraser"></i> Limpar </a>

                        <?php if (podeAdicionar('paises.criar')): ?>
                            <button type="submit" name="salvar" class="btn btn-primary"> <i class="fa-solid fa-plus"></i> Adicionar país </button>
                        <?php endif; ?>
                    </div>

                </form>

            </section>


            <!-- PESQUISA E LISTAGEM -->
            <section>
                <div class="table-responsive mt-3">
                    <form method="get" class="row g-2 align-items-center mb-3">
                        <div class="col-12 col-md-6 col-lg-4">
<div class="input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-magnifying-glass"></i></span>
<input class="form-control" type="text" name="q" placeholder="Pesquisar país ou continente..." autocomplete="off" 
                            value="<?= htmlspecialchars($pesquisa) ?>">
</div>
</div>
                        <div class="col-auto"><button type="submit" class="btn btn-primary"> <i class="fa-solid fa-magnifying-glass"></i> Pesquisar </button></div>
                        <?php if ($pesquisa !== ''): ?>
                            <a href="cadastroDePais.php" class="btn btn-light border"> <i class="fa-solid fa-xmark"></i> Limpar </a>
                        <?php endif; ?>
                    </form>

                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-uppercase small text-primary">ID</th>
                                <th class="text-uppercase small text-primary">País</th>
                                <th class="text-uppercase small text-primary">Continente</th>
                                <th class="text-uppercase small text-primary">Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (count($resultados) > 0): ?>
                                <?php foreach ($resultados as $itemPais): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-light text-primary fs-6">
                                                #<?= (int) $itemPais->getcodigoPais() ?>
                                            </span>
                                        </td>

                                        <td class="fw-semibold text-body">
                                            <?= htmlspecialchars($itemPais->getnome()) ?>
                                        </td>

                                        <td>
                                            <span class="text-secondary small d-inline-flex align-items-center gap-2">
                                                <i class="fa-solid fa-earth-africa"></i>
                                                <?= htmlspecialchars($itemPais->getNomeContinente()) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center gap-2">

                                                <?php if (podeEditar('paises.editar')): ?>
                                                    <form method="get">
                                                        <input type="hidden" name="id" value="<?= (int) $itemPais->getcodigoPais() ?>">

                                                        <button type="submit" name="editar" value="1" class="btn btn-sm btn-outline-primary"> 
                                                            <i class="fa-solid fa-pen"></i> Editar </button>
                                                    </form>
                                                <?php endif; ?>

                                                <?php if (podeApagar('paises.apagar')): ?>
                                                    <form method="get">
                                                        <input type="hidden" name="id" value="<?= (int) $itemPais->getcodigoPais() ?>">
                                                        <button type="submit" name="apagar" value="1" class="btn btn-sm btn-outline-danger">
                                                            <i class="fa-solid fa-trash"></i> Apagar </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-secondary p-5">
                                        Nenhum país encontrado.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>


            <!-- MODAL DE EDIÇÃO -->
            <?php if ($paisEditar !== null): ?>
                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content rounded-4 p-4">
                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Editar país</h2>
<p class="text-secondary small mb-0">Altere o nome ou o continente associado.</p>
</div>
<a href="cadastroDePais.php" class="btn-close" aria-label="Fechar"></a>
</div>

                        <form method="post" action="cadastroDePais.php">
                            <input type="hidden" name="id" value="<?= (int) $paisEditar->getcodigoPais() ?>">

                            <div class="mb-3">
                                <label class="form-label" for="paisEditar">Nome do país</label>
                                <input class="form-control" type="text" id="paisEditar" name="pais" 
                                value="<?= htmlspecialchars($paisEditar->getnome()) ?>" maxlength="100" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="continenteEditar">Continente</label>

                                <select class="form-select" id="continenteEditar" name="codigoContinente" required>
                                    <?php foreach ($continentes as $continente): ?>
                                        <option
                                            value="<?= (int) $continente['codigoContinente'] ?>"
                                            <?= (int) $continente['codigoContinente'] ===
                                                (int) $paisEditar->getcodigoContinente()
                                                ? 'selected'
                                                : '' ?>>
                                            <?= htmlspecialchars($continente['continente']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>


                            <div class="d-flex justify-content-end gap-2 mt-4">

                                <a href="cadastroDePais.php" class="btn btn-sm btn-light border">
                                    Cancelar
                                </a>

                                <button
                                    type="submit"
                                    name="guardarEdicao"
                                    class="btn btn-sm btn-danger">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    Guardar alterações
                                </button>

                            </div>

                        </form>

                    </div>

                </div>
</div>

            <?php endif; ?>


            <!-- MODAL DE ELIMINAÇÃO -->
            <?php if ($paisSelecionado !== null): ?>
                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content rounded-4 p-4">
                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Apagar país</h2>
<p class="text-secondary small mb-0">Confirme os dados antes de continuar.</p>
</div>
<a href="cadastroDePais.php" class="btn-close" aria-label="Fechar"></a>
</div>

                        <div>
                            <div class="mb-3">
                                <label class="form-label">ID</label>
                                <input class="form-control" type="text" value="#<?= (int) $paisSelecionado->getcodigoPais() ?>" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">País</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($paisSelecionado->getnome()) ?>" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Continente</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($paisSelecionado->getNomeContinente()) ?>" disabled>
                            </div>
                        </div>
                        <div class="alert alert-light d-flex gap-2 small mt-2 mb-0">
                            <i class="fa-solid fa-triangle-exclamation"></i>

                            <span>
                                Tem a certeza de que pretende eliminar este país?
                                A operação poderá falhar se existirem fabricantes associados.
                            </span>
                        </div>


                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <a href="cadastroDePais.php" class="btn btn-sm btn-light border">
                                Cancelar
                            </a>

                            <form method="post" action="cadastroDePais.php">

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $paisSelecionado->getcodigoPais() ?>">

                                <button
                                    type="submit"
                                    name="apagar"
                                    class="btn btn-sm btn-danger">
                                    <i class="fa-solid fa-trash"></i>
                                    Confirmar eliminação
                                </button>

                            </form>

                        </div>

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