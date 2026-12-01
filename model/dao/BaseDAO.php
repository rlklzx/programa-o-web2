<?php
abstract class BaseDAO {
    protected mysqli $conn;
    protected string $tabela;
    protected string $chave;
    protected array $campos;
    public function __construct() { $this->conn = BD::getConexao(); }
    public function listar(): array {
        $r = $this->conn->query('SELECT * FROM `' . $this->tabela . '` ORDER BY `' . $this->chave . '` DESC');
        return $r->fetch_all(MYSQLI_ASSOC);
    }
    public function buscar(int $id): ?array {
        $sql = 'SELECT * FROM `' . $this->tabela . '` WHERE `' . $this->chave . '` = ?';
        $s = $this->conn->prepare($sql); $s->bind_param('i', $id); $s->execute();
        return $s->get_result()->fetch_assoc() ?: null;
    }
    public function salvar(array $dados, int $id = 0): void {
        $campos = $this->campos;
        $valores = array_map(fn($campo) => $dados[$campo] ?? null, $campos);
        if ($id > 0) {
            $sets = implode(', ', array_map(fn($c) => '`' . $c . '` = ?', $campos));
            $sql = 'UPDATE `' . $this->tabela . '` SET ' . $sets . ' WHERE `' . $this->chave . '` = ?';
            $valores[] = $id;
        } else {
            $colunas = implode(', ', array_map(fn($c) => '`' . $c . '`', $campos));
            $sql = 'INSERT INTO `' . $this->tabela . '` (' . $colunas . ') VALUES (' . implode(',', array_fill(0, count($campos), '?')) . ')';
        }
        $s = $this->conn->prepare($sql);
        $tipos = str_repeat('s', count($valores));
        $s->bind_param($tipos, ...$valores); $s->execute();
    }
    public function excluir(int $id): void {
        $s = $this->conn->prepare('DELETE FROM `' . $this->tabela . '` WHERE `' . $this->chave . '` = ?');
        $s->bind_param('i', $id); $s->execute();
    }
}
