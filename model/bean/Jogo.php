<?php
    class Jogo {
        // Atributos
        private $id;
        private $titulo;
        private $genero;
        private $valorDiaria;
        private $plataforma;

        public function getId() {
            return $this->id;
        }

        public function setId($id) {
            $this->id = $id;
        }

        public function getTitulo() {
            return $this->titulo;
        }

        public function setTitulo($titulo) {
            $this->titulo = $titulo;
        }

        public function getGenero() {
            return $this->genero;
        }

        public function setGenero($genero) {
            $this->genero = $genero;
        }

        public function getValorDiaria() {
            return $this->valorDiaria;
        }

        public function setValorDiaria($valorDiaria) {
            $this->valorDiaria = $valorDiaria;
        }

        // Associação com Plataforma
        public function getPlataforma() {
            return $this->plataforma;
        }

        public function setPlataforma($plataforma) {
            $this->plataforma = $plataforma;
        }
    }
?>