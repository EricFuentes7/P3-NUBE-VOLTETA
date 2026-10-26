<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El meu perfil - Volteta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/footer.css">
    <link rel="stylesheet" href="/public/css/signUp.css"> 
    <link rel="stylesheet" href="/public/css/profile.css"> 
</head>

<body>
    <?php include __DIR__ . '/components/header.php'; ?>

    <main class="signUp">
        <form action="/public/?r=profile" method="POST" enctype="multipart/form-data" class="signup-form">
            
            <h1 class="profile-title">El meu perfil</h1>
            <p class="textSignUpJoin profile-subtitle">Hola, <strong><?php echo $_SESSION['user_nom']; ?></strong>!</p>
            
            <div class="profile-photo-container">
                <img src="/public/Images/profiles/<?php echo !empty($_SESSION['user_avatar']) ? $_SESSION['user_avatar'] : 'default.png'; ?>" 
                     class="profile-photo" alt="Foto de perfil">
            </div>

            <div class="form-group">
                <label for="nova_foto">Selecciona una nova foto:</label>
                <input type="file" id="nova_foto" name="nova_foto" accept="image/*" required>
            </div>

            <button type="submit" class="btn-submit">Guardar imatge</button>
        </form>
    </main>

    <?php include __DIR__ . '/components/footer.php'; ?>
</body>

</html>