<?php
// Mensagens de sucesso / erro / aviso. Ficam na sessão para sobreviverem ao redirect.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function definirMensagem($tipo, $texto)
{
    $_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];
}
function msgSucesso($texto)
{
    definirMensagem('sucesso', $texto);
}
function msgErro($texto)
{
    definirMensagem('erro', $texto);
}
function msgAviso($texto)
{
    definirMensagem('aviso', $texto);
}

function exibirMensagem()
{
    if (empty($_SESSION['mensagem'])) {
        return;
    }
    $m = $_SESSION['mensagem'];
    unset($_SESSION['mensagem']);

    $icones = [
        'sucesso' => 'fa-circle-check',
        'erro'    => 'fa-circle-xmark',
        'aviso'   => 'fa-triangle-exclamation',
    ];
    $tipo = isset($icones[$m['tipo']]) ? $m['tipo'] : 'erro';

    echo "<div class='mensagem mensagem-$tipo' role='alert'>
            <i class='fa-solid {$icones[$tipo]}'></i>
            <span>" . htmlspecialchars($m['texto']) . "</span>
          </div>";
}

function redirecionar($pagina)
{
    header("Location: $pagina");
    exit;
}

// Quantos registos de $tabela apontam para o item $id
function contarRegistos($conexao, $tabela, $coluna, $id)
{
    $id = (int) $id;
    $resultado = mysqli_query($conexao, "SELECT COUNT(*) AS total FROM $tabela WHERE $coluna = $id");
    if (!$resultado) {
        return 0;
    }
    $linha = mysqli_fetch_assoc($resultado);
    return (int) $linha['total'];
}

// $dependencias = ['celular(es)' => 3, 'modelo(s)' => 2]
function mensagemBloqueioApagar($item, array $dependencias)
{
    $partes = [];
    foreach ($dependencias as $rotulo => $total) {
        $partes[] = $total . ' ' . $rotulo;
    }
    $lista = count($partes) > 1
        ? implode(', ', array_slice($partes, 0, -1)) . ' e ' . end($partes)
        : $partes[0];

    return "Não é possível apagar $item: já está em uso em $lista. Remova ou altere primeiro esses registos.";
}

// Rede de segurança: se a BD recusar o DELETE (erro 1451 = chave estrangeira)
function mensagemFalhaApagar($conexao, $item)
{
    if (mysqli_errno($conexao) == 1451) {
        return "Não é possível apagar $item: está relacionado com outros registos do sistema.";
    }
    return "Não foi possível apagar $item. Tente novamente.";
}
