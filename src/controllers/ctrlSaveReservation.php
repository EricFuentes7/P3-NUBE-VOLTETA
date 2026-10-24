<?php

function ctrlSaveReservation(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{

    $response->setTemplate("saveReservation.php");

    return $response;
}
