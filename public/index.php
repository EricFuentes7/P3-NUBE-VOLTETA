<?php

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
 include "../src/controllers/ctrlReservation.php";
 include "../src/controllers/ctrlSaveReservation.php";
 include "../src/controllers/ctrlLogout.php";
 include "../src/controllers/ctrlRentalHistory.php";
 include "../src/controllers/ctrlProfile.php";
 include "../src/controllers/ctrlCancellation.php";
 include "../src/controllers/ctrlRating.php";


 

 
 // Models
 include "../src/Models/Db.php";
 include "../src/Models/Rates.php";
 include "../src/Models/Bicycles.php";
 include "../src/Models/SignIn.php";
 include "../src/Models/SignUp.php";
 include "../src/Models/Reservations.php";
 include "../src/Models/RentalHistory.php";
 include "../src/Models/Profile.php";
 include "../src/Models/Cancellation.php";
 include "../src/Models/Rating.php";

 //Middleware
 include "../src/middleware/auth.php";


 include "../src/Emeset/Container.php";
 include "../src/Emeset/Request.php";
 include "../src/Emeset/Response.php";
 include "../src/Container.php";

 $request = new \Emeset\Request();
 $response = new \Emeset\Response();
 $container = new Container($config);

 $r = $request->get("INPUT_REQUEST", "r") ?? '';
 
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

//elseif ($r == "reservation") $response = ctrlReservation($request, $response, $container);

elseif ($r == "reservation") {$response = auth($request, $response,$container,'ctrlReservation');}

elseif ($r == "saveReservation") $response = ctrlSaveReservation($request, $response, $container);

elseif($r == "logout") $response = ctrlLogout($request, $response, $container);

elseif ($r == "rentalHistory") {$response = auth($request, $response,$container,'ctrlRentalHistory');}

elseif($r == "profile") {$response = auth($request, $response, $container,'ctrlProfile');}

elseif($r == "cancellation") {$response = auth($request, $response, $container,'ctrlCancellation');}

elseif($r == "rating") {$response= auth($request, $response, $container, 'ctrlRating');}



else echo "No existeix la ruta";

 // Enviem la resposta al client
 $response->execute();

 