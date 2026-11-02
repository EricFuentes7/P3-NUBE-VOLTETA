<?php

// Middleware que només deixa passar els administradors
function admin(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container, callable $next): \Emeset\Response
{
    // Mirem si hi ha algú amb la sessió iniciada i quin rol té
    $user = $request->get("SESSION", "user_id");
    $rol = $request->get("SESSION", "user_rol");

    // Si no ha iniciat sessió, el portem a iniciar-la
    if (is_null($user))
    {
        $response->redirect("Location: /?r=signIn");
        return $response;
    }

    // Si ha iniciat sessió però no és admin, el tornem a l'inici
    if ($rol !== "admin")
    {
        $response->redirect("Location: /");
        return $response;
    }

    // És admin, així que el deixem continuar cap al controlador
    return $next($request, $response, $container);
}