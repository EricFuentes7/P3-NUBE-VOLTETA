<!doctype html>
<html lang="ca">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sobre Volteta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/public/css/header.css">
  <link rel="stylesheet" href="/public/css/footer.css">
  <link rel="stylesheet" href="/public/css/signUp.css">
</head>

<body>
  <?php include __DIR__ . '/components/header.php'; ?>

    <main class="signUp">
        
        <form action="/public/?r=signUp" method="POST" class="signup-form" enctype="multipart/form-data">
            <div class="title">
                <h1>Crea el teu compte</h1>
                <p class="textSignUpJoin">Uneix-te a la comunitat Volteta</p>
            </div>
            <div class="form-group">
                <label for="nom">Nom:</label>
                <input type="text" id="nom" name="nom" required placeholder="El teu nom">
            </div>

            <div class="form-group">
                <label for="cognoms">Cognoms:</label>
                <input type="text" id="cognoms" name="cognoms" required placeholder="Els teus cognoms">
            </div>

            <div class="form-group">
                <label for="username">Nom d'usuari:</label>
                <input type="text" id="username" name="username" required placeholder="Posa el teu nom d'usuari">
            </div>

            <div class="form-group">
                <label for="email">Correu electrònic:</label>
                <input type="email" id="email" name="email" required placeholder="Posa el teu correu">
            </div>

            <div class="form-group">
                <label for="password_signUp">Contrasenya:</label>
                <input type="password" id="password_signUp" name="password_signUp" required placeholder="Posa la teva contrasenya">
            </div>

            <div class="form-group">
                <label for="password_signUp_confirm">Repeteix la contrasenya:</label>
               
                <input type="password" id="password_signUp_confirm" name="password_signUp_confirm" required placeholder="Repeteix la contrasenya">
            </div>

            <div class="form-group">
                <label for="img_profile_signUp">Imatge de perfil:</label>
                <input type="file" id="img_profile_signUp" name="img_profile_signUp" accept="image/*">
            </div>

            
            <button type="submit" class="btn-submit">Registrar-se</button>
        </form>

        <p>Ja tens compte? <a href="/public/?r=signIn">Inicia sessió aquí</a></p>
    </main>

    <?php include __DIR__ . '/components/footer.php'; ?>
</body>

</html>