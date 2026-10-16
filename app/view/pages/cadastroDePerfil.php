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

// Processar formulários
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Criar perfil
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

    // Editar perfil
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

// Mensagens após redireccionamento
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

// Abrir modal de edição
if (isset($_GET['editar']) && $perfilEditar === null) {

    $id = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $perfilEditar = $controllerPerfil->encontrarId($id);
    }
}

// Abrir modal de eliminação
if (isset($_GET['apagar']) && $perfilApagar === null) {

    $id = filter_input(INPUT_GET, 'apagar', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $perfilApagar = $controllerPerfil->encontrarId($id);
    }
}

// Carregar dados
$perfis = $controllerPerfil->listar();
$permissoesDisponiveis = $controllerPerfil->listarPermissoes();

// Agrupar permissões por módulo
$permissoesPorModulo = [];

foreach ($permissoesDisponiveis as $permissao) {
    $modulo = $permissao['modulo'] ?: 'Outros';
    $permissoesPorModulo[$modulo][] = $permissao;
}

// Pesquisa em PHP, sem SQL LIKE
$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    $perfis = array_filter($perfis, function ($perfil) use ($q) {
        return stripos($perfil->getNome(), $q) !== false
            || stripos((string) $perfil->getCodigoPerfil(), $q) !== false;
    });

    $perfis = array_values($perfis);
}

// Permissões seleccionadas no modal de edição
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

    <link rel="stylesheet" href="../css/painelADM.css">
    <link rel="stylesheet" href="../css/gerirPerfis.css">
    <link rel="stylesheet" href="../css/cadastroDePerfil.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

    <div class="layout">

        <aside class="sidebar">
            <h3>Gestão de Celulares</h3>

            <nav class="menu">

                <a href="../pages/dashboard.php" class="menu-item">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>

                <a href="../pages/cadastroDeCelular.php" class="menu-item">
                    <i class="fa-solid fa-mobile-screen"></i>
                    <span>Celulares</span>
                </a>

                <a href="../pages/cadastroDeContinente.php" class="menu-item">
                    <i class="fa-solid fa-earth-africa"></i>
                    <span>Continentes</span>
                </a>

                <a href="../pages/cadastroDePais.php" class="menu-item">
                    <i class="fa-solid fa-globe"></i>
                    <span>Países</span>
                </a>

                <a href="../pages/cadastroDeFabricante.php" class="menu-item">
                    <i class="fa-solid fa-building"></i>
                    <span>Fabricantes</span>
                </a>

                <a href="../pages/CadastroDeMarca.php" class="menu-item">
                    <i class="fa-solid fa-tag"></i>
                    <span>Marcas</span>
                </a>

                <a href="../pages/cadastroDeModelo.php" class="menu-item">
                    <i class="fa-solid fa-box"></i>
                    <span>Modelos</span>
                </a>

                <a href="../pages/cadastroDaCor.php" class="menu-item">
                    <i class="fa-solid fa-palette"></i>
                    <span>Cores</span>
                </a>

                <?php if (podeGerirUsuarios()): ?>
                    <a href="../pages/painelADM.php" class="menu-item">
                        <i class="fa-solid fa-user-gear"></i>
                        <span>Administração</span>
                    </a>

                    <a href="../pages/cadastroDePerfil.php"
                        class="menu-item active">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Perfis e permissões</span>
                    </a>
                <?php endif; ?>

                <?php if (podeVerLogs()): ?>
                    <a href="../pages/logsDoSistema.php" class="menu-item">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>Logs do Sistema</span>
                    </a>
                <?php endif; ?>

                <a href="logout.php" class="menu-item-logout">
                    <i class="fa-solid fa-sign-out-alt"></i>
                    <span>Log Out</span>
                </a>

            </nav>
        </aside>

        <main class="main">

            <header class="page-header">
                <div>
                    <h1>Gestão de Perfis</h1>
                    <p>Gere os perfis e as permissões de acesso ao sistema.</p>
                </div>

                <div class="user-profile">
                    <div class="user-icon">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <div>
                        <strong>
                            <?= htmlspecialchars(
                                $nomeUsuario . ' ' . $apelidoUsuario,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </strong>

                        <span>
                            <?= htmlspecialchars($nomePerfilSessao, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>
                </div>
            </header>

            <section class="logs-container">

                <?php if ($mensagem !== ''): ?>
                    <p class="mensagem <?= htmlspecialchars($tipoMensagem) ?>">
                        <?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php endif; ?>

                <?php if ($erro !== ''): ?>
                    <p class="mensagem erro">
                        <?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php endif; ?>

                <div class="logs-header">
                    <div>
                        <h2>Perfis do sistema</h2>
                        <p><?= count($perfis) ?> perfis encontrados</p>
                    </div>

                    <div class="botao">
                        <a href="cadastroDePerfil.php?criar=1" class="btn-guardar">
                            <i class="fa-solid fa-plus"></i>
                            Criar perfil
                        </a>
                    </div>
                </div>

                <form method="get" class="pesquisa-form">
                    <div class="pesquisa-campo">
                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            name="q"
                            placeholder="Pesquisar por nome ou código..."
                            autocomplete="off"
                            value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>">
                    </div>

                    <button type="submit" class="btn-pesquisar">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Pesquisar
                    </button>

                    <?php if ($q !== ''): ?>
                        <a href="cadastroDePerfil.php" class="btn-limpar-pesquisa">
                            <i class="fa-solid fa-xmark"></i>
                            Limpar
                        </a>
                    <?php endif; ?>
                </form>

                <div class="perfis-lista">

                    <?php if (!empty($perfis)): ?>

                        <?php foreach ($perfis as $perfil): ?>

                            <?php
                            $codigoPerfilAtual = (int) $perfil->getCodigoPerfil();

                            $codigosPermissoes = $controllerPerfil->listarPermissoesPerfil(
                                $codigoPerfilAtual
                            );
                            ?>

                            <article class="perfil-card">

                                <div class="perfil-card-topo">

                                    <div class="perfil-icone">
                                        <i class="fa-solid fa-user"></i>
                                    </div>

                                    <div class="perfil-identificacao">
                                        <h3>
                                            <?= htmlspecialchars(
                                                $perfil->getNome(),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </h3>

                                        <span class="perfil-codigo">
                                            Perfil #<?= $codigoPerfilAtual ?>
                                        </span>
                                    </div>

                                </div>

                                <div class="perfil-estatisticas">
                                    <div class="perfil-estatistica">
                                        <i class="fa-solid fa-key"></i>

                                        <span>
                                            <?= count($codigosPermissoes) ?>
                                            permissões atribuídas
                                        </span>
                                    </div>
                                </div>

                                <div class="perfil-acoes">

                                    <a
                                        href="cadastroDePerfil.php?editar=<?= $codigoPerfilAtual ?>"
                                        class="btn-editar">
                                        <i class="fa-solid fa-pen"></i>
                                        Editar
                                    </a>

                                    <a
                                        href="cadastroDePerfil.php?apagar=<?= $codigoPerfilAtual ?>"
                                        class="btn-apagar">
                                        <i class="fa-solid fa-trash"></i>
                                        Apagar
                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="perfis-vazio">
                            <i class="fa-solid fa-folder-open"></i>
                            <h3>Nenhum perfil encontrado</h3>
                            <p>Não existem perfis correspondentes à pesquisa.</p>
                        </div>

                    <?php endif; ?>

                </div>

            </section>

            <!-- MODAL CRIAR PERFIL -->
            <?php if ($modalCriar): ?>
                <div class="modal-overlay">
                    <div class="modal modal-perfil">
                        <div class="modal-header">
                            <div>
                                <h2>Criar perfil</h2>
                                <p>Define o nome e as permissões do novo perfil.</p>
                            </div>

                            <a href="cadastroDePerfil.php" class="modal-fechar">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                        <form method="post">

                            <div class="campo-modal">
                                <label for="nomeCriar">Nome do perfil</label>

                                <input
                                    type="text"
                                    name="nome"
                                    id="nomeCriar"
                                    maxlength="30"
                                    required>
                            </div>

                            <div class="permissoes-titulo">
                                <h3>Permissões de acesso</h3>
                                <p>Selecciona as operações permitidas para este perfil.</p>
                            </div>

                            <div class="permissoes-lista">

                                <?php foreach ($permissoesPorModulo as $modulo => $permissoesModulo): ?>

                                    <section class="permissao-modulo">

                                        <h4>
                                            <i class="fa-solid fa-folder"></i>
                                            <?= htmlspecialchars($modulo, ENT_QUOTES, 'UTF-8') ?>
                                        </h4>

                                        <?php foreach ($permissoesModulo as $permissao): ?>

                                            <label class="permissao-item">

                                                <input
                                                    type="checkbox"
                                                    name="permissoes[]"
                                                    value="<?= (int) $permissao['codigoPermissao'] ?>">

                                                <span class="permissao-texto">
                                                    <strong>
                                                        <?= htmlspecialchars(
                                                            $permissao['descricao'],
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>
                                                    </strong>

                                                    <small>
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

                            <div class="modal-aviso">
                                <i class="fa-solid fa-circle-info"></i>
                                <span>
                                    Um perfil sem permissões não poderá executar
                                    operações protegidas por permissões.
                                </span>
                            </div>

                            <div class="modal-acoes">
                                <a href="cadastroDePerfil.php" class="btn-cancelarr">
                                    Cancelar
                                </a>

                                <button
                                    type="submit"
                                    name="criarPerfil"
                                    value="1"
                                    class="btn-confirmar-apagar btn-acao-perfil">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    Criar perfil
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            <?php endif; ?>


            <!-- MODAL EDITAR PERFIL -->
            <?php if ($perfilEditar !== null): ?>

                <div class="modal-overlay">
                    <div class="modal modal-perfil">

                        <div class="modal-header">
                            <div>
                                <h2>Editar perfil</h2>
                                <p>Actualiza o nome e as permissões atribuídas.</p>
                            </div>

                            <a href="cadastroDePerfil.php" class="modal-fechar">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                        <form method="post">

                            <input
                                type="hidden"
                                name="codigoPerfil"
                                value="<?= (int) $perfilEditar->getCodigoPerfil() ?>">

                            <div class="campo-modal">
                                <label for="nomeEditar">Nome do perfil</label>

                                <input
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

                            <div class="permissoes-titulo">
                                <h3>Permissões de acesso</h3>
                                <p>As permissões actuais estão seleccionadas.</p>
                            </div>

                            <div class="permissoes-lista">

                                <?php foreach ($permissoesPorModulo as $modulo => $permissoesModulo): ?>

                                    <section class="permissao-modulo">

                                        <h4>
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

                                            <label class="permissao-item">

                                                <input
                                                    type="checkbox"
                                                    name="permissoes[]"
                                                    value="<?= $codigoPermissaoAtual ?>"
                                                    <?= $seleccionada ? 'checked' : '' ?>>

                                                <span class="permissao-texto">
                                                    <strong>
                                                        <?= htmlspecialchars(
                                                            $permissao['descricao'],
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>
                                                    </strong>

                                                    <small>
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

                            <div class="modal-aviso">
                                <i class="fa-solid fa-circle-info"></i>
                                <span>
                                    As permissões não seleccionadas serão removidas
                                    deste perfil quando guardares as alterações.
                                </span>
                            </div>

                            <div class="modal-acoes">

                                <a href="cadastroDePerfil.php" class="btn-cancelarr">
                                    Cancelar
                                </a>

                                <button
                                    type="submit"
                                    name="guardarEdicao"
                                    value="1"
                                    class="btn-confirmar-apagar btn-acao-perfil">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    Guardar alterações
                                </button>

                            </div>

                        </form>
                    </div>
                </div>

            <?php elseif (isset($_GET['editar']) && !$perfilEditar): ?>

                <div class="modal-overlay">
                    <div class="modal">
                        <div class="modal-header">
                            <div>
                                <h2>Perfil não encontrado</h2>
                                <p>O perfil seleccionado não existe.</p>
                            </div>

                            <a href="cadastroDePerfil.php" class="modal-fechar">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>
                    </div>
                </div>

            <?php endif; ?>


            <!-- MODAL APAGAR PERFIL -->
            <?php if ($perfilApagar !== null): ?>

                <div class="modal-overlay">
                    <div class="modal">

                        <div class="modal-header">
                            <div>
                                <h2>Eliminar perfil</h2>
                                <p>Confirma os dados antes de continuar.</p>
                            </div>

                            <a href="cadastroDePerfil.php" class="modal-fechar">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        </div>

                        <div class="campo-modal">
                            <label>Código</label>

                            <input
                                type="text"
                                value="#<?= (int) $perfilApagar->getCodigoPerfil() ?>"
                                disabled>
                        </div>

                        <div class="campo-modal">
                            <label>Nome do perfil</label>

                            <input
                                type="text"
                                value="<?= htmlspecialchars(
                                            $perfilApagar->getNome(),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                disabled>
                        </div>

                        <div class="modal-aviso">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>
                                A eliminação não poderá ser efectuada se existirem
                                utilizadores associados a este perfil.
                            </span>
                        </div>

                        <div class="modal-acoes">

                            <a href="cadastroDePerfil.php" class="btn-cancelarr">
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
                                    class="btn-confirmar-apagar">
                                    <i class="fa-solid fa-trash"></i>
                                    Confirmar eliminação
                                </button>
                            </form>

                        </div>

                    </div>
                </div>

            <?php endif; ?>

        </main>
    </div>

</body>

</html>