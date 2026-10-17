<!doctype html>
<html lang="ca">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sobre Volteta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
  <link rel="stylesheet" href="/public/css/header.css">
  <link rel="stylesheet" href="/public/css/footer.css">
  <link rel="stylesheet" href="/public/css/about.css">
</head>

<body>
  <?php include __DIR__ . '/components/header.php'; ?>

  <main class="about">

    <section class="about-hero" aria-labelledby="about-title">
      <div class="about-text">
        <h1 id="about-title">Sobre Volteta</h1>
        <p class="about-lead">Volteta neix amb una idea simple: moure's per la ciutat ha de ser fàcil, econòmic i bo per al planeta.</p>
        <p>Som una plataforma de lloguer de bicicletes pensada per fer la ciutat més sostenible, saludable i accessible per a tothom. Oferim bicicletes de qualitat, un procés de reserva senzill i un servei proper.</p>
      </div>

      <img src="/public/Images/about/about-bike.jpg" alt="Ciclista pedalant per un camí enmig d'un bosc">
    </section>

    <section class="about-values" aria-label="Els nostres valors">
      <?php foreach ($values as $value) { ?>
        <article class="about-value">
          <img src="/public/Images/icon/<?php echo htmlspecialchars($value['icon']); ?>"
               alt="<?php echo htmlspecialchars($value['alt']); ?>">
          <h2><?php echo htmlspecialchars($value['title']); ?></h2>
          <p><?php echo htmlspecialchars($value['text']); ?></p>
        </article>
      <?php } ?>
    </section>
  </main>

  <?php include __DIR__ . '/components/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
</body>
</html>