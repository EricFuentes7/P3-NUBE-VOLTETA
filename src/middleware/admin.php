<?php

function admin(\Emeset\Request $request, \Emeset\Response $response, \Emeset\Container $container, callable $next): \Emeset\Response
{
    $user = $request->get("SESSION", "user_id");
    $rol = $request->get("SESSION", "user_rol");

    if (is_null($user))
    {
        $response->redirect("Location: /?r=signIn");
        return $response;
    }

    if ($rol !== "admin")
    {
        $response->redirect("Location: /");
        return $response;
    }

    return $next($request, $response, $container);
}
