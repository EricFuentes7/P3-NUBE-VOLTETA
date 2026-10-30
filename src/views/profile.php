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

            <!-- Permetem seleccionar una imatge nova des del dispositiu -->
            <div class="form-group">
                <label for="nova_foto">Selecciona una nova foto:</label>
                <input type="file" id="nova_foto" name="nova_foto" accept="image/*" required>
            </div>

            <!-- Enviem el formulari per guardar la nova imatge -->
            <button type="submit" class="btn-submit">Guardar imatge</button>

        </form>

    </main>

    <!-- Incloem el footer que compartim amb la resta de pàgines -->
    <?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
