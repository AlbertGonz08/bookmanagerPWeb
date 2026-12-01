<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();
?>
<?php
$paginaActiva = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <h1>Tiendas</h1>
        <a href="crear.php" class="btn btn-primary">Nueva tienda</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Dirección</th>
                <th>Ciudad</th>
                <th>Estado</th>
                <th>País</th>
                <th>C. Postal</th>
                <th>Términos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tiendas as $t): ?>
                <tr>
                    <!-- htmlspecialchars evita que se ejecute HTML o JS malicioso -->
                    <td><?= htmlspecialchars($t['id_tienda']) ?></td>
                    <td><?= htmlspecialchars($t['nombre_tienda']) ?></td>
                    <td><?= htmlspecialchars($t['direcc_tienda']) ?></td>
                    <td><?= htmlspecialchars($t['ciudad']) ?></td>
                    <td><?= htmlspecialchars($t['estado']) ?></td>
                    <td><?= htmlspecialchars($t['pais']) ?></td>
                    <td><?= htmlspecialchars($t['cod_postal']) ?></td>
                    <td><?= htmlspecialchars($t['terminos']) ?></td>
                    <td>
                        <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-warning">Editar</a>
                        <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-danger">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>