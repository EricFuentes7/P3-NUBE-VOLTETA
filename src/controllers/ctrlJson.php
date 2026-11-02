<?php

function ctrlJson(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{

    // Dades d'exemple que retornem en format JSON
    $response->set("data", ["name" => "John", "surname" => "Doe"]);
    $response->setJson();

    return $response;
}