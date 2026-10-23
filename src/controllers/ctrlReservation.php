<?php

function ctrlReservation(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response
{

    $response->setTemplate("reservation.php");

    return $response;
}
