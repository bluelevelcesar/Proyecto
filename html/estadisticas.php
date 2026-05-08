<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Sistema de Ventas - Panel Admin</title>
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <!-- Chart.js para gráficos -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="../css/estadisticas.css">
    
    
</head>
<body>

<div class="dashboard">
    <div class="header">
        <div class="logo">
            <h1><i class="fas fa-store"></i> VentasPro</h1>
            <p>Panel de Estadísticas</p>
        </div>
        <div class="header-actions">
            <button class="btn-primary" id="adminClientesBtn">
                <i class="fas fa-users"></i> Administrar Clientes
            </button>
            <button class="btn-volver" onclick="history.back()">
                <i class="fas fa-arrow-left"></i> Volver Atrás
            </button>
        </div>
    </div>

    <!-- Tarjetas de estadísticas -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-title">
                <i class="fas fa-users"></i> Total Clientes
            </div>
            <div class="stat-number" id="totalClientes">1,250</div>
            <div class="stat-trend">
                <i class="fas fa-arrow-up"></i> +15.3% este mes
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-title">
                <i class="fas fa-chart-line"></i> Dinero Generado
            </div>
            <div class="stat-number" id="dineroGenerado">$45,230</div>
            <div class="stat-trend">
                <i class="fas fa-arrow-up"></i> +8.2% vs mes anterior
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-title">
                <i class="fas fa-globe"></i> Servicios Activos
            </div>
            <div class="stat-number" id="serviciosActivos">3,425</div>
            <div class="stat-trend">
                <i class="fas fa-check-circle"></i> 98.5% de satisfacción
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div class="charts-row">
        <div class="chart-card">
            <div class="chart-title">
                <i class="fas fa-chart-bar" style="color:#1b4f6e;"></i> Servicios de Internet Más Contratados
            </div>
            <canvas id="serviciosChart"></canvas>
        </div>
        <div class="chart-card">
            <div class="chart-title">
                <i class="fas fa-chart-pie" style="color:#1b4f6e;"></i> Distribución por Plan
            </div>
            <canvas id="planChart"></canvas>
        </div>
    </div>

    <!-- Tabla de servicios -->
    <div class="table-wrapper">
        <div class="section-title">
            <i class="fas fa-list" style="color:#1b4f6e;"></i> Detalle de Servicios Contratados
        </div>
        <table class="service-table">
            <thead>
                <tr>
                    <th>Servicio</th>
                    <th>Velocidad</th>
                    <th>Clientes</th>
                    <th>Ingresos Mensuales</th>
                    <th>Porcentaje</th>
                </tr>
            </thead>
            <tbody id="serviciosTableBody">
                <tr>
                    <td>Internet Básico</td>
                    <td>50 Mbps</td>
                    <td>450</td>
                    <td>$22,500</td>
                    <td><span class="badge">32%</span></td>
                </tr>
                <tr>
                    <td>Internet Premium</td>
                    <td>200 Mbps</td>
                    <td>380</td>
                    <td>$28,500</td>
                    <td><span class="badge">27%</span></td>
                </tr>
                <tr>
                    <td>Internet Ultra</td>
                    <td>500 Mbps</td>
                    <td>250</td>
                    <td>$25,000</td>
                    <td><span class="badge">18%</span></td>
                </tr>
                <tr>
                    <td>Internet Gamer</td>
                    <td>1 Gbps</td>
                    <td>120</td>
                    <td>$18,000</td>
                    <td><span class="badge">9%</span></td>
                </tr>
                <tr>
                    <td>Internet Empresarial</td>
                    <td>1.5 Gbps</td>
                    <td>50</td>
                    <td>$12,500</td>
                    <td><span class="badge">4%</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script src="../js/estadisticas.js"></script>
</body>
</html>