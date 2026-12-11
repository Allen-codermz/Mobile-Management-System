<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../auth/log.php';
require_once __DIR__ . '/../../auth/auth.php';

include_once __DIR__ . '/../../config/conexao.php';
require_once __DIR__ . '/../../auth/permissoes.php';

include_once __DIR__ . '/../../model/cor.php';
include_once __DIR__ . '/../../controller/ControllerCor.php';

exigirPermissao('cores.listar');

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

$corController = new ControllerCor($conexao);
$q = trim($_GET['q'] ?? '');
$cores = ($q !== '') ? $corController->pesquisar($q) : $corController->listar();

$corEscolhida = "#4F5330";
$descricaoCor = "";
$corConfirmada = false;

if (isset($_POST['confirmarCor'])) {
    if (!empty($_POST['corHex'])) {
        $corEscolhida = $_POST['corHex']; // faz o picker e o campo HEX manterem a cor
        $descricaoCor = $corController->obterDescricao($corEscolhida);
        if ($descricaoCor === false) {
            $mensagemErro = "Não foi possível obter a descrição da cor.";
            $descricaoCor = "";
        } else {
            $corConfirmada = true;
        }
    }
}

if (isset($_POST['salvar'])) {
    if (podeAdicionar('cores.criar')) {

        if (isset($_POST["corHex"]) && !empty($_POST["corHex"])) {
            $corHex = $_POST["corHex"];
            $cor = new cor(null, $corHex, "");
            $result = $corController->criar($cor);
            if ($result) {
                registrarLog("CRIAR", "Criou a cor: " . $corHex);
                header("Location: cadastroDaCor.php");
                exit;
            } else {
                echo "
            <div class='alert-danger'>
                Cor não registada!
            </div>";
            }
            $cores = $corController->listar();
        }
    }
}

$corSelecionada = null;

if (isset($_GET['apagar'], $_GET['id'])) {
    $id = (int) $_GET['id'];

    if (podeApagar('cores.apagar')) {
        $corSelecionada = $corController->encontrarId($id);
    }
}
$corEditar = null;
$corEscolhidaModal = null;
if (isset($_GET['editar'], $_GET['id']) && podeEditar('cores.editar')) {
    $id = (int) $_GET['id'];
    $corEditar = $corController->encontrarId($id);

    if ($corEditar !== null) {
        $idRef = (int) ($_GET['corRef'] ?? $id);
        $corEscolhidaModal = $corController->encontrarId($idRef) ?? $corEditar;
    }
}

$todasCores = $corEditar !== null ? $corController->listar() : [];
if (isset($_POST['guardarEdicao'])) {
    if (podeEditar('cores.editar')) {

        $id = $_POST['id'];
        $corHex = $_POST['corHex'];
        $descricao = $_POST['descricao'];
        $cor = new cor($id, $corHex, $descricao);
        $resultado = $corController->editar($cor);
        if ($resultado) {
            registrarLog("EDITAR", "Editou  cor: " . $corHex);

            header("Location: cadastroDaCor.php");
            exit;
        } else {
            echo "Cor não foi actualizada";
        }
    }
}

if (isset($_POST['apagar'])) {

    if (podeApagar('cores.apagar')) {

        $id = (int) ($_POST['id'] ?? 0);
        $corApagar = $corController->encontrarId($id);

        if ($corApagar !== null) {
            $hexCorApagar = $corApagar->getCorHex();

            if ($corController->remover($id)) {
                registrarLog("APAGAR", "Apagou a cor: " . $hexCorApagar);
                header("Location: cadastroDaCor.php");
                exit;
            } else {
                echo "A cor não foi removida.";
            }
        } else {
            echo "Cor não encontrada.";
        }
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

                <a href="#" class="nav-link d-flex align-items-center gap-3 active">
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
                    <h1 class="h2 fw-bold">Cores</h1>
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
                            <label class="form-label" for="corHex">
                                Selecionar cor
                            </label>
                            <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-palette"></i></span>
<input class="form-control form-control-color" type="color" name="corHex" id="corHex" value="<?= htmlspecialchars($corEscolhida) ?>" required>
</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="codigoHex"> Código HEX </label>
                            <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-hashtag"></i></span>
<input class="form-control" type="text" id="codigoHex" value="<?= htmlspecialchars($corEscolhida) ?>" readonly>
</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="descricao"> Descrição da cor </label>
                            <div class="input-wrapper input-group">
<span class="input-group-text text-primary"><i class="fa-solid fa-align-left"></i></span>
<input class="form-control" type="text" id="descricao" name="descricao" value="<?= htmlspecialchars($descricaoCor) ?>" placeholder="Descrição da cor" readonly>
</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-2">
                        <a href="cadastroDaCor.php" class="btn btn-light border">
                            <i class="fa-solid fa-eraser"></i>
                            Limpar
                        </a>
                        <?php if (!$corConfirmada): ?>
                            <?php if (podeAdicionar('cores.criar')): ?>
                                <button type="submit" name="confirmarCor" class="btn btn-primary">
                                    <i class="fa-solid fa-check"></i>
                                    Confirmar cor
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <?php if (podeAdicionar('cores.criar')): ?>
                                <button type="submit" name="salvar" class="btn btn-primary">
                                    <i class="fa-solid fa-plus"></i>
                                    Adicionar cor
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
                                <th class="text-uppercase small text-primary">Cor(Hexadecimal)</th>
                                <th class="text-uppercase small text-primary">descricao</th>
                                <th class="text-uppercase small text-primary">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (count($cores) > 0) {
                                foreach ($cores as $cor) {
                                    $botaoEditar = "";
                                    $botaoApagar = "";
                                    if (podeEditar('cores.editar')) {
                                        $botaoEditar = "
                                    <form method='get'>
                                    <input type='hidden' name='id' value='{$cor->getCodigoCor()}'>
                                    <button type='submit' name='editar' class='btn btn-sm btn-outline-primary'> <i class='fa-solid fa-pen'></i> Editar </button>
                                    </form>";
                                    }
                                    if (podeApagar('cores.apagar')) {
                                        $botaoApagar = "
                                    <form method='get'>
                                    <input type='hidden' name='id' value='{$cor->getCodigoCor()}'>
                                    <button type='submit' name='apagar' class='btn btn-sm btn-outline-danger'> <i class='fa-solid fa-trash'></i> Apagar </button>
                                    </form>";
                                    }
                                    echo "
                    <tr>
                        <td>
                            <span class='badge bg-light text-primary fs-6'>
                                # {$cor->getCodigoCor()}
                            </span>
                        </td>
                        <td class='fw-semibold text-body'>
                            {$cor->getCorHex()}
                        </td>
                        <td>
                            <span class='text-secondary small d-inline-flex align-items-center gap-2'>
                                <i class='fa-solid fa-align-left'></i>
                                {$cor->getDescricao()}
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
                    <td colspan='4' class='text-center text-secondary p-5'>
                        <img src='../images/file-searching-animate.svg' alt='' width=400px>
                    </td>
                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php if ($corSelecionada !== null): ?>
                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content rounded-4 p-4">
                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Apagar cor</h2>
<p class="text-secondary small mb-0">Confirme os dados antes de continuar.</p>
</div>
<a href="cadastroDaCor.php" class="btn-close" aria-label="Fechar"></a>
</div>
                        <div>
                            <div class="mb-3">
                                <label class="form-label">ID</label>
                                <input class="form-control" type="text" value="#<?= $corSelecionada->getCodigoCor() ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Cor(Hexadecimal)</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($corSelecionada->getCorHex()) ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Descricao</label>
                                <input class="form-control" type="text" value="<?= htmlspecialchars($corSelecionada->getDescricao()) ?>" disabled>
                            </div>
                        </div>
                        <div class="alert alert-light d-flex gap-2 small mt-2 mb-0">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>Tem a certeza de que pretende eliminar esta cor? </span>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="cadastroDaCor.php" class="btn btn-sm btn-light border"> Cancelar </a>
                            <form method="post">
                                <input type="hidden" name="id" value="<?= $corSelecionada->getCodigoCor() ?>">
                                <button type="submit" name="apagar" class="btn btn-sm btn-danger"> <i class="fa-solid fa-trash"></i> Confirmar eliminação </button>
                            </form>
                        </div>
                    </div>
                </div>
</div>
            <?php endif; ?>

            <?php if ($corEditar !== null): ?>
                <div class="modal d-block bg-dark bg-opacity-50" tabindex="-1" role="dialog" aria-modal="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content rounded-4 p-4">
                        <div class="modal-header border-0 px-0 pt-0 align-items-start">
<div>
<h2 class="modal-title h5">Editar cor</h2>
<p class="text-secondary small mb-0">Confirme os dados antes de continuar.</p>
</div>
<a href="cadastroDaCor.php" class="btn-close" aria-label="Fechar"></a>
</div>

                        <form method="post">
                            <input type="hidden" name="id" value="<?= $corEditar->getCodigoCor() ?>">

                            <div class="mb-3">
                                <label class="form-label">ID</label>
                                <input class="form-control" type="text" value="<?= $corEditar->getCodigoCor() ?>" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="selectCor">Cor</label>
                                <div class="select-cor">
                                    <span class="preview-cor"
                                        style="background-color: <?= htmlspecialchars($corEscolhidaModal->getCorHex()) ?>"></span>

                                    <select class="form-select" id="selectCor" name="corRef">
                                        <?php foreach ($todasCores as $c): ?>
                                            <option value="<?= $c->getCodigoCor() ?>"
                                                <?= $c->getCodigoCor() == $corEscolhidaModal->getCodigoCor() ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($c->getCorHex() . ' — ' . $c->getDescricao()) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <button type="submit" name="editar" value="1" formmethod="get"
                                        formaction="cadastroDaCor.php" class="btn btn-sm btn-primary mt-2">
                                        <i class="fa-solid fa-check"></i> Aplicar
                                    </button>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="editHex">Código HEX</label>
                                <input class="form-control" type="text" id="editHex" name="corHex"
                                    value="<?= htmlspecialchars($corEscolhidaModal->getCorHex()) ?>" readonly required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="editDescricao">Descrição</label>
                                <input class="form-control" type="text" id="editDescricao" name="descricao"
                                    value="<?= htmlspecialchars($corEscolhidaModal->getDescricao()) ?>" readonly required>
                            </div>

                            <div class="alert alert-light d-flex gap-2 small mt-2 mb-0">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>Tem a certeza de que pretende guardar as alterações desta cor?</span>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="cadastroDaCor.php" class="btn btn-sm btn-light border"> Cancelar </a>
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