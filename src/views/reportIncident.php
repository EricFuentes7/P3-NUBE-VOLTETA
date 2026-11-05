<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reportar incidència - Volteta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/saveReservation.css"> 
    <link rel="stylesheet" href="/css/reportIncidence.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

<?php include __DIR__ . '/components/header.php'; ?>

<main class="done-main">

    <section class="done-card">

        <h1>Reportar una averia</h1>
        <p>Informa'ns sobre qualsevol problema amb la bicicleta perquè puguem solucionar-ho com més aviat millor.</p>

        <!-- Mostrem el nom de la bicicleta que ens ha passat el controlador -->
        <?php if(isset($bicycleName)): ?>
            <div class="alert alert-light border bicycle-alert">
                <strong>Bicicleta afectada:</strong> <?= htmlspecialchars($bicycleName) ?>
            </div>
        <?php endif; ?>

        <!-- Missatge d'error -->
        <?php if (isset($error)): ?>
            <div class="alert alert-danger error-alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="?r=reportIncidence" method="POST">
            
            <!-- Input ocult amb l'ID de la bici -->
            <input type="hidden" name="id_bici" value="<?= $_GET['id_bici'] ?? '' ?>">

            <div class="mb-3">
                <label for="tipus" class="form-label">Tipus de problema</label>
                <select name="tipus" id="tipus" class="form-select" required>
                    <option value="" disabled selected>Selecciona una opció...</option>
                    <option value="Frens">Problemes amb els frens</option>
                    <option value="Rodes">Rodes punxades o desgastades</option>
                    <option value="Cadena">Cadena trencada o solta</option>
                    <option value="Canvis">Problemes amb els canvis de marxa</option>
                    <option value="Altres">Altres (especificar a baix)</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="descripcio" class="form-label">Descripció detallada</label>
                <textarea 
                    name="descripcio" 
                    id="descripcio" 
                    class="form-control" 
                    rows="4" 
                    placeholder="Explica'ns què ha passat..."
                    required></textarea>
            </div>

            <button type="submit" class="done-btn done-btn-submit">
                Enviar incidència
            </button>

        </form>

        <a href="/?r=rentalHistory" class="done-link link-back">
            Tornar al meu historial
        </a>

    </section>

</main>

<?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>