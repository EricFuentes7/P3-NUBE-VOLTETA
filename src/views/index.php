<!doctype html>
<html lang="ca">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Volteta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
  <link rel="stylesheet" href="/public/css/header.css">
  <link rel="stylesheet" href="/public/css/index.css">
  <link rel="stylesheet" href="/public/css/footer.css">
</head>

<body>
  <?php include __DIR__ . '/components/header.php'; ?>
  <main>
    <section class="portada">
        <div id="sliderVolteta"
            class="carousel slide carousel-fade"
            data-bs-ride="carousel"
            data-bs-interval="4000"
            data-bs-pause="false">

            <div class="carousel-inner">
                <?php foreach ($slider as $index => $slide) { ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <img
                            src="/public/Images/<?= htmlspecialchars($slide['imatge']) ?>"
                            alt="<?= htmlspecialchars($slide['alt']) ?>"
                        >
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <section class="caracteristiques">
      <?php foreach ($images as $image) { ?>
        <div class="caracteristica">
          <img src="/public/Images/icon/<?php echo ($image['icon']); ?>"
               alt="<?php echo ($image['alt']); ?>">
          <p><?php echo ($image['text']); ?></p>
        </div>
      <?php } ?>
    </section>
  </main>

  <?php include __DIR__ . '/components/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>