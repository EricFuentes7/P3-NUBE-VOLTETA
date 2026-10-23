<?php

function ctrlBicycle(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{

    // Obtenim la configuració de la base de dades
    global $config;

    // Connectem amb MySQL
    $db = new PDO(
        $config["db"]["dsn"],
        $config["db"]["user"],
        $config["db"]["password"]
    );

    // Consultem totes les bicicletes
    $sql = "SELECT * FROM bicicleta";
    $stmt = $db->query($sql);

    // Guardem els resultats en un array
    $bicicletes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Enviem les dades a la vista
    $response->set("bicicletes", $bicicletes);

    // Carreguem la vista
    $response->setTemplate("bicycle.php");

    return $response;
}
