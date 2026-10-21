
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeria</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/gallery.css">
    <link rel="stylesheet" href="/public/css/footer.css">
    <script src="/public/js/gallery.js"></script>
</head>
<body>

    <?php include __DIR__ . '/components/header.php'; ?>

    <main class="galeria">
        <h1>Galeria</h1>
        <p>Descobreix les nostres bicicletes i el nostre entorn</p>

        <section class="photos">
            <?php foreach ($images as $image) { ?>
                <div class="photo">
                    <img
                        src="/public/Images/ambient/<?php echo htmlspecialchars($image['ambient']); ?>"
                        alt="<?php echo htmlspecialchars($image['alt']); ?>"
                    >
                </div>
            <?php } ?>
        </section>
    </main>

    <?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
