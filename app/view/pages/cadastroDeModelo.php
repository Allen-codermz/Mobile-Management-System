<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


require_once __DIR__ . '/../../auth/log.php';
require_once __DIR__ . '/../../auth/auth.php';

require_once __DIR__ . '/../../config/conexao.php';
require_once __DIR__ . '/../../auth/permissoes.php';

include_once __DIR__ . '/../../model/modelo.php';
include_once __DIR__ . '/../../controller/ControllerModelo.php';

exigirPermissao('modelos.listar');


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

$modeloController = new ControllerModelo($conexao);
$q = trim($_GET['q'] ?? '');
$modelos = ($q !== '') ? $modeloController->pesquisar($q) : $modeloController->listar();
$marcas = $modeloController->listarMarcas();


if (isset($_POST['salvar'])) {
    if (podeAdicionar('modelos.criar')) {
        if (isset($_POST["nome"]) && isset($_POST["codigoMarca"])) {
            $nome = $_POST["nome"];
            $codigoMarca = $_POST["codigoMarca"];
            $modelo = new modelo(null, $nome, $codigoMarca, null);
            $result = $modeloController->criar($modelo);
            if ($result) {
                registrarLog("CRIAR", "Criou o Modelo: " . $nome);
                header("Location: cadastroDeModelo.php");
                exit;
            } else {
                echo "
            <div class='mensagem-erro'>
                Marca não registada!
            </div>";
            }
            $modelos = $modeloController->listar();
        }
    }
}


// APAGAR MODELO
if (isset($_POST['apagar'])) {
    if (podeApagar('modelos.apagar')) {

        $id = (int) $_POST['id'];
        // Procurar o modelo antes de o apagar
        $modeloApagar = $modeloController->encontrarId($id);

        if ($modeloApagar !== null) {
            $nomeModelo = $modeloApagar->getNome();

            if ($modeloController->remover($id)) {
                registrarLog(
                    "APAGAR",
                    "Apagou o modelo: " . $nomeModelo
                );

                header("Location: cadastroDeModelo.php");
                exit;
            } else {
                echo "O modelo não foi apagado.";
            }
        } else {
            echo "Modelo não encontrado.";
        }
    }
}

//
$modeloEditar = null;

if (isset($_GET['editar'], $_GET['id']) && podeEditar('modelos.editar')) {
    $id = (int) $_GET['id'];
    $modeloEditar = $modeloController->encontrarId($id);
}

$modeloSelecionado = null;
if (isset($_GET['apagar']) && isset($_GET['id']) && podeApagar('modelos.apagar')) {
    $id = $_GET['id'];
    foreach ($modelos as $modelo) {
        if ($modelo->getCodigoModelo() == $id) {
            $modeloSelecionado = $modelo;
            break;
        }
    }
}

$modeloFormulario = null;

if (isset($_GET['editar'], $_GET['id'])) {
    if (podeEditar('modelos.editar')) {

        $modeloFormulario = $modeloController->encontrarId(
            (int) $_GET['id']
        );
    }
    if (isset($_POST['guardarEdicao'])) {
        $id = (int) $_POST['id'];
        $nome = trim($_POST['nome']);
        $codigoMarca = (int) $_POST['codigoMarca'];

        $modelo = new modelo($id, $nome, $codigoMarca, null);

        $resultado = $modeloController->editar($modelo);

        if ($resultado) {
            registrarLog(
                "EDITAR",
                "Editou o modelo: " . $nome
            );

            header("Location: cadastroDeModelo.php");
            exit;
        }
    }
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
    <link rel='stylesheet' href='../css/cadastroDeModelo.css'>
    <link rel="stylesheet" href="../css/mensagens.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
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

                <a href="../pages/CadastroDeMarca.php" class="menu-item ">
                    <i class="fa-solid fa-tag"></i>
                    <span>Marcas</span>
                </a>

                <a href="../pages/cadastroDeModelo.php" class="menu-item active">
                    <i class="fa-solid fa-box"></i>
                    <span>Modelos</span>
                </a>

                <a href="../pages/cadastroDaCor.php" class="menu-item">
                    <i class="fa-solid fa-palette"></i>
                    <span>Cores</span>
                </a>



                <?php if (podeGerirUsuarios()): ?>
                    <a href="../pages/cadastroUsuario.php" class="menu-item">
                        <i class="fa-solid fa-user-gear"></i>
                        <span>Administração</span>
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
                    <h1>Modelos</h1>
                </div>
                <div class="user-profile">
                    <div class="user-icon">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <strong> <?= htmlspecialchars($nomeUsuario . ' ' . $apelidoUsuario) ?> </strong>
                        <span> <?= htmlspecialchars($nomePerfil) ?> </span>
                    </div>
                </div>
            </header>

            <section class="formulario-card">
                <form action="" method="post" class="formulario">
                    <input type="hidden" name="id" value="<?= isset($modelo) ? $modelo->getCodigoModelo() : ''; ?>">
                    <div class="campos-linha">
                        <div class="campo">
                            <label for="codigoMarca">Marca</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-tag"></i>
                                <select name="codigoMarca" id="codigoMarca" required>
                                    <option value="">Selecione a marca</option>

                                    <?php foreach ($marcas as $marca): ?>
                                        <option
                                            value="<?= $marca['codigoMarca'] ?>"
                                            <?= $modeloFormulario !== null &&
                                                $modeloFormulario->getCodigoMarca() == $marca['codigoMarca']
                                                ? 'selected'
                                                : '' ?>>
                                            <?= htmlspecialchars($marca['marca']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="campo">
                            <label for="modelo">Modelo</label>
                            <div class="input-wrapper">
                                <i class="fa-solid fa-box"></i>
                                <input
                                    type="text"
                                    id="modelo"
                                    name="nome"
                                    placeholder="Ex: S25 Ultra"
                                    value="<?= $modeloFormulario !== null
                                                ? htmlspecialchars($modeloFormulario->getNome())
                                                : '' ?>"
                                    required>
                            </div>
                        </div>
                    </div>

                    <div class="botoes">
                        <button type="reset" class="btn-cancelar">
                            <i class="fa-solid fa-eraser"></i>
                            Limpar
                        </button>
                        <?php if (isset($modelo)): ?>
                            <?php if (podeEditar('modelos.editar')): ?>
                                <button type="submit" name="actualizar" class="btn-guardar">
                                    <i class="fa-solid fa-rotate"></i>
                                    Actualizar
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <?php if (podeAdicionar('modelos.criar')): ?>
                                <button type="submit" name="salvar" class="btn-guardar">
                                    <i class="fa-solid fa-plus"></i>
                                    Adicionar modelo
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </form>
            </section>


            <section>
                <div class="tabela-container">
                    <form method="get" class="pesquisa-form">
                        <div class="pesquisa-campo">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" name="q" placeholder="Pesquisar..." autocomplete="off"
                                value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                        </div>

                        <button type="submit" class="btn-pesquisar">
                            <i class="fa-solid fa-magnifying-glass"></i> Pesquisar
                        </button>

                        <?php if (!empty($_GET['q'])): ?>
                            <a href="?" class="btn-limpar-pesquisa">
                                <i class="fa-solid fa-xmark"></i> Limpar
                            </a>
                        <?php endif; ?>
                    </form>
                    <table class="tabela-fabricantes">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Modelo</th>
                                <th>Marca</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (count($modelos) > 0) {
                                foreach ($modelos as $modelo) {
                                    $botaoEditar = "";
                                    $botaoApagar = "";
                                    if (podeEditar('modelos.editar')) {
                                        $botaoEditar = "
                                    <form method='get'>
                                    <input type='hidden' name='id' value='{$modelo->getCodigoModelo()}'>
                                    <button type='submit' name='editar' class='btn-editar'> <i class='fa-solid fa-pen'></i> Editar </button>
                                    </form>";
                                    }
                                    if (podeApagar('modelos.apagar')) {
                                        $botaoApagar = "
                                    <form method='get'>
                                    <input type='hidden' name='id' value='{$modelo->getCodigoModelo()}'>
                                    <button type='submit' name='apagar' class='btn-apagar'> <i class='fa-solid fa-trash'></i> Apagar </button>
                                    </form>";
                                    }
                                    echo "
                    <tr>
                        <td>
                            <span class='codigo'>
                                #{$modelo->getCodigoModelo()}
                            </span>
                        </td>
                        <td class='nome-modelo'>
                            {$modelo->getNome()}
                        </td>
                        <td>
                            <span class='fabricante'>
                                <i class='fa-solid fa-tag'></i>
                                {$modelo->getMarca()}
                            </span>
                        </td>
                        <td>
                            <div class='acoes'>
                                $botaoEditar
                                $botaoApagar
                            </div>
                        </td>
                    </tr>";
                                }
                            } else {
                                echo "
                <tr>
                    <td colspan='5' class='sem-registos'>
                        <img src='../images/file-searching-animate.svg' alt='' width=400px>
                    </td>
                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php if ($modeloSelecionado !== null): ?>
                <div class="modal-overlay">
                    <div class="modal">
                        <div class="modal-header">
                            <div>
                                <h2>Apagar marca</h2>
                                <p>Confirme os dados antes de continuar.</p>
                            </div>
                            <a href="cadastroDeModelo.php" class="modal-fechar"> <i class="fa-solid fa-xmark"></i> </a>
                        </div>
                        <div class="modal-conteudo">
                            <div class="campo-modal">
                                <label>ID</label>
                                <input type="text" value="#<?= $modeloSelecionado->getCodigoModelo() ?>" disabled>
                            </div>
                            <div class="campo-modal">
                                <label>Marca</label>
                                <input type="text" value="<?= htmlspecialchars($modeloSelecionado->getNome()) ?>" disabled>
                            </div>
                            <div class="campo-modal">
                                <label>Fabricante</label>
                                <input type="text" value="<?= htmlspecialchars($modeloSelecionado->getMarca()) ?>" disabled>
                            </div>
                        </div>
                        <div class="modal-aviso">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>Tem a certeza de que pretende eliminar esta marca? </span>
                        </div>
                        <div class="modal-acoes">
                            <a href="cadastroDeModelo.php" class="btn-cancelarr"> Cancelar </a>
                            <form method="post">
                                <input type="hidden" name="id" value="<?= $modeloSelecionado->getCodigoModelo() ?>">
                                <button type="submit" name="apagar" class="btn-confirmar-apagar"> <i class="fa-solid fa-trash"></i> Confirmar eliminação </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>


            <?php if ($modeloEditar !== null): ?>
                <div class="modal-overlay">
                    <div class="modal">
                        <div class="modal-header">
                            <div>
                                <h2>Editar marca</h2>
                                <p>Confirme os dados antes de continuar.</p>
                            </div>
                            <a href="cadastroDeModelo.php" class="modal-fechar"> <i class="fa-solid fa-xmark"></i> </a>
                        </div>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $modeloEditar->getCodigoModelo() ?>">
                            <div class="campo-modal">
                                <label>ID</label>
                                <input type="text" value="<?= $modeloEditar->getCodigoModelo() ?>" disabled>
                            </div>
                            <div class="campo-modal">
                                <label>Modelo</label>
                                <input type="text" name="nome" value="<?= htmlspecialchars($modeloEditar->getNome()) ?>" required>
                            </div>
                            <div class="campo-modal">
                                <label>Marca</label>
                                <select name="codigoMarca" required>
                                    <?php foreach ($marcas as $marca): ?>
                                        <option
                                            value="<?= $marca['codigoMarca'] ?>"
                                            <?= $marca['codigoMarca'] == $modeloEditar->getCodigoMarca() ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($marca['marca']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="modal-aviso">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>
                                    Tem a certeza de que pretende editar
                                    este fabricante?
                                </span>
                            </div>
                            <div class="modal-acoes">
                                <a href="cadastroDeModelo.php" class="btn-cancelarr"> Cancelar </a>
                                <button type="submit" name="guardarEdicao" class="btn-confirmar-apagar"> Guardar alterações </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </main>
</body>

</html>