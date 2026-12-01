<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

// El id llega por la URL (editar.php?id=9999)
$id = $_GET['id'] ?? '';
$tienda = $tiendaModel->getById($id);

// Si no existe la tienda, volvemos al listado
if (!$tienda) {
    header('Location: index.php');
    exit;
}

$errores = [];
// Al inicio, el formulario se precarga con los datos de la base de datos
$datos = $tienda;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $campos = ['nombre_tienda', 'direcc_tienda', 'ciudad', 'estado', 'pais', 'cod_postal', 'terminos'];
    foreach ($campos as $campo) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }
    // El id no se edita, siempre es el de la URL
    $datos['id_tienda'] = $id;

    $errores = $tiendaModel->validar($datos);

    if (empty($errores)) {
        $tiendaModel->update($id, $datos);
        header('Location: index.php');
        exit;
    }
}
?>
<?php
$paginaActiva = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>
    <h1 class="mt-4 mb-3">Editar tienda</h1>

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
            <label class="form-label">ID</label>
            <!-- El ID es la clave primaria: se muestra pero no se puede cambiar -->
            <input type="text" class="form-control" value="<?= htmlspecialchars($datos['id_tienda']) ?>" readonly>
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
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>