<?php

if (!isset($_SESSION['codigoPerfil'])) {
    header("Location: login.php");
    exit;
}

$codigoPerfil = (int) $_SESSION['codigoPerfil'];

function temPermissao($chave){
    global $conexao;
    if ( !isset($_SESSION['codigoPerfil']) || !isset($conexao) || !($conexao instanceof mysqli) ) {
        return false;
    }

    $codigoPerfil = (int) $_SESSION['codigoPerfil'];

    if (!is_string($chave) || trim($chave) === '') {
        return false;
    }

    $chave = $conexao->real_escape_string($chave);

    $sql = "
        SELECT 1
        FROM perfil_permissao AS pp
        INNER JOIN permissao AS p
            ON p.codigoPermissao = pp.codigoPermissao
        WHERE pp.codigoPerfil = $codigoPerfil
        AND p.chave = '$chave'
        LIMIT 1
    ";

    $resultado = $conexao->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        return true;
    }

    return false;
}

function podeListar($chave = null)
{
    return $chave !== null && temPermissao($chave);
}

function podeAdicionar($chave = null)
{
    return $chave !== null && temPermissao($chave);
}

function podeEditar($chave = null)
{
    return $chave !== null && temPermissao($chave);
}

function podeApagar($chave = null)
{
    return $chave !== null && temPermissao($chave);
}

function podeGerirUsuarios()
{
    return temPermissao('usuarios.gerir');
}

function podeGerirPerfis()
{
    return temPermissao('perfis.gerir');
}

function podeVerLogs()
{
    return temPermissao('logs.consultar');
}

function exigirPermissao($chave)
{
    if (!temPermissao($chave)) {
        http_response_code(403);
        die("Acesso negado. Não tem permissão para executar esta operação.");
    }
}

function exigirGestaoUsuarios()
{
    if (!podeGerirUsuarios()) {
        http_response_code(403);
        die("Acesso negado. Não tem permissão para gerir utilizadores.");
    }
}

function exigirGestaoPerfis()
{
    if (!podeGerirPerfis()) {
        http_response_code(403);
        die("Acesso negado. Não tem permissão para gerir perfis.");
    }
}


function exigirLogs()
{
    if (!podeVerLogs()) {
        http_response_code(403);
        die("Acesso negado. Não tem permissão para consultar os logs.");
    }
}
