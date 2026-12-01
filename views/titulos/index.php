<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();
?>
<?php
$paginaActiva = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <h1>Títulos</h1>
        <a href="crear.php" class="btn btn-primary">Nuevo título</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Tipo</th>
                <th>Editorial</th>
                <th>Precio</th>
                <th>Ventas</th>
                <th>Publicación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($titulos as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['id_titulo']) ?></td>
                    <td><?= htmlspecialchars($t['titulo']) ?></td>
                    <td><?= htmlspecialchars($t['tipo']) ?></td>
                    <td><?= htmlspecialchars($t['nombre_pub'] ?? '') ?></td>
                    <td><?= htmlspecialchars($t['precio'] ?? '') ?></td>
                    <td><?= htmlspecialchars($t['total_ventas'] ?? '') ?></td>
                    <td><?= htmlspecialchars(substr($t['fecha_pub'], 0, 10)) ?></td>
                    <td>
                        <a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-warning">Editar</a>
                        <a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-danger">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>