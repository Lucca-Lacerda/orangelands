<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Orange Lands USA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background: linear-gradient(135deg, #ff6b35, #f7931e) !important; }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
        .stats-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .stats-card-2 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; }
        .stats-card-3 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; }

        .sidebar { background: #2c3e50; min-height: 100vh; }
        .sidebar .nav-link { color: #ecf0f1; }
        .sidebar .nav-link:hover { background: #34495e; color: #fff; }
        .sidebar .nav-link.active { background: #3498db; color: #fff; }
        .main-content { margin-left: 250px; }
        @media (max-width: 768px) { .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar position-fixed" style="width: 250px; z-index: 1000;">
        <div class="p-3">
            <h4 class="text-white text-center mb-4">
                🏠 Orange Lands
            </h4>
            <nav class="nav flex-column">
                <a class="nav-link active" href="dashboard.php">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
                <a class="nav-link" href="usuarios.php">
                    <i class="fas fa-users me-2"></i> Usuários
                </a>
                <a class="nav-link" href="propriedades.php">
                    <i class="fas fa-home me-2"></i> Propriedades
                </a>

                <a class="nav-link" href="configuracoes.php">
                    <i class="fas fa-cog me-2"></i> Configurações
                </a>
                <hr class="text-white">
                <a class="nav-link" href="#" onclick="logout(); return false;">
                    <i class="fas fa-sign-out-alt me-2"></i> Sair
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container-fluid">
                <button class="btn btn-link text-white d-md-none" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="navbar-brand">Dashboard Administrativo</span>
                <div class="navbar-nav ms-auto">
                    <span class="navbar-text me-3" id="userInfo"></span>
                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-2"></i>Perfil
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="perfil.php"><i class="fas fa-user-edit me-2"></i>Editar Perfil</a></li>
                            <li><a class="dropdown-item" href="#" onclick="logout(); return false;"><i class="fas fa-sign-out-alt me-2"></i>Sair</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Content -->
        <div class="container-fluid p-4">
            <!-- Welcome Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <h2 class="card-title text-primary">Bem-vindo ao Orange Lands USA!</h2>
                            <p class="card-text">Sistema de gerenciamento imobiliário completo e profissional</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-4 col-md-6 mb-3">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Total de Usuários</h5>
                                    <h3 class="mb-0" id="totalUsers">-</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-users fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-4 col-md-6 mb-3">
                    <div class="card stats-card-2">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Propriedades</h5>
                                    <h3 class="mb-0" id="totalProperties">-</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-home fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-4 col-md-6 mb-3">
                    <div class="card stats-card-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Visitas Hoje</h5>
                                    <h3 class="mb-0" id="todayVisits">-</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-chart-line fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-bolt me-2"></i>Ações Rápidas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <a href="usuarios.php" class="btn btn-primary w-100">
                                        <i class="fas fa-user-plus me-2"></i>Adicionar Usuário
                                    </a>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <a href="propriedades.php" class="btn btn-success w-100">
                                        <i class="fas fa-home me-2"></i>Nova Propriedade
                                    </a>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <a href="configuracoes.php" class="btn btn-warning w-100">
                                        <i class="fas fa-cog me-2"></i>Configurações
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-clock me-2"></i>Atividade Recente
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="recentActivity">
                                <p class="text-muted">Carregando atividades...</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-chart-bar me-2"></i>Estatísticas
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="statistics">
                                <p class="text-muted">Carregando estatísticas...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Verificar se usuário está logado
        const userData = localStorage.getItem('user_data');
        const accessToken = localStorage.getItem('access_token');
        
        if (!userData || !accessToken) {
            window.location.href = 'login.php';
        }
        
        // Exibir informações do usuário
        const user = JSON.parse(userData);
        document.getElementById('userInfo').textContent = `Olá, ${user.nome}`;
        
        // Carregar estatísticas
        loadDashboardData();
        
        function loadDashboardData() {
            // Simular carregamento de dados
            setTimeout(() => {
                document.getElementById('totalUsers').textContent = '1';
                document.getElementById('totalProperties').textContent = '2';

                document.getElementById('todayVisits').textContent = '15';
                
                // Atividade recente
                document.getElementById('recentActivity').innerHTML = `
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <div>
                            <strong>Usuário admin logou</strong>
                            <br><small class="text-muted">Há alguns minutos</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fas fa-home text-white"></i>
                        </div>
                        <div>
                            <strong>Propriedades criadas</strong>
                            <br><small class="text-muted">Durante a instalação</small>
                        </div>
                    </div>
                `;
                
                // Estatísticas
                document.getElementById('statistics').innerHTML = `
                    <div class="mb-3">
                        <label class="form-label">Usuários ativos</label>
                        <div class="progress">
                            <div class="progress-bar" style="width: 100%">100%</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Propriedades disponíveis</label>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: 100%">100%</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sistema operacional</label>
                        <div class="progress">
                            <div class="progress-bar bg-info" style="width: 100%">100%</div>
                        </div>
                    </div>
                `;
            }, 1000);
        }
        
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.main-content');
            
            if (sidebar.style.display === 'none') {
                sidebar.style.display = 'block';
                mainContent.style.marginLeft = '250px';
            } else {
                sidebar.style.display = 'none';
                mainContent.style.marginLeft = '0';
            }
        }
        
        // Logout
        function logout() {
            // Confirmar logout
            if (confirm('Tem certeza que deseja sair do sistema?')) {
                // Fazer logout via API
                fetch('logout.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    // Limpar dados locais
                    localStorage.removeItem('user_data');
                    localStorage.removeItem('access_token');
                    
                    // Redirecionar para login
                    window.location.href = 'login.php';
                })
                .catch(error => {
                    console.error('Erro no logout:', error);
                    // Mesmo com erro, limpar dados e redirecionar
                    localStorage.removeItem('user_data');
                    localStorage.removeItem('access_token');
                    window.location.href = 'login.php';
                });
            }
        }
    </script>
</body>
</html>
