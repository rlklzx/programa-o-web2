<?php
    class BD {
        public static function getConexao() {
            $conn = new PDO(
                "mysql:host=localhost;dbname=bd_gameloc",
                "root",
                "root"
            );

            return $conn;
        }
    }