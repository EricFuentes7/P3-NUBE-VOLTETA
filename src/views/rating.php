<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valora el servei - Volteta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/footer.css">
    <link rel="stylesheet" href="/public/css/rating.css">
</head>
<body>
    <?php include __DIR__ . '/components/header.php'; ?>

    <main class="rating-main">
        <div class="rating-card">
            <h1>Valora el servei</h1>
            <p class="subtitle">La teva opinió ens ajuda a millorar</p>

            <form action="/public/?r=rating&id=<?php echo $reserva_id; ?>" method="POST" class="rating-form">
                
                <div class="stars-container">
                    <span class="star" data-value="1">★</span>
                    <span class="star" data-value="2">★</span>
                    <span class="star" data-value="3">★</span>
                    <span class="star" data-value="4">★</span>
                    <span class="star" data-value="5">★</span>
                </div>
                
                <p class="rating-value">5/5</p>

                <input type="hidden" name="puntuacio" id="puntuacio" value="4">

                <div class="form-group">
                    <label for="comentari"><strong>Comentari (opcional)</strong></label>
                    <textarea id="comentari" name="comentari" rows="3" placeholder="Explica la teva experiència..."></textarea>
                </div>

                <button type="submit" class="btn-enviar">Enviar valoració</button>
            </form>
        </div>
    </main>

    <?php include __DIR__ . '/components/footer.php'; ?>

    <!-- Enllaç al fitxer JS -->
    <script src="/public/js/rating.js"></script>
</body>
</html>