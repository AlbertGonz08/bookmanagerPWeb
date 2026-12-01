<?php
require_once __DIR__ . '/../config/config.php';

// Cada vista define $paginaActiva para marcar el menú (inicio, tiendas, titulos)
$paginaActiva = $paginaActiva ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BookManager</title>
    <link href="<?= BASE_URL ?>assets/css/styles.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>
<body class="sb-nav-fixed">
    <!-- Barra superior -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="<?= BASE_URL ?>index.php">BookManager</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" type="button">
            <i class="fas fa-bars"></i>
        </button>
    </nav>

    <div id="layoutSidenav">
        <!-- Menú lateral -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Menú</div>
                        <a class="nav-link <?= $paginaActiva === 'inicio' ? 'active' : '' ?>" href="<?= BASE_URL ?>index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-home"></i></div>
                            Inicio
                        </a>
                        <a class="nav-link <?= $paginaActiva === 'tiendas' ? 'active' : '' ?>" href="<?= BASE_URL ?>views/tiendas/index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-store"></i></div>
                            Tiendas
                        </a>
                        <a class="nav-link <?= $paginaActiva === 'titulos' ? 'active' : '' ?>" href="<?= BASE_URL ?>views/titulos/index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-book"></i></div>
                            Títulos
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Proyecto final</div>
                    Programación Web
                </div>
            </nav>
        </div>

        <!-- Contenido de cada página -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">