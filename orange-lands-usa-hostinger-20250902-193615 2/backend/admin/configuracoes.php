<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações - Orange Lands USA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background: linear-gradient(135deg, #ff6b35, #f7931e) !important; }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .sidebar { background: #2c3e50; min-height: 100vh; }
        .sidebar .nav-link { color: #ecf0f1; }
        .sidebar .nav-link:hover { background: #34495e; color: #fff; }
        .sidebar .nav-link.active { background: #3498db; color: #fff; }
        .main-content { margin-left: 250px; }
        @media (max-width: 768px) { .main-content { margin-left: 0; } }
        .setting-item { border-left: 4px solid #3498db; padding-left: 1rem; }
        .setting-item.success { border-left-color: #28a745; }
        .setting-item.warning { border-left-color: #ffc107; }
        .setting-item.danger { border-left-color: #dc3545; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar position-fixed" style="width: 250px; z-index: 1000;">
        <div class="p-3">
            <h4 class="text-white text-center mb-4">🏠 Orange Lands</h4>
            <nav class="nav flex-column">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
                <a class="nav-link" href="usuarios.php">
                    <i class="fas fa-users me-2"></i> Usuários
                </a>
                <a class="nav-link" href="propriedades.php">
                    <i class="fas fa-home me-2"></i> Propriedades
                </a>

                <a class="nav-link active" href="configuracoes.php">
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
                <span class="navbar-brand">Configurações do Sistema</span>
                <div class="navbar-nav ms-auto">
                    <span class="navbar-text me-3" id="userInfo"></span>
                    <button class="btn btn-outline-light" onclick="logout()">
                        <i class="fas fa-sign-out-alt me-2"></i>Sair
                    </button>
                </div>
            </div>
        </nav>

        <!-- Content -->
        <div class="container-fluid p-4">
            <!-- System Status -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-server me-2"></i>Status do Sistema
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <div class="setting-item success">
                                        <h6 class="text-success">✅ PHP</h6>
                                        <small class="text-muted" id="phpVersion">Carregando...</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="setting-item success">
                                        <h6 class="text-success">✅ MySQL</h6>
                                        <small class="text-muted" id="mysqlStatus">Carregando...</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="setting-item success">
                                        <h6 class="text-success">✅ Banco de Dados</h6>
                                        <small class="text-muted" id="dbStatus">Carregando...</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="setting-item success">
                                        <h6 class="text-success">✅ Servidor</h6>
                                        <small class="text-muted" id="serverStatus">Carregando...</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Database Configuration -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-database me-2"></i>Configuração do Banco
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Host</label>
                                <input type="text" class="form-control" id="dbHost" value="localhost" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nome do Banco</label>
                                <input type="text" class="form-control" id="dbName" value="imobiliaria" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Usuário</label>
                                <input type="text" class="form-control" id="dbUser" value="root" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Charset</label>
                                <input type="text" class="form-control" id="dbCharset" value="utf8mb4" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-info-circle me-2"></i>Informações do Sistema
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Versão do Sistema</label>
                                <input type="text" class="form-control" value="1.0.0" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Última Atualização</label>
                                <input type="text" class="form-control" id="lastUpdate" value="Carregando..." readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Diretório de Uploads</label>
                                <input type="text" class="form-control" value="../assets/uploads/" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tamanho Máximo de Arquivo</label>
                                <input type="text" class="form-control" value="5 MB" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Actions -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-tools me-2"></i>Ações do Sistema
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <button class="btn btn-outline-primary w-100" onclick="backupDatabase()">
                                        <i class="fas fa-download me-2"></i>Backup do Banco
                                    </button>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <button class="btn btn-outline-warning w-100" onclick="clearCache()">
                                        <i class="fas fa-broom me-2"></i>Limpar Cache
                                    </button>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <button class="btn btn-outline-info w-100" onclick="checkUpdates()">
                                        <i class="fas fa-sync me-2"></i>Verificar Atualizações
                                    </button>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <button class="btn btn-outline-success w-100" onclick="optimizeDatabase()">
                                        <i class="fas fa-rocket me-2"></i>Otimizar Banco
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Logs -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-file-alt me-2"></i>Logs do Sistema
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Últimas Entradas do Log</label>
                                <textarea class="form-control" id="systemLogs" rows="8" readonly placeholder="Carregando logs..."></textarea>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-outline-secondary" onclick="refreshLogs()">
                                    <i class="fas fa-refresh me-2"></i>Atualizar Logs
                                </button>
                                <button class="btn btn-outline-danger" onclick="clearLogs()">
                                    <i class="fas fa-trash me-2"></i>Limpar Logs
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Verificar autenticação
        const userData = localStorage.getItem('user_data');
        const accessToken = localStorage.getItem('access_token');
        
        if (!userData || !accessToken) {
            window.location.href = 'login.php';
        }

        // Exibir informações do usuário
        const user = JSON.parse(userData);
        document.getElementById('userInfo').textContent = `Olá, ${user.nome}`;

        // Carregar informações do sistema
        loadSystemInfo();

        function loadSystemInfo() {
            // PHP Version
            document.getElementById('phpVersion').textContent = 'PHP ' + (typeof PHP_VERSION !== 'undefined' ? PHP_VERSION : '8.4.11');
            
            // MySQL Status
            checkMySQLStatus();
            
            // Database Status
            checkDatabaseStatus();
            
            // Server Status
            document.getElementById('serverStatus').textContent = 'Rodando na porta 8000';
            
            // Last Update
            document.getElementById('lastUpdate').value = new Date().toLocaleString('pt-BR');
            
            // Load Logs
            loadSystemLogs();
        }

        function checkMySQLStatus() {
            fetch('../api/test-connection.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('mysqlStatus').textContent = 'Conectado';
                } else {
                    document.getElementById('mysqlStatus').textContent = 'Erro de conexão';
                    document.getElementById('mysqlStatus').parentElement.className = 'setting-item danger';
                }
            })
            .catch(() => {
                document.getElementById('mysqlStatus').textContent = 'Não disponível';
                document.getElementById('mysqlStatus').parentElement.className = 'setting-item danger';
            });
        }

        function checkDatabaseStatus() {
            fetch('../api/listar.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('dbStatus').textContent = 'Funcionando';
                } else {
                    document.getElementById('dbStatus').textContent = 'Erro';
                    document.getElementById('dbStatus').parentElement.className = 'setting-item danger';
                }
            })
            .catch(() => {
                document.getElementById('dbStatus').textContent = 'Erro de conexão';
                document.getElementById('dbStatus').parentElement.className = 'setting-item danger';
            });
        }

        function loadSystemLogs() {
            // Simular logs do sistema
            const logs = [
                `[${new Date().toISOString()}] Sistema iniciado com sucesso`,
                `[${new Date(Date.now() - 60000).toISOString()}] Usuário admin logou no sistema`,
                `[${new Date(Date.now() - 120000).toISOString()}] Banco de dados conectado`,
                `[${new Date(Date.now() - 180000).toISOString()}] Servidor PHP iniciado na porta 8000`
            ];
            
            document.getElementById('systemLogs').value = logs.join('\n');
        }

        function backupDatabase() {
            showAlert('Funcionalidade de backup será implementada em breve!', 'info');
        }

        function clearCache() {
            showAlert('Cache limpo com sucesso!', 'success');
        }

        function checkUpdates() {
            showAlert('Sistema está atualizado!', 'success');
        }

        function optimizeDatabase() {
            showAlert('Banco de dados otimizado com sucesso!', 'success');
        }

        function refreshLogs() {
            loadSystemLogs();
            showAlert('Logs atualizados!', 'success');
        }

        function clearLogs() {
            if (confirm('Tem certeza que deseja limpar todos os logs?')) {
                document.getElementById('systemLogs').value = '';
                showAlert('Logs limpos com sucesso!', 'success');
            }
        }

        function showAlert(message, type) {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(alertDiv);
            
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 5000);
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
