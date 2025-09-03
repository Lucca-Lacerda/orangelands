<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários - Orange Lands USA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
                <a class="nav-link active" href="usuarios.php">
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
                <span class="navbar-brand">Gerenciar Usuários</span>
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
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-users me-2"></i>Lista de Usuários
                            </h5>
                            <button class="btn btn-primary" onclick="openAddUserModal()">
                                <i class="fas fa-plus me-2"></i>Novo Usuário
                            </button>
                        </div>
                        <div class="card-body">
                            <table id="usersTable" class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nome</th>
                                        <th>Email</th>
                                        <th>Tipo</th>
                                        <th>Status</th>
                                        <th>Último Login</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Dados serão carregados via JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Adicionar/Editar Usuário -->
    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalTitle">Novo Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="userForm">
                        <input type="hidden" id="userId" name="id">
                        <div class="mb-3">
                            <label for="userName" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="userName" name="nome" required>
                        </div>
                        <div class="mb-3">
                            <label for="userEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="userEmail" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="userPassword" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="userPassword" name="senha" autocomplete="new-password">
                            <small class="text-muted">Deixe em branco para manter a senha atual (ao editar)</small>
                        </div>
                        <div class="mb-3">
                            <label for="userType" class="form-label">Tipo</label>
                            <select class="form-select" id="userType" name="tipo" required>
                                <option value="viewer">Visualizador</option>
                                <option value="editor">Editor</option>
                                <option value="admin">Administrador</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="userStatus" class="form-label">Status</label>
                            <select class="form-select" id="userStatus" name="status" required>
                                <option value="ativo">Ativo</option>
                                <option value="bloqueado">Bloqueado</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="saveUser()">Salvar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmação -->
    <div class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar Ação</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="confirmMessage">Tem certeza que deseja realizar esta ação?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="confirmButton">Confirmar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        let usersTable;
        let currentUserId = null;

        // Verificar autenticação
        const userData = localStorage.getItem('user_data');
        const accessToken = localStorage.getItem('access_token');
        
        if (!userData || !accessToken) {
            window.location.href = 'login.php';
        }

        // Exibir informações do usuário
        const user = JSON.parse(userData);
        document.getElementById('userInfo').textContent = `Olá, ${user.nome}`;

        // Inicializar DataTable
        $(document).ready(function() {
            // Verificar permissões do usuário
            checkUserPermissions();
            
            usersTable = $('#usersTable').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
                },
                pageLength: 10,
                order: [[0, 'desc']]
            });
            
            loadUsers();
        });
        
        function checkUserPermissions() {
            try {
                const userData = JSON.parse(localStorage.getItem('user_data'));
                if (userData && userData.tipo) {
                    const userRole = userData.tipo;
                    
                    // Esconder botões baseado no role
                    if (userRole === 'viewer') {
                        // Viewer: apenas visualizar
                        $('button[onclick="openAddUserModal()"]').hide();
                        $('.btn-edit').hide();
                        $('.btn-delete').hide();
                        $('.btn-block').hide();
                        $('.btn-unblock').hide();
                    } else if (userRole === 'editor') {
                        // Editor: pode editar mas não gerenciar usuários
                        $('button[onclick="openAddUserModal()"]').hide();
                        $('.btn-delete').hide();
                        $('.btn-block').hide();
                        $('.btn-unblock').hide();
                    }
                    // Admin: pode tudo (não esconder nada)
                }
            } catch (error) {
                console.error('Erro ao verificar permissões:', error);
            }
        }

        function loadUsers() {
            fetch('../api/usuarios.php', {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${accessToken}`
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayUsers(data.data.usuarios);
                } else {
                    showAlert(data.error || 'Erro ao carregar usuários', 'danger');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showAlert('Erro de conexão', 'danger');
            });
        }

        function displayUsers(users) {
            usersTable.clear();
            
            users.forEach(user => {
                const row = [
                    user.id,
                    user.nome,
                    user.email,
                    getTypeLabel(user.tipo),
                    getStatusLabel(user.status),
                    user.ultimo_login ? new Date(user.ultimo_login).toLocaleString('pt-BR') : 'Nunca',
                    getActionButtons(user)
                ];
                
                usersTable.row.add(row);
            });
            
            usersTable.draw();
        }

        function getTypeLabel(tipo) {
            const types = {
                'admin': '<span class="badge bg-danger">Administrador</span>',
                'editor': '<span class="badge bg-warning">Editor</span>',
                'viewer': '<span class="badge bg-info">Visualizador</span>'
            };
            return types[tipo] || tipo;
        }

        function getStatusLabel(status) {
            return status === 'ativo' 
                ? '<span class="badge bg-success">Ativo</span>'
                : '<span class="badge bg-secondary">Bloqueado</span>';
        }

        function getActionButtons(user) {
            return `
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary btn-edit" onclick="editUser(${user.id})" title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-outline-${user.status === 'ativo' ? 'warning' : 'success'} btn-${user.status === 'ativo' ? 'block' : 'unblock'}" 
                            onclick="toggleUserStatus(${user.id}, '${user.status}')" 
                            title="${user.status === 'ativo' ? 'Bloquear' : 'Ativar'}">
                        <i class="fas fa-${user.status === 'ativo' ? 'ban' : 'check'}"></i>
                    </button>
                    <button class="btn btn-outline-danger btn-delete" onclick="deleteUser(${user.id})" title="Excluir">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;
        }

        function openAddUserModal() {
            currentUserId = null;
            document.getElementById('userModalTitle').textContent = 'Novo Usuário';
            document.getElementById('userForm').reset();
            document.getElementById('userPassword').required = true;
            
            const modal = new bootstrap.Modal(document.getElementById('userModal'));
            modal.show();
        }

        function editUser(userId) {
            currentUserId = userId;
            document.getElementById('userModalTitle').textContent = 'Editar Usuário';
            document.getElementById('userPassword').required = false;
            
            // Buscar dados do usuário
            fetch(`../api/usuarios.php?id=${userId}`, {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${accessToken}`
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const user = data.data;
                    document.getElementById('userId').value = user.id;
                    document.getElementById('userName').value = user.nome;
                    document.getElementById('userEmail').value = user.email;
                    document.getElementById('userType').value = user.tipo;
                    document.getElementById('userStatus').value = user.status;
                    
                    const modal = new bootstrap.Modal(document.getElementById('userModal'));
                    modal.show();
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showAlert('Erro ao carregar dados do usuário', 'danger');
            });
        }

        function saveUser() {
            const formData = new FormData(document.getElementById('userForm'));
            const userData = Object.fromEntries(formData.entries());
            
            const method = currentUserId ? 'PUT' : 'POST';
            const url = '../api/usuarios.php';
            
            // Adicionar ID ao corpo da requisição para PUT
            if (currentUserId) {
                userData.id = currentUserId;
            }
            
            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${accessToken}`
                },
                body: JSON.stringify(userData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message || 'Usuário salvo com sucesso!', 'success');
                    bootstrap.Modal.getInstance(document.getElementById('userModal')).hide();
                    loadUsers();
                } else {
                    showAlert(data.error || 'Erro ao salvar usuário', 'danger');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showAlert('Erro de conexão', 'danger');
            });
        }

        function toggleUserStatus(userId, currentStatus) {
            const newStatus = currentStatus === 'ativo' ? 'bloqueado' : 'ativo';
            const action = currentStatus === 'ativo' ? 'bloquear' : 'ativar';
            
            showConfirmModal(
                `Tem certeza que deseja ${action} este usuário?`,
                () => updateUserStatus(userId, newStatus)
            );
        }

        function updateUserStatus(userId, status) {
            fetch('../api/usuarios.php', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${accessToken}`
                },
                body: JSON.stringify({ id: userId, status: status })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(`Status do usuário atualizado para ${status}!`, 'success');
                    loadUsers();
                } else {
                    showAlert(data.error || 'Erro ao atualizar status', 'danger');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showAlert('Erro de conexão', 'danger');
            });
        }

        function deleteUser(userId) {
            showConfirmModal(
                'Tem certeza que deseja excluir este usuário? Esta ação não pode ser desfeita.',
                () => performDeleteUser(userId)
            );
        }

        function performDeleteUser(userId) {
            fetch('../api/usuarios.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${accessToken}`
                },
                body: JSON.stringify({ id: userId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('Usuário excluído com sucesso!', 'success');
                    loadUsers();
                } else {
                    showAlert(data.error || 'Erro ao excluir usuário', 'danger');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showAlert('Erro de conexão', 'danger');
            });
        }

        function showConfirmModal(message, onConfirm) {
            document.getElementById('confirmMessage').textContent = message;
            document.getElementById('confirmButton').onclick = () => {
                onConfirm();
                bootstrap.Modal.getInstance(document.getElementById('confirmModal')).hide();
            };
            
            const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
            modal.show();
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
