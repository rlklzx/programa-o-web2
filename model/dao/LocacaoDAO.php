<?php
class LocacaoDAO {
    private mysqli $db;
    public function __construct(){ $this->db=BD::getConexao(); }
    public function read(): array { return $this->db->query("SELECT l.*,c.nome AS cliente FROM locacao l JOIN cliente c ON c.id_cliente=l.id_cliente ORDER BY l.id_locacao DESC")->fetch_all(MYSQLI_ASSOC); }
    public function create(int $cliente,string $prevista,array $exemplares): void {
        $exemplares=array_values(array_unique(array_map('intval',$exemplares)));
        if (!$exemplares || $prevista<date('Y-m-d')) throw new RuntimeException('Selecione exemplares e uma data prevista válida.');
        $this->db->begin_transaction();
        try {
            $stmt=$this->db->prepare('INSERT INTO locacao(id_cliente,data_locacao,data_prevista) VALUES (?,CURDATE(),?)');
            $stmt->bind_param('is',$cliente,$prevista); $stmt->execute(); $id=$this->db->insert_id;
            $lock=$this->db->prepare('SELECT disponivel FROM exemplar WHERE id_exemplar=? FOR UPDATE');
            $link=$this->db->prepare('INSERT INTO locacao_exemplar(id_locacao,id_exemplar) VALUES (?,?)');
            $up=$this->db->prepare('UPDATE exemplar SET disponivel=0 WHERE id_exemplar=?');
            foreach($exemplares as $ex){
                $lock->bind_param('i',$ex); $lock->execute(); $r=$lock->get_result()->fetch_assoc();
                if(!$r || (int)$r['disponivel']!==1) throw new RuntimeException('Exemplar indisponível: '.$ex);
                $link->bind_param('ii',$id,$ex); $link->execute(); $up->bind_param('i',$ex); $up->execute();
            }
            $this->db->commit();
        } catch(Throwable $e){ $this->db->rollback(); throw $e; }
    }
    public function devolver(int $id): void {
        $this->db->begin_transaction();
        try {
            $stmt=$this->db->prepare('SELECT data_devolucao FROM locacao WHERE id_locacao=? FOR UPDATE');
            $stmt->bind_param('i',$id); $stmt->execute(); $r=$stmt->get_result()->fetch_assoc();
            if(!$r || $r['data_devolucao']!==null) throw new RuntimeException('Locação inexistente ou já devolvida.');
            $stmt=$this->db->prepare('UPDATE locacao SET data_devolucao=CURDATE() WHERE id_locacao=?');$stmt->bind_param('i',$id);$stmt->execute();
            $stmt=$this->db->prepare('UPDATE exemplar e JOIN locacao_exemplar le ON le.id_exemplar=e.id_exemplar SET e.disponivel=1 WHERE le.id_locacao=?');$stmt->bind_param('i',$id);$stmt->execute();
            $this->db->commit();
        } catch(Throwable $e){$this->db->rollback();throw $e;}
    }
}
