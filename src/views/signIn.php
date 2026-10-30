<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sessió - Volteta</title>

    <!-- Carreguem Bootstrap i els CSS que utilitzem a la pàgina -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/signIn.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

    <!-- Incloem el header que compartim amb la resta de pàgines -->
    <?php include __DIR__ . '/components/header.php'; ?>

    <main class="login-main">

        <section class="login-container">

            <div class="login-card">

                <h1>Iniciar sessió</h1>
                <p class="login-subtitle">Accedeix al teu compte</p>

                <!-- Enviem les dades del formulari amb POST per comprovar l'inici de sessió -->
                <form action="/?r=signIn" method="POST">

                    <!-- Si hi ha algun error, el mostrem a l'usuari -->
                    <?php if(isset($error)):?>
                        <div style="color:red;margin-bottom:15px;text-align:center;">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">

                        <label for="usuari">
                            Nom usuari o correu
                        </label>

                        <!-- Si l'usuari ha marcat Recorda'm, recuperem el nom guardat a la cookie -->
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

                        <!-- Camp de contrasenya que oculta els caràcters mentre escrivim -->
                        <input
                            type="password"
                            id="contrasenya"
                            name="contrasenya"
                            autocomplete="current-password"
                            required
                        >

                    </div>

                    <!-- Opció per recordar el nom d'usuari al navegador -->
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

                    <!-- Enviem el formulari per intentar iniciar sessió -->
                    <button type="submit" class="login-btn">
                        Iniciar sessió
                    </button>

                </form>

            </div>

            <!-- Si encara no té compte, enviem l'usuari a la pàgina de registre -->
            <p class="register-text">
                No tens compte?
                <a href="/?r=signUp">Registra't</a>
            </p>

        </section>

    </main>

    <!-- Incloem el footer que utilitzem a tota la web -->
    <?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
