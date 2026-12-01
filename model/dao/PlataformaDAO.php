<?php
    class PlataformaDAO {
        public function create($plataforma) {
            try {
                $query = BD::getConexao()->prepare(
                    "INSERT INTO plataforma(nome) 
                    VALUES (:n)"
                );
                $query->bindValue(':n', $plataforma->getNome(), PDO::PARAM_STR);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }
            }
            catch(PDOException $e) {
                echo "Erro #1: " . $e->getMessage();
            }
        }

        public function read() {
            try {
                $query = BD::getConexao()->prepare("SELECT * FROM plataforma");
                
                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }

                $listaplataforma = array();
                foreach($query->fetchAll(PDO::FETCH_ASSOC) as $linha) {
                    $plataforma = new Plataforma(); // Classe bean
                    $plataforma->setId($linha['id_plataforma']);
                    $plataforma->setNome($linha['nome']);



                    array_push($listaplataforma, $plataforma);
                }
                
                return $listaplataforma;
            } 
            catch(PDOException $e) {
                echo "Erro #2: " . $e->getMessage();
            }            
        }
        
        public function find($id) {
            try {
                $query = BD::getConexao()->prepare("SELECT * FROM plataforma WHERE id_plataforma = :i");
                $query->bindValue(':i', $id, PDO::PARAM_INT);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }

                if($linha=$query->fetch(PDO::FETCH_ASSOC)) {
                    $plataforma = new Plataforma(); // Classe bean
                    $plataforma->setId($linha['id_plataforma']);
                    $plataforma->setNome($linha['nome']);

                    return $plataforma;
                }
                
                
            } 
            catch(PDOException $e) {
                echo "Erro #2: " . $e->getMessage();
            }            
        }



        public function update($plataforma) {
            try {
                $query = BD::getConexao()->prepare(
                    "UPDATE jogo
                    SET titulo = :t, genero = :g, valor_diaria= :v, id_plataforma = :p
                    WHERE id_jogo = :i"
                );
                $query->bindValue(':n', $plataforma->getNome(), PDO::PARAM_STR);
                $query->bindValue(':i', $plataforma->getId(), PDO::PARAM_INT);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }
            }
            catch(PDOException $e) {
                echo "Erro #4: " . $e->getMessage();
            }
        }

        public function destroy($id) {
            try {
                $query = BD::getConexao()->prepare(
                    "DELETE FROM jogo
                    WHERE id_jogo = :i"
                );                
                $query->bindValue(':i', $id, PDO::PARAM_INT);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }
            }
            catch(PDOException $e) {
                echo "Erro #5: " . $e->getMessage();
            }
        }
    }