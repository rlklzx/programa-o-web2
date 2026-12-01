<?php
    // Incluir o arquivo de autoload
    require "../../autoload.php";

    // Instanciar um objeto da classe jogo$plataforma (bean)
    $plataforma = new Plataforma();

    // Definir os valores dos atributos a partir do form
    $plataforma->setPlataforma($_POST['Id_Plataforma']);
    $plataforma->setId($_POST['id']);
    $plataforma->setNome($_POST['Nome']);

    // Instanciar um objeto da classe filmeDAO
    $dao = new PlataformaDAO();

    // Invocar o método update
    $dao->update($plataforma);

    // Redirecionar para o index (COMENTAR CASO NÃO FUNCIONE)
    header('Location: index.php');