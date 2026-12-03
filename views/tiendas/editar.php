<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda($db);
$id = $_GET['id'] ?? '';
$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header("Location: index.php");
    exit;
}

$errores = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errores = $tiendaModel->validar($_POST, false);

    if (empty($errores)) {
        $tiendaModel->update($id, $_POST);
        header("Location: index.php?msg=editado");
        exit;
    }
    $tienda = array_merge($tienda, $_POST);
}

$ruta = '../../';
require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="mt-4">Editar tienda</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="../../index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
    <li class="breadcrumb-item active">Editar</li>
</ol>

<?php if (!empty($errores)) { ?>
    <div class="alert alert-danger">
        <?php foreach ($errores as $error) { ?>
            <div><?php echo $error; ?></div>
        <?php } ?>
    </div>
<?php } ?>

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-edit"></i> Editar tienda <?php echo $tienda['id_tienda']; ?></div>
    <div class="card-body">
        <form method="POST" action="editar.php?id=<?php echo urlencode($id); ?>">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">ID tienda</label>
                    <input type="text" class="form-control" value="<?php echo $tienda['id_tienda']; ?>" disabled>
                </div>
                <div class="col-md-9 mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre_tienda" class="form-control" maxlength="40" value="<?php echo htmlspecialchars($tienda['nombre_tienda']); ?>">
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Direccion</label>
                    <input type="text" name="direcc_tienda" class="form-control" maxlength="40" value="<?php echo htmlspecialchars($tienda['direcc_tienda']); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" class="form-control" maxlength="15" value="<?php echo htmlspecialchars($tienda['ciudad']); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado" class="form-control" maxlength="2" value="<?php echo htmlspecialchars($tienda['estado']); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Pais</label>
                    <input type="text" name="pais" class="form-control" maxlength="3" value="<?php echo htmlspecialchars($tienda['pais']); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Codigo postal</label>
                    <input type="text" name="cod_postal" class="form-control" maxlength="5" value="<?php echo htmlspecialchars($tienda['cod_postal']); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Terminos</label>
                    <select name="terminos" class="form-select">
                        <option value="Net 30" <?php if ($tienda['terminos'] == 'Net 30') echo 'selected'; ?>>Net 30</option>
                        <option value="Net 60" <?php if ($tienda['terminos'] == 'Net 60') echo 'selected'; ?>>Net 60</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Actualizar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
