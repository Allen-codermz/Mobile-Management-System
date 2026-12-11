<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../auth/auth.php';
require_once __DIR__ . '/../../auth/permissoes.php';

require_once __DIR__ . '/../../config/conexao.php';
require_once __DIR__ . '/../../model/perfil.php';
require_once __DIR__ . '/../../controller/ControllerPerfil.php';

exigirGestaoUsuarios();

$controllerPerfil = new ControllerPerfil($conexao);

$mensagem = '';
$tipoMensagem = '';
$erro = '';

$modalCriar = isset($_GET['criar']);
$perfilEditar = null;
$perfilApagar = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['criarPerfil'])) {

        $nome = trim($_POST['nome'] ?? '');
        $permissoes = $_POST['permissoes'] ?? [];

        if ($nome === '' || strlen($nome) > 30) {
            $erro = 'O nome é obrigatório e não pode exceder 30 caracteres.';
            $modalCriar = true;
        } else {

            $perfil = new Perfil(null, $nome);

            if ($controllerPerfil->criar($perfil, $permissoes)) {
                header('Location: cadastroDePerfil.php?criado=1');
                exit;
            }

            $erro = 'Não foi possível criar o perfil. Verifica o nome e as permissões.';
            $modalCriar = true;
        }
    }

    if (isset($_POST['guardarEdicao'])) {

        $id = filter_input(INPUT_POST, 'codigoPerfil', FILTER_VALIDATE_INT);
        $nome = trim($_POST['nome'] ?? '');
        $permissoes = $_POST['permissoes'] ?? [];

        if (!$id || $id <= 0) {
            $erro = 'Perfil inválido.';
        } elseif ($nome === '' || strlen($nome) > 30) {
            $erro = 'O nome é obrigatório e não pode exceder 30 caracteres.';
            $perfilEditar = $controllerPerfil->encontrarId($id);
        } else {

            $perfil = new Perfil($id, $nome);

            if ($controllerPerfil->editar($perfil, $permissoes)) {
                header('Location: cadastroDePerfil.php?editado=1');
                exit;
            }

            $erro = 'Não foi possível editar o perfil. Verifica o nome e as permissões.';
            $perfilEditar = $controllerPerfil->encontrarId($id);
        }
    }

    // Confirmar eliminação
    if (isset($_POST['confirmarApagar'])) {

        $id = filter_input(INPUT_POST, 'codigoPerfil', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            $erro = 'Perfil inválido.';
        } elseif ($controllerPerfil->remover($id)) {
            header('Location: cadastroDePerfil.php?apagado=1');
            exit;
        } else {
            $erro = 'Não foi possível eliminar o perfil. Pode estar associado a utilizadores.';
            $perfilApagar = $controllerPerfil->encontrarId($id);
        }
    }
}

if (isset($_GET['criado'])) {
    $mensagem = 'Perfil criado com sucesso.';
    $tipoMensagem = 'sucesso';
} elseif (isset($_GET['editado'])) {
    $mensagem = 'Perfil actualizado com sucesso.';
    $tipoMensagem = 'sucesso';
} elseif (isset($_GET['apagado'])) {
    $mensagem = 'Perfil eliminado com sucesso.';
    $tipoMensagem = 'sucesso';
}

if (isset($_GET['editar']) && $perfilEditar === null) {

    $id = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $perfilEditar = $controllerPerfil->encontrarId($id);
    }
}

if (isset($_GET['apagar']) && $perfilApagar === null) {

    $id = filter_input(INPUT_GET, 'apagar', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $perfilApagar = $controllerPerfil->encontrarId($id);
    }
}

$perfis = $controllerPerfil->listar();
$permissoesDisponiveis = $controllerPerfil->listarPermissoes();

$permissoesPorModulo = [];

foreach ($permissoesDisponiveis as $permissao) {
    $modulo = $permissao['modulo'] ?: 'Outros';
    $permissoesPorModulo[$modulo][] = $permissao;
}

$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    $perfis = array_filter($perfis, function ($perfil) use ($q) {
        return stripos($perfil->getNome(), $q) !== false
            || stripos((string) $perfil->getCodigoPerfil(), $q) !== false;
    });

    $perfis = array_values($perfis);
}

$permissoesPerfilEditar = [];

if ($perfilEditar !== null) {
    $permissoesPerfilEditar = $controllerPerfil->listarPermissoesPerfil(
        $perfilEditar->getCodigoPerfil()
    );
}

// Dados da sessão
$nomeUsuario = $_SESSION['nome'] ?? '';
$apelidoUsuario = $_SESSION['apelido'] ?? '';
$codigoPerfilSessao = (int) ($_SESSION['codigoPerfil'] ?? 0);

// Manter o nome do perfil da sessão conforme o sistema actual
switch ($codigoPerfilSessao) {
    case 1:
        $nomePerfilSessao = 'Operador';
        break;
    case 2:
        $nomePerfilSessao = 'SuperOperador';
        break;
    case 3:
        $nomePerfilSessao = 'Administrador';
        break;
    case 4:
        $nomePerfilSessao = 'Auditor';
        break;
    default:
        $nomePerfilSessao = 'Utilizador';
}

?>



<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Gestão de Perfis</title>


    <link rel="stylesheet"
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

                    <a href="../pages/cadastroDePerfil.php"
                        class="nav-link d-flex align-items-center gap-3 active">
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
                    <h1 class="h2 fw-bold">Gestão de Perfis</h1>
                    <p class="text-secondary small mb-0">Gere os perfis e as permissões de acesso ao sistema.</p>
                </div>

                <div class="d-flex align-items-center gap-3">
<i class="fa-solid fa-user text-primary fs-5"></i>
<div class="d-flex flex-column lh-sm">
<strong class="small">
                            <?= htmlspecialchars(
                                $nomeUsuario . ' ' . $apelidoUsuario,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>
<span class="small text-secondary">
                            <?= htmlspecialchars($nomePerfilSessao, ENT_QUOTES, 'UTF-8') ?>
                        </span>
</div>
</div>
            </header>

            <section class="card shadow-sm rounded-4 p-4">

                <?php if ($mensagem !== ''): ?>
                    <p class="alert alert-<?= $tipoMensagem === 'sucesso' ? 'success' : 'danger' ?> d-flex align-items-center gap-2">
                        <?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php endif; ?>

                <?php if ($erro !== ''): ?>
                    <p class="alert d-flex align-items-center gap-2 alert-danger">
                        <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php endif; ?>

                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h2 class="h5 mb-1">Perfis do sistema</h2>
                        <p class="text-secondary small mb-0"><?= count($perfis) ?> perfis encontrados</p>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="cadastroDePerfil.php?criar=1" class="btn btn-primary">
                            <i class="fa-solid fa-plus"></i>
                            Criar perfil
                        </a>
                    </div>
                </div>

                <form method="get" class="row g-2 align-items-center mb-3">
                    <div class="col-12 col-md-6 col-lg-4">
<div class="input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-magnifying-glass"></i></span>
<input class="form-control"
                            type="text"
                            name="q"
                            placeholder="Pesquisar por nome ou código..."
                            autocomplete="off"
                            value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>">
</div>
</div>

                    <div class="col-auto"><button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Pesquisar
                    </button></div>

                    <?php if ($q !== ''): ?>
                        <a href="cadastroDePerfil.php" class="btn btn-light border">
                            <i class="fa-solid fa-xmark"></i>
                            Limpar
                        </a>
                    <?php endif; ?>
                </form>

                <div class="row row-cols-1 row-cols-xl-2 g-3 mt-2">

                    <?php if (!empty($perfis)): ?>

                        <?php foreach ($perfis as $perfil): ?>

                            <?php
                            $codigoPerfilAtual = (int) $perfil->getCodigoPerfil();

                            $codigosPermissoes = $controllerPerfil->listarPermissoesPerfil(
                                $codigoPerfilAtual
                            );
                            ?>

                            <div class="col">
<article class="card h-100 shadow-sm rounded-4 p-4">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="rounded-3 bg-light text-primary fs-4 p-3 lh-1">
                                        <i class="fa-solid fa-user"></i>
                                    </div>

                                    <div>
                                        <h3 class="h6 mb-1">
                                            <?= htmlspecialchars(
                                                $perfil->getNome(),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </h3>

                                        <span class="small text-secondary">
                                            Perfil #<?= $codigoPerfilAtual ?>
                                        </span>
                                    </div>

                                </div>

                                <div class="border-top border-bottom py-3 mt-3">
                                    <div class="d-flex align-items-center gap-2 small text-secondary">
                                        <i class="fa-solid fa-key"></i>

                                        <span>
                                            <?= count($codigosPermissoes) ?>
                                            permissões atribuídas
                                        </span>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-2 mt-3">

                                    <a
                                        href="cadastroDePerfil.php?editar=<?= $codigoPerfilAtual ?>"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fa-solid fa-pen"></i>
                                        Editar
                                    </a>

                                    <a
                                        href="cadastroDePerfil.php?apagar=<?= $codigoPerfilAtual ?>"
                                        class="btn btn-sm btn-outline-danger">
                                        <i class="fa-solid fa-trash"></i>
                                        Apagar
                                    </a>

                                </div>

                            </article>
</div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="col-12 text-center text-secondary p-5">
                            <i class="fa-solid fa-folder-open"></i>
                            <h3 class="h6 mb-1">Nenhum perfil encontrado</h3>
                            <p>Não existem perfis correspondentes à pesquisa.</p>
                        </div>

                    <?php endif; ?>

                </div>

            </section>

            <!-- MODAL CRIAR PERFIL -->
            <?php if ($modalCriar): ?>
                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
<div class="modal-content rounded-4 p-4">
                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Criar perfil</h2>
<p class="text-secondary small mb-0">Define o nome e as permissões do novo perfil.</p>
</div>
<a href="cadastroDePerfil.php" class="btn-close" aria-label="Fechar"></a>
</div>

                        <form method="post">

                            <div class="mb-3">
                                <label class="form-label" for="nomeCriar">Nome do perfil</label>

                                <input class="form-control"
                                    type="text"
                                    name="nome"
                                    id="nomeCriar"
                                    maxlength="30"
                                    required>
                            </div>

                            <div class="mt-4 mb-3">
                                <h3 class="h6 mb-1">Permissões de acesso</h3>
                                <p>Selecciona as operações permitidas para este perfil.</p>
                            </div>

                            <div class="d-flex flex-column gap-3">

                                <?php foreach ($permissoesPorModulo as $modulo => $permissoesModulo): ?>

                                    <section class="border rounded-3 p-3">

                                        <h4 class="h6 text-capitalize d-flex align-items-center gap-2 border-bottom pb-2 mb-3">
                                            <i class="fa-solid fa-folder"></i>
                                            <?= htmlspecialchars($modulo, ENT_QUOTES, 'UTF-8') ?>
                                        </h4>

                                        <?php foreach ($permissoesModulo as $permissao): ?>

                                            <label class="d-flex align-items-start gap-2 p-2 rounded">

                                                <input class="form-check-input mt-1"
                                                    type="checkbox"
                                                    name="permissoes[]"
                                                    value="<?= (int) $permissao['codigoPermissao'] ?>">

                                                <span class="d-flex flex-column">
                                                    <strong>
                                                        <?= htmlspecialchars(
                                                            $permissao['descricao'],
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>
                                                    </strong>

                                                    <small class="text-secondary">
                                                        <?= htmlspecialchars(
                                                            $permissao['chave'],
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>
                                                    </small>
                                                </span>

                                            </label>

                                        <?php endforeach; ?>

                                    </section>

                                <?php endforeach; ?>

                            </div>

                            <div class="alert alert-light d-flex gap-2 small mt-2 mb-0">
                                <i class="fa-solid fa-circle-info"></i>
                                <span>
                                    Um perfil sem permissões não poderá executar
                                    operações protegidas por permissões.
                                </span>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="cadastroDePerfil.php" class="btn btn-sm btn-light border">
                                    Cancelar
                                </a>

                                <button
                                    type="submit"
                                    name="criarPerfil"
                                    value="1"
                                    class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    Criar perfil
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
</div>

            <?php endif; ?>


            <!-- MODAL EDITAR PERFIL -->
            <?php if ($perfilEditar !== null): ?>

                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
<div class="modal-content rounded-4 p-4">

                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Editar perfil</h2>
<p class="text-secondary small mb-0">Actualiza o nome e as permissões atribuídas.</p>
</div>
<a href="cadastroDePerfil.php" class="btn-close" aria-label="Fechar"></a>
</div>

                        <form method="post">

                            <input
                                type="hidden"
                                name="codigoPerfil"
                                value="<?= (int) $perfilEditar->getCodigoPerfil() ?>">

                            <div class="mb-3">
                                <label class="form-label" for="nomeEditar">Nome do perfil</label>

                                <input class="form-control"
                                    type="text"
                                    name="nome"
                                    id="nomeEditar"
                                    maxlength="30"
                                    value="<?= htmlspecialchars(
                                                $perfilEditar->getNome(),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>"
                                    required>
                            </div>

                            <div class="mt-4 mb-3">
                                <h3 class="h6 mb-1">Permissões de acesso</h3>
                                <p>As permissões actuais estão seleccionadas.</p>
                            </div>

                            <div class="d-flex flex-column gap-3">

                                <?php foreach ($permissoesPorModulo as $modulo => $permissoesModulo): ?>

                                    <section class="border rounded-3 p-3">

                                        <h4 class="h6 text-capitalize d-flex align-items-center gap-2 border-bottom pb-2 mb-3">
                                            <i class="fa-solid fa-folder"></i>
                                            <?= htmlspecialchars($modulo, ENT_QUOTES, 'UTF-8') ?>
                                        </h4>

                                        <?php foreach ($permissoesModulo as $permissao): ?>

                                            <?php
                                            $codigoPermissaoAtual = (int) $permissao['codigoPermissao'];

                                            $seleccionada = in_array(
                                                $codigoPermissaoAtual,
                                                $permissoesPerfilEditar,
                                                true
                                            );
                                            ?>

                                            <label class="d-flex align-items-start gap-2 p-2 rounded">

                                                <input class="form-check-input mt-1"
                                                    type="checkbox"
                                                    name="permissoes[]"
                                                    value="<?= $codigoPermissaoAtual ?>"
                                                    <?= $seleccionada ? 'checked' : '' ?>>

                                                <span class="d-flex flex-column">
                                                    <strong>
                                                        <?= htmlspecialchars(
                                                            $permissao['descricao'],
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>
                                                    </strong>

                                                    <small class="text-secondary">
                                                        <?= htmlspecialchars(
                                                            $permissao['chave'],
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>
                                                    </small>
                                                </span>

                                            </label>

                                        <?php endforeach; ?>

                                    </section>

                                <?php endforeach; ?>

                            </div>

                            <div class="alert alert-light d-flex gap-2 small mt-2 mb-0">
                                <i class="fa-solid fa-circle-info"></i>
                                <span>
                                    As permissões não seleccionadas serão removidas
                                    deste perfil quando guardares as alterações.
                                </span>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">

                                <a href="cadastroDePerfil.php" class="btn btn-sm btn-light border">
                                    Cancelar
                                </a>

                                <button
                                    type="submit"
                                    name="guardarEdicao"
                                    value="1"
                                    class="btn btn-sm btn-primary">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    Guardar alterações
                                </button>

                            </div>

                        </form>
                    </div>
                </div>
</div>

            <?php elseif (isset($_GET['editar']) && !$perfilEditar): ?>

                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content rounded-4 p-4">
                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Perfil não encontrado</h2>
<p class="text-secondary small mb-0">O perfil seleccionado não existe.</p>
</div>
<a href="cadastroDePerfil.php" class="btn-close" aria-label="Fechar"></a>
</div>
                    </div>
                </div>
</div>

            <?php endif; ?>


            <!-- MODAL APAGAR PERFIL -->
            <?php if ($perfilApagar !== null): ?>

                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content rounded-4 p-4">

                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Eliminar perfil</h2>
<p class="text-secondary small mb-0">Confirma os dados antes de continuar.</p>
</div>
<a href="cadastroDePerfil.php" class="btn-close" aria-label="Fechar"></a>
</div>

                        <div class="mb-3">
                            <label class="form-label">Código</label>

                            <input class="form-control"
                                type="text"
                                value="#<?= (int) $perfilApagar->getCodigoPerfil() ?>"
                                disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nome do perfil</label>

                            <input class="form-control"
                                type="text"
                                value="<?= htmlspecialchars(
                                            $perfilApagar->getNome(),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                disabled>
                        </div>

                        <div class="alert alert-light d-flex gap-2 small mt-2 mb-0">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>
                                A eliminação não poderá ser efectuada se existirem
                                utilizadores associados a este perfil.
                            </span>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <a href="cadastroDePerfil.php" class="btn btn-sm btn-light border">
                                Cancelar
                            </a>

                            <form method="post">
                                <input
                                    type="hidden"
                                    name="codigoPerfil"
                                    value="<?= (int) $perfilApagar->getCodigoPerfil() ?>">

                                <button
                                    type="submit"
                                    name="confirmarApagar"
                                    value="1"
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