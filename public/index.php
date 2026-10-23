<?php

include "../src/config.php";

include "../src/Emeset/Container.php";
include "../src/Emeset/Request.php";
include "../src/Emeset/Response.php";

$request = new \Emeset\Request();
$response = new \Emeset\Response();
$container = new \Emeset\Container($config);

include "../src/controllers/ctrlIndex.php";
include "../src/controllers/ctrlJson.php";
include "../src/controllers/ctrlAbout.php";
include "../src/controllers/ctrlSignUp.php";
include "../src/controllers/ctrlGallery.php";
include "../src/controllers/ctrlPolicy.php";
include "../src/controllers/ctrlRates.php";
include "../src/controllers/ctrlSignIn.php";
include "../src/controllers/ctrlLegal.php";
include "../src/controllers/ctrlBicycle.php";

include "../src/Models/Rates.php";

$r = $request->get("INPUT_REQUEST", "r") ?? '';

if ($r == "") $response = ctrlIndex($request, $response, $container);
elseif ($r == "json") $response = ctrlJson($request, $response, $container);
elseif ($r == "about") $response = ctrlAbout($request, $response, $container);
elseif ($r == "signUp") $response = ctrlSignUp($request, $response, $container);
elseif ($r == "gallery") $response = ctrlGallery($request, $response, $container);
elseif ($r == "policy") $response = ctrlPolicy($request, $response, $container);
elseif ($r == "rates") $response = ctrlRates($request, $response, $container);
elseif ($r == "signIn") $response = ctrlSignIn($request, $response, $container);
elseif ($r == "legal") $response = ctrlLegal($request, $response, $container);
elseif ($r == "bicycle") $response = ctrlBicycle($request, $response, $container);
else echo "No existeix la ruta";

$response->execute();
