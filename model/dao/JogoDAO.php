<?php
    class JogoDAO {
        public function create($jogo) {
            try {
                $query = BD::getConexao()->prepare(
                    "INSERT INTO jogo
                    (titulo, genero, valor_diaria, id_plataforma)
                    VALUES (:t, :g, :v, :p)"
                );

                $query->bindValue(':t', $jogo->getTitulo(), PDO::PARAM_STR);
                $query->bindValue(':g', $jogo->getGenero(), PDO::PARAM_STR);
                $query->bindValue(':v', $jogo->getValorDiaria(), PDO::PARAM_STR);
                $query->bindValue(':p', $jogo->getPlataforma()->getId(), PDO::PARAM_INT);

                return $query->execute();
            }
            catch(PDOException $e) {
                echo "Erro #1: " . $e->getMessage();
                return false;
            }
        }

        public function read() {
            try {
                $query = BD::getConexao()->prepare(
                    "SELECT * FROM jogo"
                );

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                    return array();
                }

                $listaJogos = array();
                $daoPlataforma = new PlataformaDAO();

                foreach($query->fetchAll(PDO::FETCH_ASSOC) as $linha) {
                    $jogo = new Jogo();

                    $jogo->setId($linha['id_jogo']);
                    $jogo->setTitulo($linha['titulo']);
                    $jogo->setGenero($linha['genero']);
                    $jogo->setValorDiaria($linha['valor_diaria']);

                    // Associação com Plataforma
                    $plataforma = $daoPlataforma->find($linha['id_plataforma']);
                    $jogo->setPlataforma($plataforma);

                    array_push($listaJogos, $jogo);
                }

                return $listaJogos;
            }
            catch(PDOException $e) {
                echo "Erro #2: " . $e->getMessage();
                return array();
            }
        }

        public function find($id) {
            try {
                $query = BD::getConexao()->prepare(
                    "SELECT * FROM jogo WHERE id_jogo = :i"
                );

                $query->bindValue(':i', $id, PDO::PARAM_INT);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                    return null;
                }

                $jogo = null;

                if($linha = $query->fetch(PDO::FETCH_ASSOC)) {
                    $jogo = new Jogo();

                    $jogo->setId($linha['id_jogo']);
                    $jogo->setTitulo($linha['titulo']);
                    $jogo->setGenero($linha['genero']);
                    $jogo->setValorDiaria($linha['valor_diaria']);

                    $daoPlataforma = new PlataformaDAO();
                    $plataforma = $daoPlataforma->find($linha['id_plataforma']);
                    $jogo->setPlataforma($plataforma);
                }

                return $jogo;
            }
            catch(PDOException $e) {
                echo "Erro #3: " . $e->getMessage();
                return null;
            }
        }

        public function update($jogo) {
            try {
                $query = BD::getConexao()->prepare(
                    "UPDATE jogo
                    SET titulo = :t,
                        genero = :g,
                        valor_diaria = :v,
                        id_plataforma = :p
                    WHERE id_jogo = :i"
                );

                $query->bindValue(':t', $jogo->getTitulo(), PDO::PARAM_STR);
                $query->bindValue(':g', $jogo->getGenero(), PDO::PARAM_STR);
                $query->bindValue(':v', $jogo->getValorDiaria(), PDO::PARAM_STR);
                $query->bindValue(':p', $jogo->getPlataforma()->getId(), PDO::PARAM_INT);
                $query->bindValue(':i', $jogo->getId(), PDO::PARAM_INT);

                return $query->execute();
            }
            catch(PDOException $e) {
                echo "Erro #4: " . $e->getMessage();
                return false;
            }
        }

        public function destroy($id) {
            try {
                $query = BD::getConexao()->prepare(
                    "DELETE FROM jogo WHERE id_jogo = :i"
                );

                $query->bindValue(':i', $id, PDO::PARAM_INT);

                return $query->execute();
            }
            catch(PDOException $e) {
                echo "Erro #5: " . $e->getMessage();
                return false;
            }
        }
    }
?>