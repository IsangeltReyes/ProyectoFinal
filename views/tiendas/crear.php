<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda($db);
$errores = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errores = $tiendaModel->validar($_POST);

    if (empty($errores)) {
        $tiendaModel->create($_POST);
        header("Location: index.php?msg=creado");
        exit;
    }
}

$ruta = '../../';
require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="mt-4">Nueva tienda</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="../../index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
    <li class="breadcrumb-item active">Crear</li>
</ol>

<?php if (!empty($errores)) { ?>
    <div class="alert alert-danger">
        <?php foreach ($errores as $error) { ?>
            <div><?php echo $error; ?></div>
        <?php } ?>
    </div>
<?php } ?>

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-plus"></i> Datos de la tienda</div>
    <div class="card-body">
        <form method="POST" action="crear.php">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">ID tienda</label>
                    <input type="text" name="id_tienda" class="form-control" maxlength="4" value="<?php echo $_POST['id_tienda'] ?? ''; ?>">
                </div>
                <div class="col-md-9 mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre_tienda" class="form-control" maxlength="40" value="<?php echo htmlspecialchars($_POST['nombre_tienda'] ?? ''); ?>">
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label">Direccion</label>
                    <input type="text" name="direcc_tienda" class="form-control" maxlength="40" value="<?php echo htmlspecialchars($_POST['direcc_tienda'] ?? ''); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" class="form-control" maxlength="15" value="<?php echo htmlspecialchars($_POST['ciudad'] ?? ''); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado" class="form-control" maxlength="2" value="<?php echo htmlspecialchars($_POST['estado'] ?? ''); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Pais</label>
                    <input type="text" name="pais" class="form-control" maxlength="3" value="<?php echo htmlspecialchars($_POST['pais'] ?? ''); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Codigo postal</label>
                    <input type="text" name="cod_postal" class="form-control" maxlength="5" value="<?php echo htmlspecialchars($_POST['cod_postal'] ?? ''); ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Terminos</label>
                    <select name="terminos" class="form-select">
                        <option value="Net 30">Net 30</option>
                        <option value="Net 60">Net 60</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
