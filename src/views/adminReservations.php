<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin - Reserves - Volteta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/public/css/header.css">
    <link rel="stylesheet" href="/public/css/admin.css">
    <link rel="stylesheet" href="/public/css/footer.css">
</head>

<body>

<?php include __DIR__ . '/components/header.php'; ?>

<main class="admin-main">

    <h1>Gestió de reserves</h1>
    <p>Consulta i filtra les reserves, i envia les cancel·lacions.</p>

    <?php $pagina = 'reservations'; include __DIR__ . '/components/adminNav.php'; ?>

    <?php if (!empty($missatge)) { ?>
        <p class="admin-missatge"><?= htmlspecialchars($missatge) ?></p>
    <?php } ?>

    <?php
        // Text que s'ensenya per a cada estat de la base de dades
        $etiquetes = [
            'confirmada'         => 'Confirmada',
            'pendent_cancelacio' => 'Cancel·lació pendent',
            'cancelada'          => 'Cancel·lada',
        ];
    ?>

    <!-- FILTRES -->
    <form method="GET" action="/public/" class="admin-filtres">
        <input type="hidden" name="r" value="adminReservations">

        <select name="estat">
            <option value="">Tots els estats</option>
            <?php foreach ($etiquetes as $valor => $text) { ?>
                <option value="<?= $valor ?>" <?= $estat == $valor ? 'selected' : '' ?>><?= $text ?></option>
            <?php } ?>
        </select>

        <input type="text" name="cerca" placeholder="Cerca per usuari" value="<?= htmlspecialchars($cerca) ?>">

        <button type="submit" class="admin-btn">Filtrar</button>
        <a href="/public/?r=adminReservations" class="admin-btn admin-btn-gris">Netejar</a>
    </form>

    <!-- TAULA DE RESERVES -->
    <section class="admin-card">
        <div class="admin-taula-wrap">
            <table class="admin-taula">

                <thead>
                    <tr>
                        <th>Usuari</th>
                        <th>Bicicleta</th>
                        <th>Inici</th>
                        <th>Final</th>
                        <th>Preu</th>
                        <th>Estat</th>
                        <th>Accions</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (empty($reserves)) { ?>
                    <tr><td colspan="7" class="admin-buit">No hi ha reserves amb aquest filtre.</td></tr>
                <?php } ?>

                <?php foreach ($reserves as $r) { ?>
                    <tr>
                        <td><?= htmlspecialchars($r['usuari_nom']) ?> <small>(<?= htmlspecialchars($r['nomUsuari']) ?>)</small></td>
                        <td><?= htmlspecialchars($r['bici_nom']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($r['data_inici'])) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($r['data_final'])) ?></td>
                        <td><?= number_format($r['preu_total'], 2, ',', '.') ?> €</td>

                        <td>
                            <span class="admin-badge estat-<?= htmlspecialchars($r['estat']) ?>">
                                <?= htmlspecialchars($etiquetes[$r['estat']] ?? $r['estat']) ?>
                            </span>
                        </td>

                        <td class="admin-accions">
                            <?php if ($r['estat'] == 'pendent_cancelacio') { ?>

                                <form method="POST" action="/public/?r=adminReservationsAction">
                                    <input type="hidden" name="accio" value="acceptar">
                                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                    <button type="submit" class="admin-btn admin-btn-petit">Acceptar</button>
                                </form>

                                <form method="POST" action="/public/?r=adminReservationsAction">
                                    <input type="hidden" name="accio" value="rebutjar">
                                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                    <button type="submit" class="admin-btn admin-btn-petit admin-btn-vermell">Rebutjar</button>
                                </form>

                            <?php } else { ?>
                                -
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>
        </div>
    </section>

</main>

<?php include __DIR__ . '/components/footer.php'; ?>

</body>
</html>
