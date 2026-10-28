<?php
function ctrlLogout(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container): \Emeset\Response {
    
    // Esborrem sessió del usuari que ha fet login.
    $response->unsetSession("user_id");
    $response->unsetSession("user_nom");
    $response->unsetSession("user_avatar");
    
    // Redirigim a l'inici
    $response->redirect("Location: /public/?r=");
    
    return $response;
}