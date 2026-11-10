<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Incidències - Volteta</title>
    <!-- Bootstrap: estils base de la web (botons, menus, etc.) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables CSS: estils per al buscador i la paginació de la taula -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <link rel="stylesheet" href="/css/header.css">
    <link rel="stylesheet" href="/css/admin.css">
    <link rel="stylesheet" href="/css/adminIncidences.css">
    <link rel="stylesheet" href="/css/footer.css">
</head>

<body>

<?php include __DIR__ . '/components/header.php'; ?>

<main class="admin-main">
    
    <h1>Gestió d'Incidències</h1>
    <p>Gestiona les bicicletes avariades reportades pels usuaris.</p>

    <?php $pagina = 'incidencies'; include __DIR__ . '/components/adminNav.php'; ?>

    <section class="admin-card">
        <div class="admin-taula-wrap">
            <table id="taulaIncidencies">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Bicicleta</th>
                        <th>Usuari</th>
                        <th>Descripció</th>
                        <th>Data</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($incidencies as $inc): ?>
                        <tr>
                            <td><?= $inc['id'] ?></td>
                            <td><?= htmlspecialchars($inc['nom_bici']) ?> (ID: <?= $inc['id_bici'] ?>)</td>
                            <td><?= htmlspecialchars($inc['nom_usuari']) ?></td>
                            <td><?= htmlspecialchars($inc['descripcio']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($inc['data_creacio'])) ?></td>
                            <td>
                                <form action="?r=api-repair" method="POST" onsubmit="return confirm('Segur que vols reparar aquesta bicicleta?');">
                                    <input type="hidden" name="id" value="<?= $inc['id_bici'] ?>">
                                    <button type="submit" class="btn-reparar">Reparar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<?php include __DIR__ . '/components/footer.php'; ?>

<!-- Llibreries jQuery i DataTables -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="/js/adminIncidences.js"></script>

</body>
</html>