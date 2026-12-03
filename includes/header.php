<?php
// $ruta se define en cada pagina para que funcionen los enlaces y los estilos
if (!isset($ruta)) {
    $ruta = '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BookManager</title>
    <link href="<?php echo $ruta; ?>assets/css/sb-admin.css" rel="stylesheet">
    <link href="<?php echo $ruta; ?>assets/vendor/fontawesome/css/all.min.css" rel="stylesheet">
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="<?php echo $ruta; ?>index.php"><i class="fas fa-book-open"></i> BookManager</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle"><i class="fas fa-bars"></i></button>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Menu</div>
                        <a class="nav-link" href="<?php echo $ruta; ?>index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Inicio
                        </a>
                        <a class="nav-link" href="<?php echo $ruta; ?>views/tiendas/index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-store"></i></div>
                            Tiendas
                        </a>
                        <a class="nav-link" href="<?php echo $ruta; ?>views/titulos/index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-book"></i></div>
                            Titulos
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Proyecto final</div>
                    Programacion III
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
