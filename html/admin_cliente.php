<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Sistema de Ventas - Panel Admin</title>
    <!-- Font Awesome 6 (gratis) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts: Inter para aspecto moderno -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../css/admin_cliente.css">
</head>
<body>

<div class="dashboard">
    <div class="header">
        <div class="logo">
            <h1><i class="fas fa-store"></i> VentasPro</h1>
            <p>Gestión inteligente</p>
        </div>
        <div class="header-actions">
            <button class="btn-primary" id="adminClientesBtn"><i class="fas fa-users"></i> Administrar Clientes</button>
            <button class="btn-outline-light"><i class="fas fa-chart-line"></i> Reportes</button>
        </div>
    </div>

    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-title">Total Clientes</div>
            <div class="stat-number" id="totalClientesCount">0</div>
        </div>
        
        
    </div>

    <div class="search-container">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Buscar cliente...">
    </div>
    
    <div class="filter-buttons">
        <button class="filter-btn active" data-filter="todos">Todos</button>
        <button class="filter-btn" data-filter="activo">Activos</button>
        <button class="filter-btn" data-filter="inactivo">Inactivos</button>
    </div>
</div>



    <div class="table-wrapper">
        <div class="section-title">
            <i class="fas fa-user-friends" style="color:#1b4f6e;"></i> Listado de Clientes
        </div>
        <table class="client-table" id="clientesTable">
            <thead>
    <tr>
        <th>ID</th>
        <th>Nombre Completo</th>
        <th>Dni</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Dirección</th>
        <th>Acciones</th> </tr>
</thead>
            <tbody id="clientesTableBody">
                <tr class="empty-table">
                    <td colspan="7">No hay clientes cargados. Presiona "Administrar Clientes" para agregar.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL PARA CARGAR CLIENTES -->
<div id="clienteModal" class="modal-overlay">
    <div class="modal-container">
        <div class="modal-header">
            <h3><i class="fas fa-user-plus"></i> Cargar Nuevo Cliente</h3>
            <button class="close-modal" id="closeModalBtn">&times;</button>
        </div>
        <div class="modal-body">
            <form id="formCliente">
                <div class="form-group">
                    <label>Nombre Completo</label>
                    <input type="text" id="nombreCliente" placeholder="Ej: Ana María López" required>
                </div>
                 <div class="form-group">
                    <label>Dni</label>
                    <input type="text" id="dniCliente" placeholder="Ej: 12345678A" required>
                </div>
                <div class="form-group">
                    <label>Correo Electrónico</label>
                    <input type="email" id="emailCliente" placeholder="cliente@ejemplo.com" required>
                </div>
                <div class="form-group">
                    <label>Teléfono</label>
                    <input type="tel" id="telefonoCliente" placeholder="+34 600 000 000" required>
                </div>
                <div class="form-group">
                    <label>Direccion</label>
                    <input type="text" id="direccionCliente" placeholder="Ej: Calle Principal 123" required>
                </div>
                <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Registrar Cliente</button>
            </form>
        </div>
    </div>
</div>

<script src="../js/admin_cliente.js"></script>
</body>
</html>