
<?php

/*
|--------------------------------------------------------------------------
| GESTÃO DINÂMICA DE PERMISSÕES
|--------------------------------------------------------------------------
|
| Os perfis e as permissões são definidos na base de dados.
|
| 1 = operador
| 2 = superOperador
| 3 = administrador
| 4 = auditor
|
*/

// Verificar se existe um utilizador autenticado
if (!isset($_SESSION['codigoPerfil'])) {
    header("Location: login.php");
    exit;
}

// Obter o perfil do utilizador autenticado
$codigoPerfil = (int) $_SESSION['codigoPerfil'];


/*
|--------------------------------------------------------------------------
| VERIFICAR PERMISSÃO
|--------------------------------------------------------------------------
*/

function temPermissao($chave)
{
    global $conexao;

    if (
        !isset($_SESSION['codigoPerfil']) ||
        !isset($conexao) ||
        !($conexao instanceof mysqli)
    ) {
        return false;
    }

    $codigoPerfil = (int) $_SESSION['codigoPerfil'];

    // Evitar chaves vazias
    if (!is_string($chave) || trim($chave) === '') {
        return false;
    }

    // Escapar a chave para a consulta SQL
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


/*
|--------------------------------------------------------------------------
| LISTAR
|--------------------------------------------------------------------------
*/

function podeListar($chave = null)
{
    return $chave !== null && temPermissao($chave);
}


/*
|--------------------------------------------------------------------------
| ADICIONAR
|--------------------------------------------------------------------------
*/

function podeAdicionar($chave = null)
{
    return $chave !== null && temPermissao($chave);
}


/*
|--------------------------------------------------------------------------
| EDITAR
|--------------------------------------------------------------------------
*/

function podeEditar($chave = null)
{
    return $chave !== null && temPermissao($chave);
}


/*
|--------------------------------------------------------------------------
| APAGAR
|--------------------------------------------------------------------------
*/

function podeApagar($chave = null)
{
    return $chave !== null && temPermissao($chave);
}


/*
|--------------------------------------------------------------------------
| GERIR UTILIZADORES
|--------------------------------------------------------------------------
*/

function podeGerirUsuarios()
{
    return temPermissao('usuarios.gerir');
}


/*
|--------------------------------------------------------------------------
| GERIR PERFIS E PERMISSÕES
|--------------------------------------------------------------------------
*/

function podeGerirPerfis()
{
    return temPermissao('perfis.gerir');
}


/*
|--------------------------------------------------------------------------
| CONSULTAR LOGS
|--------------------------------------------------------------------------
*/

function podeVerLogs()
{
    return temPermissao('logs.consultar');
}


/*
|--------------------------------------------------------------------------
| EXIGIR UMA PERMISSÃO
|--------------------------------------------------------------------------
*/

function exigirPermissao($chave)
{
    if (!temPermissao($chave)) {
        http_response_code(403);
        die("Acesso negado. Não tem permissão para executar esta operação.");
    }
}


/*
|--------------------------------------------------------------------------
| EXIGIR GESTÃO DE UTILIZADORES
|--------------------------------------------------------------------------
*/

function exigirGestaoUsuarios()
{
    if (!podeGerirUsuarios()) {
        http_response_code(403);
        die("Acesso negado. Não tem permissão para gerir utilizadores.");
    }
}


/*
|--------------------------------------------------------------------------
| EXIGIR GESTÃO DE PERFIS
|--------------------------------------------------------------------------
*/

function exigirGestaoPerfis()
{
    if (!podeGerirPerfis()) {
        http_response_code(403);
        die("Acesso negado. Não tem permissão para gerir perfis.");
    }
}


/*
|--------------------------------------------------------------------------
| EXIGIR ACESSO AOS LOGS
|--------------------------------------------------------------------------
*/

function exigirLogs()
{
    if (!podeVerLogs()) {
        http_response_code(403);
        die("Acesso negado. Não tem permissão para consultar os logs.");
    }
}
