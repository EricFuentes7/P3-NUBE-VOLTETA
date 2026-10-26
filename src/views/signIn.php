<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sessió - Volteta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/signIn.css">
    <link rel="stylesheet" href="/public/css/footer.css">
</head>

<body>
    <?php include __DIR__ . '/components/header.php'; ?>

    <main class="login-main">

        <section class="login-container">

            <div class="login-card">

                <h1>Iniciar sessió</h1>
                <p class="login-subtitle">Accedeix al teu compte</p>

                <form action="/public/?r=signIn" method="POST">
                <!-- Mostrar error si n'hi ha -->
                 <?php if(isset($error)):?>
                    <div style="color:red;margin-bottom:15px;text-align:center;">
                        <?php echo $error; ?>
                    </div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="usuari">
                            Nom usuari o correu
                        </label>
                        <input
                            type="text"
                            id="usuari"
                            name="usuari"
                            value="<?= htmlspecialchars($_COOKIE['recordar_usuari'] ?? '') ?>" 
                            autocomplete="username"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="contrasenya">
                            Contrasenya
                        </label>

                        <input
                            type="password"
                            id="contrasenya"
                            name="contrasenya"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <div class="remember-me">
                        <input
                            type="checkbox"
                            id="recordar"
                            name="recordar"
                            value="1"
                            <?= isset($_COOKIE['recordar_usuari']) ? 'checked' : '' ?>
                        >

                        <label for="recordar">Recorda'm</label>
                    </div>

                    <button type="submit" class="login-btn">
                        Iniciar sessió
                    </button>

                </form>

            </div>

            <p class="register-text">
                No tens compte?
                <a href="/public/?r=signUp">Registra't</a>
            </p>

        </section>

    </main>

    <?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
