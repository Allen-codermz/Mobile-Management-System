<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/../../auth/log.php';
require_once __DIR__ . '/../../auth/auth.php';

require_once __DIR__ . '/../../config/conexao.php';
require_once __DIR__ . '/../../auth/permissoes.php';

require_once __DIR__ . '/../../model/continente.php';
require_once __DIR__ . '/../../controller/ControllerContinente.php';

exigirPermissao('continentes.listar');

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


$continenteController = new ControllerContinente($conexao);

$mensagem = '';
$tipoMensagem = '';


// CREATE
if (isset($_POST['salvar'])) {
    if (podeAdicionar('continentes.criar')) {
        $nome = trim($_POST['continente'] ?? '');
        if ($nome !== '') {
            $continente = new ModelContinente(null, $nome);
            if ($continenteController->criar($continente)) {
                registrarLog("CRIAR", "Criou o continente: " . $nome);
                header("Location: cadastroDeContinente.php?sucesso=criado");
                exit;
            } else {
                $mensagem = "Não foi possível adicionar o continente. Verifique se já existe.";
                $tipoMensagem = "erro";
            }
        } else {
            $mensagem = "O nome do continente é obrigatório.";
            $tipoMensagem = "erro";
        }
    }
}


// UPDATE
if (isset($_POST['guardarEdicao'])) {
    if (podeEditar('continentes.editar')) {
        $id = (int) ($_POST['id'] ?? 0);
        $nome = trim($_POST['continente'] ?? '');
        if ($id > 0 && $nome !== '') {
            $continente = new ModelContinente($id, $nome);
            if ($continenteController->editar($continente)) {
                registrarLog("EDITAR", "Editou o continente: " . $nome);
                header("Location: cadastroDeContinente.php?sucesso=editado");
                exit;
            } else {
                $mensagem = "Não foi possível editar. O nome pode já estar registado.";
                $tipoMensagem = "erro";
            }
        } else {
            $mensagem = "Preencha o nome do continente.";
            $tipoMensagem = "erro";
        }
    }
}


// DELETE
if (isset($_POST['apagar'])) {
    if (podeApagar('continentes.apagar')) {
        $id = (int) ($_POST['id'] ?? 0);
        $continente = $continenteController->encontraId($id);
        if ($continente !== null) {
            if ($continenteController->remover($id)) {
                registrarLog("APAGAR", "Apagou o continente: " . $continente->getnome());
                header("Location: cadastroDeContinente.php?sucesso=apagado");
                exit;
            } else {
                $mensagem = "Não foi possível apagar. Verifique se existem países associados.";
                $tipoMensagem = "erro";
            }
        }
    }
}


// Mensagens após redirecionamento
if (isset($_GET['sucesso'])) {
    switch ($_GET['sucesso']) {
        case 'criado':
            $mensagem = "Continente adicionado com sucesso!";
            break;

        case 'editado':
            $mensagem = "Continente actualizado com sucesso!";
            break;

        case 'apagado':
            $mensagem = "Continente apagado com sucesso!";
            break;
    }

    $tipoMensagem = "sucesso";
}


// Continente selecionado para edição
$continenteEditar = null;

if (isset($_GET['editar']) && isset($_GET['id']) && podeEditar('continentes.editar')) {
    $continenteEditar = $continenteController->encontraId(
        (int) $_GET['id']
    );
}


// Continente selecionado para eliminação
$continenteApagar = null;

if (isset($_GET['apagar']) && isset($_GET['id']) && podeApagar('continentes.apagar')) {
    $continenteApagar = $continenteController->encontraId(
        (int) $_GET['id']
    );
}


// Pesquisa feita em PHP
$continentes = $continenteController->listar();
$pesquisa = trim($_GET['q'] ?? '');
$resultados = [];
foreach ($continentes as $itemContinente) {
    if (
        $pesquisa === '' ||
        stripos($itemContinente->getnome(), $pesquisa) !== false ||
        stripos((string) $itemContinente->getcodigoContinente(), $pesquisa) !== false
    ) {
        $resultados[] = $itemContinente;
    }
}

?>


<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Continentes | Gestão de Celulares</title>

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

                <a href="../pages/cadastroDeContinente.php" class="nav-link d-flex align-items-center gap-3 active">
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
                    <h1 class="h2 fw-bold">Continentes</h1>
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


            <!-- FORMULÁRIO -->
            <section class="card shadow-sm rounded-4 p-4 mb-4">

                <form method="post">

                    <?php if ($continenteEditar !== null): ?>
                        <input type="hidden" name="id" value="<?= $continenteEditar->getcodigoContinente() ?>">
                    <?php endif; ?>


                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="continente"> Nome do continente </label>
                        <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-earth-africa"></i></span>
<input class="form-control" type="text" id="continente" name="continente" placeholder="Ex: África" maxlength="100"
                                value="<?= $continenteEditar !== null ? htmlspecialchars($continenteEditar->getnome()) : '' ?>" required>
</div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-2">
                        <a href="cadastroDeContinente.php" class="btn btn-light border"> <i class="fa-solid fa-eraser"></i> Limpar </a>
                        <?php if ($continenteEditar !== null): ?>
                            <button type="submit" name="guardarEdicao" class="btn btn-primary"> <i class="fa-solid fa-rotate"></i> Actualizar </button>
                        <?php elseif (podeAdicionar('continentes.criar')): ?>
                            <button type="submit" name="salvar" class="btn btn-primary"> <i class="fa-solid fa-plus"></i> Adicionar continente </button>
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
<input class="form-control" type="text" name="q" placeholder="Pesquisar continente..." autocomplete="off"
                                value="<?= htmlspecialchars($pesquisa) ?>">
</div>
</div>

                        <div class="col-auto"><button type="submit" class="btn btn-primary"> <i class="fa-solid fa-magnifying-glass"></i> Pesquisar </button></div>

                        <?php if ($pesquisa !== ''): ?>
                            <a href="cadastroDeContinente.php" class="btn btn-light border"> <i class="fa-solid fa-xmark"></i> Limpar </a>
                        <?php endif; ?>
                    </form>

                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-uppercase small text-primary">ID</th>
                                <th class="text-uppercase small text-primary">Continente</th>
                                <th class="text-uppercase small text-primary">Ações</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($resultados) > 0): ?>
                                <?php foreach ($resultados as $itemContinente): ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-light text-primary fs-6">
                                                #<?= $itemContinente->getcodigoContinente() ?>
                                            </span>
                                        </td>

                                        <td class="fw-semibold text-body">
                                            <?= htmlspecialchars($itemContinente->getnome()) ?>
                                        </td>

                                        <td>

                                            <div class="d-flex align-items-center gap-2">
                                                <?php if (podeEditar('continentes.editar')): ?>
                                                    <form method="get">
                                                        <input type="hidden" name="id" value="<?= $itemContinente->getcodigoContinente() ?>">

                                                        <button type="submit" name="editar" class="btn btn-sm btn-outline-primary"> 
                                                            <i class="fa-solid fa-pen"></i> Editar </button>
                                                    </form>
                                                <?php endif; ?>

                                                <?php if (podeApagar('continentes.apagar')): ?>
                                                    <form method="get">
                                                        <input type="hidden" name="id" value="<?= $itemContinente->getcodigoContinente() ?>">
                                                        <button type="submit" name="apagar" class="btn btn-sm btn-outline-danger"> 
                                                            <i class="fa-solid fa-trash"></i> Apagar </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-secondary p-5">
                                        Nenhum continente encontrado.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>


            <?php if ($continenteApagar !== null): ?>
                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content rounded-4 p-4">
                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Apagar continente</h2>
<p class="text-secondary small mb-0">Confirme os dados antes de continuar.</p>
</div>
<a href="cadastroDeContinente.php" class="btn-close" aria-label="Fechar"></a>
</div>

                        <div>
                            <div class="mb-3">
                                <label class="form-label">ID</label>
                                <input class="form-control" type="text" value="#<?= $continenteApagar->getcodigoContinente() ?>" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Continente</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($continenteApagar->getnome()) ?>" disabled>
                            </div>
                        </div>


                        <div class="alert alert-light d-flex gap-2 small mt-2 mb-0">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>
                                Tem a certeza de que pretende eliminar este continente?
                                A operação poderá falhar se existirem países associados.
                            </span>
                        </div>


                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="cadastroDeContinente.php" class="btn btn-sm btn-light border"> Cancelar </a>
                            <form method="post">
                                <input type="hidden" name="id" value="<?= $continenteApagar->getcodigoContinente() ?>">
                                <button type="submit" name="apagar" class="btn btn-sm btn-danger"> <i class="fa-solid fa-trash">
                                </i> Confirmar eliminação </button>
                            </form>
                        </div>
                    </div>
                </div>
</div>
            <?php endif; ?>


            <?php if ($continenteEditar !== null): ?>
                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content rounded-4 p-4">
                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Editar continente</h2>
<p class="text-secondary small mb-0">Altere o nome do continente abaixo.</p>
</div>
<a href="cadastroDeContinente.php" class="btn-close" aria-label="Fechar"></a>
</div>

                        <form method="post" class="formulario-modal">
                            <div class="mb-3">
                                <label class="form-label" for="continenteEditar"> ID </label>
                                <input class="form-control" type="text" name="id" value="<?= $continenteEditar->getcodigoContinente() ?> " disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="continenteEditar"> Nome do continente </label>
                                <input class="form-control" type="text" id="continenteEditar" name="continente" 
                                value="<?= htmlspecialchars($continenteEditar->getnome()) ?>" maxlength="100" required>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="cadastroDeContinente.php" class="btn btn-sm btn-light border"> Cancelar </a>
                                <button type="submit" name="guardarEdicao" class="btn btn-primary"> <i class="fa-solid fa-floppy-disk">
                                </i> Guardar alterações </button>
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