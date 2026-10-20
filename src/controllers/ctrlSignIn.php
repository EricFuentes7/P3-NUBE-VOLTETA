<?php

function ctrlSignIn(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response{

    $response->setTemplate("signIn.php");

    return $response;
}
