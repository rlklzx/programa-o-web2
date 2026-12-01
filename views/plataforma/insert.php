<?php
// Incluir o arquivo de autoload
require "../../autoload.php";

// Verificar se o formulário enviou o nome
if (!isset($_POST['Nome']) || trim($_POST['Nome']) === '') {
    die("Erro: o nome da plataforma não foi informado.");
}

// Instanciar um objeto da classe Plataforma (bean)
$plataforma = new Plataforma();

// Definir os valores dos atributos a partir do formulário
$plataforma->setNome($_POST['Nome']);

// Instanciar um objeto da classe PlataformaDAO
$dao = new PlataformaDAO();

// Invocar o método create
$dao->create($plataforma);

// Redirecionar para o index
header('Location: index.php');
exit;
?>