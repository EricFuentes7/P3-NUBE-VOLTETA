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
            <a href="/public/">Inici</a>
            <a href="/public/?r=bycicles">Bicicleta</a>
            <a href="/public/?r=rates">Tarifes</a>
<<<<<<< HEAD
            <a href="/public/?r=imageGallery">Galería</a>
            <a href="bycicles.php">Bicicleta</a>
            <a href="rates.php">Tarifes</a>
=======
>>>>>>> 15e51006def70ade97a5a5aa5938f35b08e4d687
            <a href="/public/?r=gallery">Galería</a>
            <a href="/public/?r=about">Sobre nosaltres</a>

            <!-- Auth buttons visible only on desktop -->
            <div class="authDesktop">
                <a href="/public/?r=login">Iniciar sessió</a>
                <a href="/public/?r=signUp" id="btnSignUp">Registra't</a>
            </div>
        </div>

    </div>
</header>

<script src="/public/js/header.js"></script>
