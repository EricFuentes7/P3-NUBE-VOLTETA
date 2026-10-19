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
<<<<<<< HEAD
            <a href="/public/?r=bycicles">Bicicleta</a>
            <a href="/public/?r=rates">Tarifes</a>
            <a href="/public/?r=imageGallery">Galería</a>
=======
            <a href="bycicles.php">Bicicleta</a>
            <a href="rates.php">Tarifes</a>
            <a href="/public/?r=gallery">Galería</a>
>>>>>>> bb2087ea018099f1b5ddf3bde8b246471d6ba3b2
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
