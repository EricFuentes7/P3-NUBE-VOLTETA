<?php

/**
 * Aquest fitxer és un exemple de Front Controller, pel qual passen totes les requests.
 */

 include "../src/config.php";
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


// Models
 include "../src/Models/Db.php";
 include "../src/Models/Rates.php";
 include "../src/Models/Bicycles.php";
 include "../src/Models/SignIn.php";
 include "../src/Models/SignUp.php";



/**
  * Carreguem les classes del Framework Emeset
*/
  
 include "../src/Emeset/Container.php";
 include "../src/Emeset/Request.php";
 include "../src/Emeset/Response.php";
 include "../src/Container.php";

 $request = new \Emeset\Request();
 $response = new \Emeset\Response();
 $container = new \Container($config); 
 /* 
  * Aquesta és la part que fa que funcioni el Front Controller.
  * Si no hi ha cap paràmetre, carreguem la pàgina d'inici.
  * Si hi ha paràmetre, carreguem la pàgina que correspongui.
  * Si no existeix la pàgina, carreguem la pàgina d'error.
  */
 $r = $request->get("INPUT_REQUEST", "r") ?? '';
 
 /* Front Controller, aquí es decideix quina acció s'executa */
if($r == "") $response = ctrlIndex($request, $response, $container);

elseif($r == "json") $response = ctrlJson($request, $response, $container);

elseif ($r == "about") $response = ctrlAbout($request, $response, $container);

elseif ($r == "signUp") $response = ctrlSignUp($request, $response, $container);

elseif ($r == "gallery") $response = ctrlGallery($request, $response, $container);

elseif ($r == "policy") $response = ctrlPolicy($request, $response, $container);

elseif ($r == "rates") $response = ctrlRates($request, $response, $container);

elseif ($r == "signIn") $response = ctrlSignIn($request, $response, $container);

elseif ($r == "legal") $response = ctrlLegal($request, $response, $container);

elseif ($r == "bicycle") $response = ctrlBicycle($request, $response, $container);

else echo "No existeix la ruta";

 /* Enviem la resposta al client. */
 $response->execute();