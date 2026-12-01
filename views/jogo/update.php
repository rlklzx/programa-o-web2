<?php
    // Incluir o arquivo de autoload
    require "../../autoload.php";

    // Instanciar um objeto da classe Jogo
    $jogo = new Jogo();

    // Definir os valores dos atributos
    //$jogo->setId($_POST['id']);
    $jogo->setTitulo($_POST['titulo']);
    $jogo->setGenero($_POST['Genero']);
    $jogo->setValorDiaria($_POST['valorDiaria']);

    // Instanciar um objeto da classe Plataforma
    $plataforma = new Plataforma();
    $plataforma->setId($_POST['id_plataforma']);

    // Associar a plataforma ao jogo
    $jogo->setPlataforma($plataforma);

    // Instanciar um objeto da classe JogoDAO
    $dao = new JogoDAO();

    // Invocar o método update
    if($dao->update($jogo)) {
        header('Location: index.php');
        exit;
    } else {
        echo "Erro ao atualizar o jogo.";
    }
?>