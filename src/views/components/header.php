    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../public/css/header.css">
    
</head>
<body>
    <header>
        <div class="containerHeader">

            <!-- Hamburger button -->
            <button class="menu-toggle" id="menuToggle" aria-label="Open menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- Logo -->
            <img id="imgHeader" src="../../../public/Images/logo/Logotipo Volteta bicicleta ecológica.png">

            <!-- Auth buttons visible only on mobile -->
            <div class="authMobile">
                <a href="login.php" class="btnAuthMobile">Iniciar sessió</a>
                <a href="signUp.php" class="btnAuthMobile btnSignUpMobile">Registra't</a>
            </div>

            <!-- Menu (with desktop auth buttons inside) -->
            <div class="optionsHeader" id="optionsHeader">
                <a href="../index.php">Inici</a>
                <a href="bycicles.php">Bicicleta</a>
                <a href="rates.php">Tarifes</a>
                <a href="imageGallery.php">Galería</a>
                <a href="aboutUs.php">Sobre nosaltres</a>

                <!-- Auth buttons visible only on desktop -->
                <div class="authDesktop">
                    <a href="login.php">Iniciar sessió</a>
                    <a href="signUp.php" id="btnSignUp">Registra't</a>
                </div>
            </div>

        </div>
    </header>

    <script src="/public/js/header.js"></script>
</body>
</html>
    
