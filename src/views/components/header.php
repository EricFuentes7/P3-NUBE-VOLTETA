<?php $isLogged = isset($_SESSION['user_id']); ?>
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
            <?php if ($isLogged): ?>
                <span><?php echo $_SESSION['user_nom']; ?></span>
            <?php else: ?>
            <a href="/public/?r=signIn" class="btnAuthMobile">Iniciar sessió</a>
            <a href="/public/?r=signUp" class="btnAuthMobile btnSignUpMobile">Registra't</a>
            <?php endif; ?>
        </div>

        <!-- Menu (with desktop auth buttons inside) -->
        <div class="optionsHeader" id="optionsHeader">
            <a href="/public/">Inici</a>
            <a href="/public/?r=bicycle">Bicicleta</a>
            <a href="/public/?r=rates">Tarifes</a>
            <a href="/public/?r=gallery">Galería</a>
            <a href="/public/?r=about">Sobre nosaltres</a>

            <!-- Auth buttons visible only on desktop -->
            <div class="authDesktop">
                <!-- si l'usuari a fet login-->
                <?php if ($isLogged): ?>
                <?php
                // en cas de que no hagi posat avatar, farem servir default.png
                $foto = !empty($_SESSION['user_avatar']) ?$_SESSION['user_avatar']:'default.png';
                ?>
                <img src="/public/Images/profiles/<?php echo $foto; ?>" alt="Profile" class="header-avatar">
                <!-- imprimim nom del usuari guardat en la sessió -->
                <span><?php echo $_SESSION['user_nom']; ?></span>
                <!-- posem un text pel fet de que l'usuari pugui sortir del seu compte -->
                <a href="/public/?r=logout" style="color:red; font-size:17px;">Sortir</a>
            <?php else: ?>
                <a href="/public/?r=signIn">Iniciar sessió</a>
                <a href="/public/?r=signUp" id="btnSignUp">Registra't</a>
            <?php endif; ?>
            </div>
        </div>

    </div>
</header>

<script src="/public/js/header.js"></script>
