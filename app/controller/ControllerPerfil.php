
<?php

require_once __DIR__ . '/../model/perfil.php';

class ControllerPerfil
{
    private $conexao;

    public function __construct($conexao)
    {
        $this->conexao = $conexao;
    }

    // Validar e normalizar os códigos das permissões seleccionadas
    private function validarPermissoes($permissoes)
    {
        if (!is_array($permissoes)) {
            return false;
        }
        $ids = [];
        foreach ($permissoes as $id) {
            if (filter_var($id, FILTER_VALIDATE_INT) === false || (int) $id <= 0) {
                return false;
            }
            $ids[] = (int) $id;
        }
        return array_values(array_unique($ids));
    }

    // Listar todos os perfis
    public function listar()
    {
        $sql = "SELECT codigoPerfil, nome
                FROM perfil
                ORDER BY nome ASC";
        $resultado = $this->conexao->query($sql);
        $perfis = [];

        if ($resultado) {
            while ($linha = $resultado->fetch_assoc()) {
                $perfis[] = new Perfil($linha['codigoPerfil'], $linha['nome']);
            }
        }
        return $perfis;
    }

    // Procurar um perfil pelo código
    public function encontrarId($codigoPerfil)
    {
        $codigoPerfil = (int) $codigoPerfil;
        if ($codigoPerfil <= 0) {
            return null;
        }
        $sql = "SELECT codigoPerfil, nome
                FROM perfil
                WHERE codigoPerfil = $codigoPerfil";
        $resultado = $this->conexao->query($sql);
        if ($resultado && $resultado->num_rows > 0) {
            $linha = $resultado->fetch_assoc();
            return new Perfil( $linha['codigoPerfil'], $linha['nome'] );
        }
        return null;
    }

    // Listar todas as permissões disponíveis
    public function listarPermissoes()
    {
        $sql = "SELECT codigoPermissao, chave, descricao, modulo
                FROM permissao
                ORDER BY modulo ASC, codigoPermissao ASC";
        $resultado = $this->conexao->query($sql);
        $permissoes = [];
        if ($resultado) {
            while ($linha = $resultado->fetch_assoc()) {
                $permissoes[] = $linha;
            }
        }
        return $permissoes;
    }

    // Listar os códigos das permissões de um perfil
    public function listarPermissoesPerfil($codigoPerfil)
    {
        $codigoPerfil = (int) $codigoPerfil;
        if ($codigoPerfil <= 0) {
            return [];
        }
        $sql = "SELECT codigoPermissao
                FROM perfil_permissao
                WHERE codigoPerfil = $codigoPerfil";
        $resultado = $this->conexao->query($sql);
        $permissoes = [];
        if ($resultado) {
            while ($linha = $resultado->fetch_assoc()) {
                $permissoes[] = (int) $linha['codigoPermissao'];
            }
        }
        return $permissoes;
    }

    // Verificar se o nome do perfil já existe
    private function nomeExiste($nome, $codigoExcluir = 0)
    {
        $nome = $this->conexao->real_escape_string(trim($nome));
        $codigoExcluir = (int) $codigoExcluir;
        $sql = "SELECT codigoPerfil
                FROM perfil
                WHERE LOWER(nome) = LOWER('$nome')
                AND codigoPerfil != $codigoExcluir";
        $resultado = $this->conexao->query($sql);
        return $resultado && $resultado->num_rows > 0;
    }

    // Inserir as permissões seleccionadas
    private function associarPermissoes($codigoPerfil, $permissoes)
    {
        $codigoPerfil = (int) $codigoPerfil;
        $permissoes = $this->validarPermissoes($permissoes);

        if ($permissoes === false) {
            return false;
        }

        // Permite criar um perfil sem permissões seleccionadas
        if (empty($permissoes)) {
            return true;
        }

        $ids = implode(',', $permissoes);

        // Confirmar que todos os códigos existem
        $sql = "SELECT codigoPermissao
                FROM permissao
                WHERE codigoPermissao IN ($ids)";

        $resultado = $this->conexao->query($sql);

        if (!$resultado || $resultado->num_rows !== count($permissoes)) {
            return false;
        }

        foreach ($permissoes as $codigoPermissao) {
            $sql = "INSERT INTO perfil_permissao
                    (codigoPerfil, codigoPermissao)
                    VALUES ($codigoPerfil, $codigoPermissao)";

            if (!$this->conexao->query($sql)) {
                return false;
            }
        }

        return true;
    }

    // Criar um perfil com as permissões seleccionadas
    public function criar($perfil, $permissoes = [])
    {
        $nome = trim($perfil->getNome());

        if ($nome === '' || strlen($nome) > 30) {
            return false;
        }

        if ($this->nomeExiste($nome)) {
            return false;
        }

        $permissoes = $this->validarPermissoes($permissoes);

        if ($permissoes === false) {
            return false;
        }

        $nome = $this->conexao->real_escape_string($nome);

        $this->conexao->begin_transaction();

        try {
            $sql = "INSERT INTO perfil (nome)
                    VALUES ('$nome')";

            if (!$this->conexao->query($sql)) {
                throw new Exception("Não foi possível criar o perfil.");
            }

            $codigoPerfil = $this->conexao->insert_id;

            if (!$this->associarPermissoes($codigoPerfil, $permissoes)) {
                throw new Exception("Não foi possível associar as permissões.");
            }

            $this->conexao->commit();

            return true;
        } catch (Throwable $e) {
            $this->conexao->rollback();
            return false;
        }
    }

    // Editar o nome e actualizar as permissões de um perfil
    public function editar($perfil, $permissoes = [])
    {
        $codigoPerfil = (int) $perfil->getCodigoPerfil();
        $nome = trim($perfil->getNome());

        if ($codigoPerfil <= 0 || $nome === '' || strlen($nome) > 30) {
            return false;
        }

        if ($this->encontrarId($codigoPerfil) === null) {
            return false;
        }

        if ($this->nomeExiste($nome, $codigoPerfil)) {
            return false;
        }

        $permissoes = $this->validarPermissoes($permissoes);

        if ($permissoes === false) {
            return false;
        }

        $nome = $this->conexao->real_escape_string($nome);

        $this->conexao->begin_transaction();

        try {
            $sql = "UPDATE perfil
                    SET nome = '$nome'
                    WHERE codigoPerfil = $codigoPerfil";
            if (!$this->conexao->query($sql)) {
                throw new Exception("Não foi possível editar o perfil.");
            }

            // Remover as associações antigas
            $sql = "DELETE FROM perfil_permissao
                    WHERE codigoPerfil = $codigoPerfil";
            if (!$this->conexao->query($sql)) {
                throw new Exception("Não foi possível actualizar as permissões.");
            }
            // Guardar as novas associações
            if (!$this->associarPermissoes($codigoPerfil, $permissoes)) {
                throw new Exception("Não foi possível associar as permissões.");
            }
            $this->conexao->commit();
            return true;
        } catch (Throwable $e) {
            $this->conexao->rollback();
            return false;
        }
    }

    // Eliminar um perfil sem utilizadores associados
    public function remover($codigoPerfil)
    {
        $codigoPerfil = (int) $codigoPerfil;
        if ($codigoPerfil <= 0) {
            return false;
        }
        $perfil = $this->encontrarId($codigoPerfil);
        if ($perfil === null) {
            return false;
        }
        // Não permitir eliminar perfis atribuídos a utilizadores
        $sql = "SELECT codigoUsuario
                FROM usuario
                WHERE codigoPerfil = $codigoPerfil
                LIMIT 1";
        $resultado = $this->conexao->query($sql);
        if (!$resultado || $resultado->num_rows > 0) {
            return false;
        }
        $sql = "DELETE FROM perfil
                WHERE codigoPerfil = $codigoPerfil";
        return $this->conexao->query($sql);
    }
}
?>