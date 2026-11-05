<?php $isLogged = isset($_SESSION['user_id']); ?>
<header>
    <div class="containerHeader">
        <button class="menu-toggle" id="menuToggle" aria-label="Open menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <a href="/">
            <img id="imgHeader" src="/Images/logo/Logotipo Volteta bicicleta ecológica.png">
        </a>
        
        <div class="authMobile">
            <?php if ($isLogged): ?>
                <div class="user-menu">
                    <div class="user-summary" id="userMenuBtnMobile">
                        <img src="/Images/profiles/<?php echo !empty($_SESSION['user_avatar']) ? $_SESSION['user_avatar'] : 'default.png'; ?>" class="header-avatar">
                    </div>
                    <div class="dropdown-content" id="myDropdownMobile">
                        <p><strong><?php echo $_SESSION['user_nom']; ?></strong></p>
                        <p style="font-size:13px; color:#666;"><?php echo $_SESSION['user_email'] ?? 'correu@exemple.com'; ?></p>
                        <hr>
                        <a href="/?r=profile">Canviar imatge</a>
                        <a href="/?r=history">Historial</a>
                        <?php if (($_SESSION['user_rol'] ?? '') === 'admin'): ?>
                            <a href="/?r=adminBicycles">Panell admin</a>
                        <?php endif; ?>
                        <a href="/?r=logout" class="text-danger">Tancar sessió</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="/?r=signIn" class="btnAuthMobile">Iniciar sessió</a>
                <a href="/?r=signUp" class="btnAuthMobile btnSignUpMobile">Registra't</a>
            <?php endif; ?>
        </div>

        <div class="optionsHeader" id="optionsHeader">
            <a href="/">Inici</a>
            <a href="/?r=bicycle">Bicicleta</a>
            <a href="/?r=rates">Tarifes</a>
            <a href="/?r=gallery">Galería</a>
            <a href="/?r=about">Sobre nosaltres</a>

            <div class="authDesktop">
                <?php if ($isLogged): ?>
                    <div class="user-menu">
                        <div class="user-summary" id="userMenuBtn">
                            <img src="/Images/profiles/<?php echo !empty($_SESSION['user_avatar']) ? $_SESSION['user_avatar'] : 'default.png'; ?>" class="header-avatar">
                            <span><?php echo $_SESSION['user_nom']; ?></span>
                            <span style="font-size:10px;">▼</span>
                        </div>
                        <div class="dropdown-content" id="myDropdown">
                            <p><strong><?php echo $_SESSION['user_nom']; ?></strong></p>
                            <p style="font-size:13px; color:#666;"><?php echo $_SESSION['user_email'] ?? 'correu@exemple.com'; ?></p>
                            <hr>
                            <a href="/?r=profile">Canviar imatge</a>
                            <a href="/?r=rentalHistory">Historial</a>
                            <?php if (($_SESSION['user_rol'] ?? '') === 'admin'): ?>
                                <a href="/?r=adminBicycles">Panell admin</a>
                            <?php endif; ?>
                            <a href="/?r=logout" class="text-danger">Tancar sessió</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/?r=signIn">Iniciar sessió</a>
                    <a href="/?r=signUp" id="btnSignUp">Registra't</a>
                <?php endif; ?>
            </div>
        </div> 
    </div> 
</header>

<script src="/js/header.js"></script>