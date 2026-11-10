<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El meu perfil - Volteta</title>

    <!-- Carreguem Bootstrap i els CSS que utilitzem al perfil -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/footer.css">
    <link rel="stylesheet" href="/css/signUp.css">
    <link rel="stylesheet" href="/css/profile.css">
</head>

<body>
    <!-- Incloem el header que fem servir a tota la web -->
    <?php include __DIR__ . '/components/header.php'; ?>

    <main class="signUp">

        <!-- Formulari per canviar la imatge de perfil de l'usuari -->
        <form action="/?r=profile" method="POST" enctype="multipart/form-data" class="signup-form">

            <h1 class="profile-title">El meu perfil</h1>

            <!-- Mostrem el nom de l'usuari que tenim guardat a la sessió -->
            <p class="textSignUpJoin profile-subtitle">
                Hola, <strong><?php echo $_SESSION['user_nom']; ?></strong>!
            </p>

            <!-- Mostrem la imatge de perfil actual o una per defecte si no en té -->
            <div class="profile-photo-container">
                <img src="/Images/profiles/<?php echo !empty($_SESSION['user_avatar']) ? $_SESSION['user_avatar'] : 'default.png'; ?>"
                     class="profile-photo" alt="Foto de perfil">
            </div>

            <!-- Opció per pujar una fotografia -->
            <div class="form-group">
                <label for="nova_foto">Selecciona una nova fotografia:</label>
                <input type="file" id="nova_foto" name="nova_foto"
                    accept="image/*" required>
            </div>

            <!-- Opció per fer una fotografia amb la càmera -->
            <div class="webcam-section">

                <p>O fes una fotografia amb la càmera:</p>
 
                <!-- Contenidor de la càmera -->
                <div class="camera-box">

                    <!-- Icona que es mostra quan la càmera està apagada -->
                    <div id="cameraPlaceholder" class="camera-placeholder">
                        <span>📷</span>
                        <p>Prem «Obrir càmera» per fer una fotografia</p>
                    </div>

                    <!-- Vídeo de la càmera -->
                    <video id="videoLocal" autoplay playsinline muted></video>

                </div>

                <div class="webcam-buttons">
                    <button type="button" id="iniciar">Obrir càmera</button>
                    <button type="button" id="aturar" disabled>Tancar càmera</button>
                    <button type="button" id="capturar" disabled>Fer fotografia</button>
                </div>

                <p id="missatgeCamera" aria-live="polite"></p>

            </div>

            <!-- Enviem el formulari per guardar la nova imatge -->
            <button type="submit" class="btn-submit">Guardar imatge</button>

        </form>

    </main>
    <!-- Carreguem el JavaScript de la webcam -->
    <script src="/js/webcam.js"></script>
    <!-- Incloem el footer que compartim amb la resta de pàgines -->
    <?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
