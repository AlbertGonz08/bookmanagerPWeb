<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$errores = [];
// Valores del formulario (vacíos al inicio)
$datos = [
    'id_tienda' => '', 'nombre_tienda' => '', 'direcc_tienda' => '', 'ciudad' => '',
    'estado' => '', 'pais' => '', 'cod_postal' => '', 'terminos' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Quita espacios al inicio y al final de cada campo
    foreach ($datos as $campo => $vacio) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }

    $errores = $tiendaModel->validar($datos);

    // El ID no puede estar repetido
    if (empty($errores) && $tiendaModel->existe($datos['id_tienda'])) {
        $errores[] = 'Ya existe una tienda con ese ID.';
    }

    if (empty($errores)) {
        $tiendaModel->create($datos);
        header('Location: index.php');
        exit;
    }
}
?>
<?php
$paginaActiva = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>
    <h1 class="mt-4 mb-3">Nueva tienda</h1>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errores as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" class="row g-3">
        <div class="col-md-3">
            <label class="form-label">ID (máx. 4)</label>
            <input type="text" name="id_tienda" class="form-control" maxlength="4" value="<?= htmlspecialchars($datos['id_tienda']) ?>">
        </div>
        <div class="col-md-9">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre_tienda" class="form-control" maxlength="40" value="<?= htmlspecialchars($datos['nombre_tienda']) ?>">
        </div>
        <div class="col-md-12">
            <label class="form-label">Dirección</label>
            <input type="text" name="direcc_tienda" class="form-control" maxlength="40" value="<?= htmlspecialchars($datos['direcc_tienda']) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Ciudad</label>
            <input type="text" name="ciudad" class="form-control" maxlength="15" value="<?= htmlspecialchars($datos['ciudad']) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Estado (2)</label>
            <input type="text" name="estado" class="form-control" maxlength="2" value="<?= htmlspecialchars($datos['estado']) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">País (3)</label>
            <input type="text" name="pais" class="form-control" maxlength="3" value="<?= htmlspecialchars($datos['pais']) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">C. Postal</label>
            <input type="text" name="cod_postal" class="form-control" maxlength="5" value="<?= htmlspecialchars($datos['cod_postal']) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Términos</label>
            <input type="text" name="terminos" class="form-control" maxlength="6" value="<?= htmlspecialchars($datos['terminos']) ?>">
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>