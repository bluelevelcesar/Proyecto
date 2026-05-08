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
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .dashboard {
            max-width: 1400px;
            width: 100%;
            background: white;
            border-radius: 32px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #0f2b3d 0%, #1b4f6e 100%);
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo h1 {
            color: white;
            font-weight: 700;
            font-size: 1.6rem;
        }

        .logo p {
            color: #b9e2f5;
            font-size: 0.8rem;
            margin-top: 4px;
        }

        .header-actions {
            display: flex;
            gap: 12px;
        }

        .btn-primary {
            background: white;
            border: none;
            padding: 0.6rem 1.3rem;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.85rem;
            color: #1b4f6e;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            background: #e6f7ff;
            transform: scale(0.97);
        }

        .btn-outline-light {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.5);
            padding: 0.6rem 1.3rem;
            border-radius: 40px;
            font-weight: 500;
            color: white;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline-light:hover {
            background: rgba(255,255,255,0.15);
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            padding: 2rem 2rem 0.5rem 2rem;
        }

        .stat-card {
            background: #f9fafc;
            padding: 1.2rem;
            border-radius: 24px;
            border: 1px solid #e9eef3;
        }

        .stat-title {
            color: #5b6e8c;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: #1b4f6e;
            margin-top: 8px;
        }

        .table-wrapper {
            padding: 1rem 2rem 2rem 2rem;
        }

        .section-title {
            font-weight: 700;
            font-size: 1.2rem;
            color: #1e2a41;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ========== FILTRO DE BÚSQUEDA ========== */
        .search-container {
            margin-bottom: 1.5rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .search-box {
            flex: 1;
            position: relative;
            max-width: 400px;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .search-box input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border: 1px solid #ddd;
            border-radius: 40px;
            font-size: 0.9rem;
            outline: none;
            transition: 0.2s;
        }

        .search-box input:focus {
            border-color: #1b4f6e;
            box-shadow: 0 0 0 3px rgba(27,79,110,0.1);
        }

        .clear-search {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #999;
            display: none;
        }

        .clear-search.visible {
            display: block;
        }

        .filter-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: #e2e8f0;
            border: none;
            padding: 6px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.75rem;
            transition: 0.2s;
        }

        .filter-btn.active {
            background: #1b4f6e;
            color: white;
        }

        .filter-btn:hover {
            background: #cbd5e1;
        }

        .client-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 20px;
            overflow: hidden;
        }

        .client-table th {
            text-align: left;
            padding: 1rem;
            background: #f8fafd;
            font-weight: 600;
            color: #2c3e66;
            font-size: 0.8rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .client-table td {
            padding: 1rem;
            border-bottom: 1px solid #edf2f7;
            color: #1f2b48;
            font-size: 0.85rem;
        }

        .badge {
            background: #e1f5fe;
            color: #0c4e6e;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .empty-table {
            text-align: center;
            padding: 2rem;
            color: #7c8ba0;
            font-style: italic;
        }

        .btn-editar, .btn-eliminar {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 0 2px;
            font-size: 0.7rem;
        }

        .btn-editar {
            background: #4CAF50;
            color: white;
        }

        .btn-eliminar {
            background: #f44336;
            color: white;
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(15, 43, 61, 0.5);
            backdrop-filter: blur(3px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            visibility: hidden;
            opacity: 0;
            transition: visibility 0.2s, opacity 0.2s ease;
        }

        .modal-overlay.active {
            visibility: visible;
            opacity: 1;
        }

        .modal-container {
            background: white;
            width: 90%;
            max-width: 500px;
            border-radius: 32px;
            overflow: hidden;
            transform: scale(0.95);
            transition: transform 0.2s ease;
        }

        .modal-overlay.active .modal-container {
            transform: scale(1);
        }

        .modal-header {
            background: linear-gradient(135deg, #0f2b3d 0%, #1b4f6e 100%);
            padding: 1.3rem 1.8rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: white;
        }

        .modal-body {
            padding: 1.8rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #1b4f6e;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #cbdde9;
            border-radius: 18px;
            font-size: 0.9rem;
            outline: none;
        }

        .form-group input:focus {
            border-color: #1b4f6e;
        }

        .btn-submit {
            background: linear-gradient(135deg, #0f2b3d, #1b4f6e);
            color: white;
            border: none;
            width: 100%;
            padding: 0.8rem;
            border-radius: 40px;
            font-weight: 700;
            cursor: pointer;
        }

        @media (max-width: 700px) {
            .header {
                flex-direction: column;
                text-align: center;
            }
            .stats-row {
                grid-template-columns: 1fr;
            }
            .search-container {
                flex-direction: column;
                align-items: stretch;
            }
            .search-box {
                max-width: 100%;
            }
        }
    </style>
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
        <div class="stat-card">
            <div class="stat-title">Ventas del mes</div>
            <div class="stat-number">$12,450</div>
        </div>
        <div class="stat-card">
            <div class="stat-title">Productos</div>
            <div class="stat-number">48</div>
        </div>
    </div>

    <div class="table-wrapper">
        <div class="section-title">
            <i class="fas fa-user-friends" style="color:#1b4f6e;"></i> Listado de Clientes
        </div>

        <!-- ========== FILTRO DE BÚSQUEDA ========== -->
        <div class="search-container">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Buscar por nombre, DNI, email, teléfono o dirección...">
                <button class="clear-search" id="clearSearchBtn">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="todos">Todos</button>
                <button class="filter-btn" data-filter="activo">Activos</button>
                <button class="filter-btn" data-filter="inactivo">Inactivos</button>
            </div>
        </div>

        <table class="client-table" id="clientesTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Completo</th>
                    <th>DNI</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="clientesTableBody">
                <tr class="empty-table">
                    <td colspan="8">No hay clientes cargados. Presiona "Administrar Clientes" para agregar.</td>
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
                    <label>DNI</label>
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
                    <label>Dirección</label>
                    <input type="text" id="direccionCliente" placeholder="Ej: Calle Principal 123" required>
                </div>
                <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Registrar Cliente</button>
            </form>
        </div>
    </div>
</div>

<script>
    // Base de datos local de clientes
    let clientes = [];
    let filtroBusqueda = '';
    let filtroEstado = 'todos';

    // Elementos del DOM
    const adminBtn = document.getElementById('adminClientesBtn');
    const modal = document.getElementById('clienteModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const formCliente = document.getElementById('formCliente');
    const clientesTableBody = document.getElementById('clientesTableBody');
    const totalClientesSpan = document.getElementById('totalClientesCount');
    const searchInput = document.getElementById('searchInput');
    const clearSearchBtn = document.getElementById('clearSearchBtn');

    // Función para filtrar clientes
    function filtrarClientes() {
        let clientesFiltrados = [...clientes];
        
        // Filtrar por búsqueda
        if (filtroBusqueda) {
            const busquedaLower = filtroBusqueda.toLowerCase();
            clientesFiltrados = clientesFiltrados.filter(cliente => 
                cliente.nombre.toLowerCase().includes(busquedaLower) ||
                cliente.dni.toLowerCase().includes(busquedaLower) ||
                cliente.email.toLowerCase().includes(busquedaLower) ||
                cliente.telefono.includes(busquedaLower) ||
                cliente.direccion.toLowerCase().includes(busquedaLower)
            );
        }
        
        // Filtrar por estado
        if (filtroEstado !== 'todos') {
            clientesFiltrados = clientesFiltrados.filter(cliente => 
                cliente.estado === filtroEstado
            );
        }
        
        return clientesFiltrados;
    }

    // Actualizar tabla
    function actualizarListaClientes() {
        const clientesFiltrados = filtrarClientes();
        
        // Actualizar contador total
        totalClientesSpan.innerText = clientes.length;

        if (clientesFiltrados.length === 0) {
            clientesTableBody.innerHTML = `<tr class="empty-table"><td colspan="8">No hay clientes que coincidan con la búsqueda.</td></tr>`;
            return;
        }

        let html = '';
        clientesFiltrados.forEach((cliente, index) => {
            const originalIndex = clientes.findIndex(c => c.id === cliente.id);
            html += `
                <tr>
                    <td>${cliente.id}</td>
                    <td><strong>${escapeHtml(cliente.nombre)}</strong></td>
                    <td>${escapeHtml(cliente.dni)}</td>
                    <td>${escapeHtml(cliente.email)}</td>
                    <td>${escapeHtml(cliente.telefono)}</td>
                    <td>${escapeHtml(cliente.direccion)}</td>
                    <td><span class="badge" style="background: ${cliente.estado === 'activo' ? '#e1f5fe' : '#ffebee'}; color: ${cliente.estado === 'activo' ? '#0c4e6e' : '#c62828'}">
                        <i class="fas ${cliente.estado === 'activo' ? 'fa-check-circle' : 'fa-ban'}"></i> ${cliente.estado === 'activo' ? 'Activo' : 'Inactivo'}
                    </span></td>
                    <td>
                        <button class="btn-editar" onclick="editarCliente(${originalIndex})"><i class="fas fa-edit"></i></button>
                        <button class="btn-eliminar" onclick="toggleEstadoCliente(${originalIndex})">
                            <i class="fas ${cliente.estado === 'activo' ? 'fa-ban' : 'fa-check-circle'}"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
        clientesTableBody.innerHTML = html;
    }

    function escapeHtml(str) {
        if(!str) return '';
        return str.replace(/[&<>]/g, function(m) {
            if(m === '&') return '&amp;';
            if(m === '<') return '&lt;';
            if(m === '>') return '&gt;';
            return m;
        });
    }

    // Agregar cliente
    function agregarCliente(nombre, dni, email, telefono, direccion) {
        if (!nombre.trim() || !dni.trim() || !email.trim() || !telefono.trim() || !direccion.trim()) {
            alert('Por favor completa todos los campos.');
            return false;
        }
        
        if (!email.includes('@') || !email.includes('.')) {
            alert('Ingresa un email válido.');
            return false;
        }
        
        const nuevoCliente = {
            id: clientes.length + 1,
            nombre: nombre.trim(),
            dni: dni.trim(),
            email: email.trim(),
            telefono: telefono.trim(),
            direccion: direccion.trim(),
            estado: 'activo'
        };
        
        clientes.push(nuevoCliente);
        actualizarListaClientes();
        return true;
    }

    // Editar cliente
    function editarCliente(index) {
        const cliente = clientes[index];
        document.getElementById('nombreCliente').value = cliente.nombre;
        document.getElementById('dniCliente').value = cliente.dni;
        document.getElementById('emailCliente').value = cliente.email;
        document.getElementById('telefonoCliente').value = cliente.telefono;
        document.getElementById('direccionCliente').value = cliente.direccion;
        
        modal.classList.add('active');
        
        const btnSubmit = document.querySelector('.btn-submit');
        const originalText = btnSubmit.innerText;
        
        btnSubmit.innerText = 'Actualizar Cliente';
        btnSubmit.onclick = (e) => {
            e.preventDefault();
            clientes[index] = {
                ...clientes[index],
                nombre: document.getElementById('nombreCliente').value,
                dni: document.getElementById('dniCliente').value,
                email: document.getElementById('emailCliente').value,
                telefono: document.getElementById('telefonoCliente').value,
                direccion: document.getElementById('direccionCliente').value
            };
            actualizarListaClientes();
            modal.classList.remove('active');
            resetFormulario();
            btnSubmit.innerText = originalText;
            btnSubmit.onclick = null;
            formCliente.onsubmit = null;
            formCliente.onsubmit = submitHandler;
        };
    }

    // Cambiar estado (Activo/Inactivo)
    function toggleEstadoCliente(index) {
        clientes[index].estado = clientes[index].estado === 'activo' ? 'inactivo' : 'activo';
        actualizarListaClientes();
    }

    function resetFormulario() {
        document.getElementById('nombreCliente').value = '';
        document.getElementById('dniCliente').value = '';
        document.getElementById('emailCliente').value = '';
        document.getElementById('telefonoCliente').value = '';
        document.getElementById('direccionCliente').value = '';
    }

    function abrirModal() {
        resetFormulario();
        modal.classList.add('active');
    }

    function cerrarModal() {
        modal.classList.remove('active');
    }

    // Evento de búsqueda en tiempo real
    searchInput.addEventListener('input', (e) => {
        filtroBusqueda = e.target.value;
        clearSearchBtn.classList.toggle('visible', filtroBusqueda.length > 0);
        actualizarListaClientes();
    });

    // Limpiar búsqueda
    clearSearchBtn.addEventListener('click', () => {
        searchInput.value = '';
        filtroBusqueda = '';
        clearSearchBtn.classList.remove('visible');
        actualizarListaClientes();
    });

    // Filtros por estado
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filtroEstado = btn.dataset.filter;
            actualizarListaClientes();
        });
    });

    // Eventos del modal
    adminBtn.addEventListener('click', abrirModal);
    closeModalBtn.addEventListener('click', cerrarModal);
    
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            cerrarModal();
        }
    });

    const submitHandler = (e) => {
        e.preventDefault();
        const nombre = document.getElementById('nombreCliente').value;
        const dni = document.getElementById('dniCliente').value;
        const email = document.getElementById('emailCliente').value;
        const telefono = document.getElementById('telefonoCliente').value;
        const direccion = document.getElementById('direccionCliente').value;

        const exito = agregarCliente(nombre, dni, email, telefono, direccion);
        if (exito) {
            cerrarModal();
            alert('✅ Cliente registrado exitosamente');
        }
    };

    formCliente.addEventListener('submit', submitHandler);

    // Cargar clientes de ejemplo
    clientes = [
        { id: 1, nombre: "Ana María López", dni: "12345678A", email: "ana@ejemplo.com", telefono: "600111222", direccion: "Calle Principal 123", estado: "activo" },
        { id: 2, nombre: "Carlos Méndez", dni: "87654321B", email: "carlos@ejemplo.com", telefono: "600333444", direccion: "Avenida Central 456", estado: "activo" },
        { id: 3, nombre: "Laura Fernández", dni: "56789012C", email: "laura@ejemplo.com", telefono: "600555666", direccion: "Plaza Mayor 789", estado: "inactivo" }
    ];
    actualizarListaClientes();
</script>
</body>
</html>