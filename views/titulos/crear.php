<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errores = $tituloModel->validar($_POST);

    if (empty($errores)) {
        $tituloModel->create($_POST);
        header("Location: index.php?msg=creado");
        exit;
    }
}

$ruta = '../../';
require_once __DIR__ . '/../../includes/header.php';
?>

<h1 class="mt-4">Nuevo titulo</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="../../index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Titulos</a></li>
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
    <div class="card-header"><i class="fas fa-plus"></i> Datos del libro</div>
    <div class="card-body">
        <form method="POST" action="crear.php">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">ID titulo</label>
                    <input type="text" name="id_titulo" class="form-control" maxlength="6" value="<?php echo htmlspecialchars($_POST['id_titulo'] ?? ''); ?>">
                </div>
                <div class="col-md-9 mb-3">
                    <label class="form-label">Titulo</label>
                    <input type="text" name="titulo" class="form-control" maxlength="60" value="<?php echo htmlspecialchars($_POST['titulo'] ?? ''); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Editorial</label>
                    <select name="id_pub" class="form-select">
                        <option value="">-- Seleccione una editorial --</option>
                        <?php foreach ($publicadores as $pub) { ?>
                            <option value="<?php echo $pub['id_pub']; ?>" <?php if (($_POST['id_pub'] ?? '') == $pub['id_pub']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($pub['nombre_pub']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo</label>
                    <select name="tipo" class="form-select">
                        <option value="">-- Seleccione --</option>
                        <option value="business" <?php if (($_POST['tipo'] ?? '') == 'business') echo 'selected'; ?>>business</option>
                        <option value="mod_cook" <?php if (($_POST['tipo'] ?? '') == 'mod_cook') echo 'selected'; ?>>mod_cook</option>
                        <option value="popular_comp" <?php if (($_POST['tipo'] ?? '') == 'popular_comp') echo 'selected'; ?>>popular_comp</option>
                        <option value="psychology" <?php if (($_POST['tipo'] ?? '') == 'psychology') echo 'selected'; ?>>psychology</option>
                        <option value="trad_cook" <?php if (($_POST['tipo'] ?? '') == 'trad_cook') echo 'selected'; ?>>trad_cook</option>
                        <option value="UNDECIDED" <?php if (($_POST['tipo'] ?? '') == 'UNDECIDED') echo 'selected'; ?>>UNDECIDED</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" step="0.01" name="precio" class="form-control" value="<?php echo htmlspecialchars($_POST['precio'] ?? ''); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Avance</label>
                    <input type="number" step="0.01" name="avance" class="form-control" value="<?php echo htmlspecialchars($_POST['avance'] ?? ''); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Total de ventas</label>
                    <input type="number" name="total_ventas" class="form-control" value="<?php echo htmlspecialchars($_POST['total_ventas'] ?? ''); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de publicacion</label>
                    <input type="date" name="fecha_pub" class="form-control" value="<?php echo htmlspecialchars($_POST['fecha_pub'] ?? ''); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Contrato</label>
                    <select name="contrato" class="form-select">
                        <option value="1">Si</option>
                        <option value="0" <?php if (($_POST['contrato'] ?? '1') == '0') echo 'selected'; ?>>No</option>
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" class="form-control" rows="3" maxlength="255"><?php echo htmlspecialchars($_POST['notas'] ?? ''); ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
