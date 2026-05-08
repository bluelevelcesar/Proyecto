<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Clientes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
<div class="app-container">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo-area">
            <h2>Panel Admin</h2>
            <span>Control Panel</span>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">MAIN</div>
            <div class="nav-item active" data-page="dashboard">
                <i class="fas fa-tachometer-alt"></i>
                <span>Actividad</span>
            </div>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">CONFIGURATION</div>
            <div class="nav-item" data-page="config">
                <i class="fas fa-cog"></i><span>System Config</span>
            </div>
            
          <!-- ADMINISTRAR CLIENTES -->
<a href="admin_cliente.php" class="nav-item">
    <i class="fas fa-users"></i>
    <span>Administrar Clientes</span>
</a>
<a href="estadisticas.php" class="nav-item">
    <i class="fas fa-chart-bar"></i>
    <span>Estadisticas</span>
</a>
<div class="nav-item" data-page="services">
    <i class="fas fa-server"></i><span>Services</span>
</div>

<div class="nav-item" data-page="statistics">
    <i class="fas fa-chart-bar"></i><span>Statistics</span>
</div>

<!-- ✅ CERRAR SESIÓN -->
<a href="#" id="logoutSidebarBtn" class="nav-item" style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 20px; padding-top: 15px;">
    <i class="fas fa-sign-out-alt"></i>
    <span>Cerrar Sesión</span>
</a>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="top-bar">
    <div class="page-title" id="pageTitle">Panel</div>
    <div class="user-info">
        <span>Administrator</span>
        <div class="user-avatar">A</div>
    </div>
</div>
        <!-- CONTENEDOR DINÁMICO -->
        <div id="dynamicContent"></div>

        <div class="footer">
            <div>© 2026 Panel Admin - All rights reserved</div>
            <div class="footer-status">
                <span><span class="status-dot"></span> System Online</span>
                <span><i class="fas fa-user-shield"></i> ADMINISTRATOR</span>
            </div>
        </div>
    </div>
</div>

<script src="../js/admin.js"></script>
</body>
</html>