<?php
    // Incluir o arquivo de autoload
    require "../../autoload.php";

    // Instanciar um objeto da classe jogo$jogo (bean)
    $jogo = new Jogo();

    // Definir os valores dos atributos a partir do form
    $jogo->setTitulo($_POST['titulo']);
    $jogo->setGenero($_POST['genero']);
    $jogo->setValorDiaria($_POST['valorDiaria']);

    // Instanciar um objeto da Plataforma
    $plataforma = new Plataforma();
    $plataforma->setId($_POST['id_plataforma']);

    // Definir a categoria no jogo$jogo
    $jogo->setPlataforma($plataforma);

    // Instanciar um objeto da classe jogoDAO
    $dao = new JogoDAO();

    // Invocar o método create
    $dao->create($jogo);

    // Redirecionar para o index (COMENTAR CASO NÃO FUNCIONE)
    header('Location: index.php');