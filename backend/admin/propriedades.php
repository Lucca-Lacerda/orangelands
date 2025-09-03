<?php
// Headers para evitar cache durante desenvolvimento
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Propriedades - Orange Lands USA</title>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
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
        .property-image { width: 80px; height: 60px; object-fit: cover; border-radius: 5px; }
        .trash-section { background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px; margin-top: 20px; }
        .trash-header { background: #f39c12; color: white; padding: 15px; border-radius: 8px 8px 0 0; }
        .deleted-property { background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 5px; margin-bottom: 10px; }
        .deleted-property .card-body { padding: 15px; }
        .deleted-property .property-image { opacity: 0.6; }
        .deleted-property .text-muted { color: #6c757d !important; }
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
                <a class="nav-link active" href="propriedades.php">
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
                <span class="navbar-brand">Gerenciar Propriedades</span>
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
                                <i class="fas fa-home me-2"></i>Lista de Propriedades
                            </h5>
                            <button class="btn btn-primary" onclick="openAddPropertyModal()">
                                <i class="fas fa-plus me-2"></i>Nova Propriedade
                            </button>
                        </div>
                        <div class="card-body">
                            <table id="propertiesTable" class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Imagem</th>
                                        <th>Título</th>
                                        <th>Preço</th>
                                        <th>Endereço</th>
                                        <th>Acres</th>
                                        <th>Parcel</th>
                                        <th>Status</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Dados serão carregados via JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Seção da Lixeira -->
                    <div class="trash-section" id="trashSection" style="display: none;">
                        <div class="trash-header">
                            <h5 class="mb-0">
                                <i class="fas fa-trash me-2"></i>Propriedades Deletadas
                                <span class="badge bg-light text-dark ms-2" id="trashCount">0</span>
                            </h5>
                        </div>
                        <div class="p-3">
                            <div id="trashProperties">
                                <!-- Propriedades deletadas serão carregadas aqui -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Adicionar/Editar Propriedade -->
    <div class="modal fade" id="propertyModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="propertyModalTitle">Nova Propriedade</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="propertyForm">
                        <input type="hidden" id="propertyId" name="id">
                        
                        <div class="mb-3">
                            <label for="propertyTitle" class="form-label">Título *</label>
                            <input type="text" class="form-control" id="propertyTitle" name="titulo" required>
                        </div>

                        <div class="mb-3">
                            <label for="propertyDescription" class="form-label">Descrição</label>
                            <textarea class="form-control" id="propertyDescription" name="descricao" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="propertyAddress" class="form-label">Endereço</label>
                                    <input type="text" class="form-control" id="propertyAddress" name="endereco">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="propertyCity" class="form-label">Cidade</label>
                                    <input type="text" class="form-control" id="propertyCity" name="cidade">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="propertyState" class="form-label">Estado</label>
                                    <input type="text" class="form-control" id="propertyState" name="estado">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="propertyZip" class="form-label">Zip Code</label>
                                    <input type="text" class="form-control" id="propertyZip" name="zip_code">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="propertyType" class="form-label">Tipo</label>
                                    <select class="form-select" id="propertyType" name="tipo_propriedade">
                                        <option value="">Selecione...</option>
                                        <option value="Casa">Casa</option>
                                        <option value="Apartamento">Apartamento</option>
                                        <option value="Condo">Condomínio</option>
                                        <option value="Townhouse">Townhouse</option>
                                        <option value="Terreno">Terreno</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="propertyAcres" class="form-label">Acres *</label>
                                    <input type="number" class="form-control" id="propertyAcres" name="acres" step="0.01" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="propertyParcel" class="form-label">Parcel</label>
                                    <input type="text" class="form-control" id="propertyParcel" name="parcel">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="propertyPrice" class="form-label">Preço ($) *</label>
                                    <input type="number" class="form-control" id="propertyPrice" name="preco" step="0.01" min="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="propertyStatus" class="form-label">Status</label>
                                    <select class="form-select" id="propertyStatus" name="status" required>
                                        <option value="disponivel">Disponível</option>
                                        <option value="vendida">Vendida</option>
                                        <option value="reservada">Reservada</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="propertyImage" class="form-label">Imagem Principal</label>
                            <input type="file" class="form-control" id="propertyImage" name="imagem_principal" accept="image/*">
                            <small class="text-muted">Formatos aceitos: JPG, PNG, WEBP. Máximo 5MB.</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="saveProperty()">Salvar</button>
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
        let propertiesTable;
        let currentPropertyId = null;

        // Verificar autenticação
        const userData = localStorage.getItem('user_data');
        const accessToken = localStorage.getItem('access_token');
        
        if (!userData || !accessToken) {
            window.location.href = 'login.php';
        }
        
        // Verificar se o token é válido
        try {
            const user = JSON.parse(userData);
            console.log('Usuário logado:', user.nome, 'Role:', user.tipo);
        } catch (error) {
            console.error('Erro ao parsear dados do usuário:', error);
            window.location.href = 'login.php';
        }

        // Exibir informações do usuário
        const user = JSON.parse(userData);
        document.getElementById('userInfo').textContent = `Olá, ${user.nome}`;

        // Inicializar DataTable
        $(document).ready(function() {
            // Verificar permissões do usuário
            checkUserPermissions();
            
            // Verificar se o usuário é viewer para configurar a DataTable
            const userData = JSON.parse(localStorage.getItem('user_data'));
            const isViewer = userData && userData.tipo === 'viewer';
            
            // Configuração da DataTable baseada no tipo de usuário
            const tableConfig = {
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
                },
                pageLength: 10,
                order: [[0, 'desc']]
            };
            
            // Se for viewer, esconder a coluna de ações
            if (isViewer) {
                tableConfig.columnDefs = [
                    { targets: -1, visible: false } // Esconder última coluna (Ações)
                ];
            }
            
            propertiesTable = $('#propertiesTable').DataTable(tableConfig);
            
            loadProperties();
        });
        
        function checkUserPermissions() {
            try {
                const userData = JSON.parse(localStorage.getItem('user_data'));
                if (userData && userData.tipo) {
                    const userRole = userData.tipo;
                    console.log('Verificando permissões para role:', userRole);
                    
                    // Esconder botões baseado no role
                    if (userRole === 'viewer') {
                        // Viewer: apenas visualizar
                        console.log('Escondendo botões para viewer');
                        $('button[onclick="openAddPropertyModal()"]').hide();
                        $('.btn-edit').hide();
                        $('.btn-delete').hide();
                        $('.btn-restore').hide();
                        $('.btn-permanent-delete').hide();
                        
                        // Esconder também por seletor mais específico
                        $('button[onclick*="editProperty"]').hide();
                        $('button[onclick*="deleteProperty"]').hide();
                        $('button[onclick*="restoreProperty"]').hide();
                        $('button[onclick*="deletePermanently"]').hide();
                        
                        // Esconder seção de lixeira completamente para viewer
                        $('#trashSection').hide();
                        
                        // Esconder completamente a coluna "Ações" para viewer
                        $('#propertiesTable th:last-child').hide();
                        $('#propertiesTable td:last-child').hide();
                        
                    } else if (userRole === 'editor') {
                        // Editor: pode editar mas não deletar permanentemente
                        console.log('Escondendo botões de deletar permanentemente para editor');
                        $('.btn-permanent-delete').hide();
                        $('button[onclick*="deletePermanently"]').hide();
                    }
                    // Admin: pode tudo (não esconder nada)
                } else {
                    console.error('Dados do usuário não encontrados ou inválidos');
                }
            } catch (error) {
                console.error('Erro ao verificar permissões:', error);
            }
        }

        function loadProperties() {
            fetch('../api/listar.php', {
                headers: {
                    'Authorization': `Bearer ${accessToken}`
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Separar propriedades ativas e deletadas
                    const activeProperties = data.data.propriedades.filter(p => !p.isDeleted);
                    const deletedProperties = data.data.propriedades.filter(p => p.isDeleted);
                    
                    // Exibir propriedades ativas
                    displayProperties(activeProperties);
                    
                    // Exibir propriedades deletadas
                    displayDeletedProperties(deletedProperties);
                } else {
                    showAlert(data.error || 'Erro ao carregar propriedades', 'danger');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showAlert('Erro de conexão', 'danger');
            });
        }

        function displayProperties(properties) {
            propertiesTable.clear();
            
            // Verificar se o usuário é viewer para esconder a coluna de ações
            const userData = JSON.parse(localStorage.getItem('user_data'));
            const isViewer = userData && userData.tipo === 'viewer';
            
            console.log('Exibindo propriedades:', properties.length);
            
            properties.forEach(property => {
                if (property.imagem_url) {
                    const isOldImage = !property.imagem_url.startsWith('serve-image.php?path=');
                    const imageUrl = `../${property.imagem_url.startsWith('serve-image.php?path=') ? property.imagem_url : 'serve-image.php?path=' + encodeURIComponent(property.imagem_url)}`;
                    console.log(`Propriedade ${property.titulo} (ID: ${property.id}):`, {
                        imagem_url: property.imagem_url,
                        isOldImage: isOldImage,
                        imageUrl: imageUrl
                    });
                }
                const row = [
                    property.id,
                    property.imagem_url ? 
                        `<img src="../${property.imagem_url.startsWith('serve-image.php?path=') ? property.imagem_url : 'serve-image.php?path=' + encodeURIComponent(property.imagem_url)}" class="property-image" alt="Imagem" onerror="console.error('Erro ao carregar imagem:', this.src); this.style.display='none'" onload="console.log('Imagem carregada:', this.src)">` : 
                        '<span class="text-muted">Sem imagem</span>',
                    property.titulo,
                    formatPrice(property.preco),
                    property.endereco || '-',
                    property.acres ? property.acres + ' acres' : '-',
                    property.parcel || '-',
                    getStatusLabel(property.status || 'disponivel')
                ];
                
                // Sempre adicionar coluna de ações (mesmo que vazia para viewer)
                if (!isViewer) {
                    row.push(getActionButtons(property));
                } else {
                    row.push(''); // Adicionar célula vazia para viewer
                }
                
                propertiesTable.row.add(row);
            });
            
            propertiesTable.draw();
        }

        function displayDeletedProperties(properties) {
            const trashSection = document.getElementById('trashSection');
            const trashCount = document.getElementById('trashCount');
            const trashProperties = document.getElementById('trashProperties');
            
            // Atualizar contador
            trashCount.textContent = properties.length;
            
            if (properties.length === 0) {
                // Esconder seção se não há propriedades deletadas
                trashSection.style.display = 'none';
                return;
            }
            
            // Mostrar seção
            trashSection.style.display = 'block';
            
            // Limpar conteúdo anterior
            trashProperties.innerHTML = '';
            
            // Exibir cada propriedade deletada
            properties.forEach(property => {
                const propertyDiv = document.createElement('div');
                propertyDiv.className = 'deleted-property';
                propertyDiv.innerHTML = `
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <img src="${property.imagem_url ? '../' + (property.imagem_url.startsWith('serve-image.php?path=') ? property.imagem_url : 'serve-image.php?path=' + encodeURIComponent(property.imagem_url)) : '../serve-image.php?path=frontend/assets/terreno1.jpeg'}" 
                                     alt="${property.titulo}" class="property-image">
                            </div>
                            <div class="col-md-3">
                                <h6 class="mb-1 text-muted">${property.titulo}</h6>
                                <small class="text-muted">${property.endereco}</small>
                            </div>
                            <div class="col-md-2">
                                <span class="text-muted">${formatPrice(property.preco)}</span>
                            </div>
                            <div class="col-md-2">
                                <span class="text-muted">${property.acres} acres</span>
                            </div>
                            <div class="col-md-3 text-end">
                                <button class="btn btn-sm btn-success me-2 btn-restore" onclick="restoreProperty(${property.id})" title="Restaurar">
                                    <i class="fas fa-undo"></i> Restaurar
                                </button>
                                <button class="btn btn-sm btn-danger btn-permanent-delete" onclick="deletePermanently(${property.id})" title="Deletar Permanentemente">
                                    <i class="fas fa-trash"></i> Deletar
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                trashProperties.appendChild(propertyDiv);
            });
        }

        function formatPrice(price) {
            if (!price) return '-';
            return new Intl.NumberFormat('pt-BR', {
                style: 'currency',
                currency: 'USD'
            }).format(price);
        }

        function getStatusLabel(status) {
            const statusMap = {
                'disponivel': '<span class="badge bg-success">Disponível</span>',
                'vendida': '<span class="badge bg-danger">Vendida</span>',
                'reservada': '<span class="badge bg-warning">Reservada</span>'
            };
            return statusMap[status] || status;
        }

        function getActionButtons(property) {
            return `
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary btn-edit" onclick="editProperty(${property.id})" title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-outline-info" onclick="viewProperty(${property.id})" title="Visualizar">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn btn-outline-danger btn-delete" onclick="deleteProperty(${property.id})" title="Excluir">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;
        }

        function openAddPropertyModal() {
            // Verificar permissões
            const userData = JSON.parse(localStorage.getItem('user_data'));
            if (userData && userData.tipo === 'viewer') {
                showAlert('Você não tem permissão para criar propriedades', 'warning');
                return;
            }
            
            currentPropertyId = null;
            document.getElementById('propertyModalTitle').textContent = 'Nova Propriedade';
            document.getElementById('propertyForm').reset();
            
            const modal = new bootstrap.Modal(document.getElementById('propertyModal'));
            modal.show();
        }

        function editProperty(propertyId) {
            // Verificar permissões
            const userData = JSON.parse(localStorage.getItem('user_data'));
            if (userData && userData.tipo === 'viewer') {
                showAlert('Você não tem permissão para editar propriedades', 'warning');
                return;
            }
            
            currentPropertyId = propertyId;
            document.getElementById('propertyModalTitle').textContent = 'Editar Propriedade';
            
            // Buscar dados da propriedade
            fetch(`../api/buscar.php?id=${propertyId}`, {
                headers: {
                    'Authorization': `Bearer ${accessToken}`
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const property = data.data;
                    document.getElementById('propertyId').value = property.id;
                    document.getElementById('propertyTitle').value = property.titulo;
                    document.getElementById('propertyDescription').value = property.descricao || '';
                    document.getElementById('propertyAddress').value = property.endereco || '';
                    document.getElementById('propertyCity').value = property.cidade || '';
                    document.getElementById('propertyState').value = property.estado || '';
                    document.getElementById('propertyZip').value = property.zip_code || '';
                    document.getElementById('propertyType').value = property.tipo_propriedade || '';
                    document.getElementById('propertyAcres').value = property.acres || '';
                    document.getElementById('propertyParcel').value = property.parcel || '';
                    document.getElementById('propertyPrice').value = property.preco || '';
                    document.getElementById('propertyStatus').value = property.status || 'disponivel';
                    
                    const modal = new bootstrap.Modal(document.getElementById('propertyModal'));
                    modal.show();
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showAlert('Erro ao carregar dados da propriedade', 'danger');
            });
        }

        function viewProperty(propertyId) {
            // Buscar o slug da propriedade e redirecionar para a página de visualização
            fetch(`../api/buscar.php?id=${propertyId}`, {
                headers: {
                    'Authorization': `Bearer ${accessToken}`
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const property = data.data;
                        const slug = property.slug || propertyId;
                        
                        // Tentar URL amigável primeiro
                        const friendlyUrl = `../properties/${slug}.html`;
                        
                        // Testar se a URL amigável funciona
                        fetch(friendlyUrl, { method: 'HEAD' })
                            .then(response => {
                                if (response.ok) {
                                    // URL amigável funciona, usar ela
                                    window.open(friendlyUrl, '_blank');
                                } else {
                                    // URL amigável não funciona, usar URL direta
                                    console.warn('URL amigável não funcionou, usando URL direta');
                                    window.open(`../property.php?id=${propertyId}`, '_blank');
                                }
                            })
                            .catch(error => {
                                console.warn('Erro ao testar URL amigável, usando URL direta:', error);
                                window.open(`../property.php?id=${propertyId}`, '_blank');
                            });
                    } else {
                        // Fallback para URL direta se não conseguir buscar o slug
                        window.open(`../property.php?id=${propertyId}`, '_blank');
                    }
                })
                .catch(error => {
                    console.error('Erro ao buscar propriedade:', error);
                    // Fallback para URL direta em caso de erro
                    window.open(`../property.php?id=${propertyId}`, '_blank');
                });
        }

        function saveProperty() {
            const formData = new FormData(document.getElementById('propertyForm'));
            const imageFile = document.getElementById('propertyImage').files[0];
            
            // Se há uma imagem, fazer upload primeiro
            if (imageFile) {
                uploadImage(imageFile).then(imageUrl => {
                    // Adicionar URL da imagem aos dados
                    formData.append('imagem_url', imageUrl);
                    savePropertyData(formData);
                }).catch(error => {
                    showAlert('Erro no upload da imagem: ' + error, 'error');
                });
            } else {
                // Se não há imagem, salvar diretamente
                savePropertyData(formData);
            }
        }
        
        function uploadImage(file) {
            const uploadFormData = new FormData();
            uploadFormData.append('imagem', file);
            
            return fetch('../api/upload.php', {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${accessToken}`
                },
                body: uploadFormData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    return data.data.url;
                } else {
                    throw new Error(data.error || 'Erro no upload');
                }
            });
        }
        
        function savePropertyData(formData) {
            const propertyData = Object.fromEntries(formData.entries());
            
            // Se estiver editando, adicionar o ID aos dados
            if (currentPropertyId) {
                propertyData.id = currentPropertyId;
            }
            
            // Debug: verificar se imagem_url está presente
            console.log('Dados da propriedade:', propertyData);
            console.log('Imagem URL:', propertyData.imagem_url);
            
            const method = 'POST';
            const url = currentPropertyId ? '../api/atualizar.php' : '../api/adicionar.php';
            
            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${accessToken}`
                },
                body: JSON.stringify(propertyData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message || 'Propriedade salva com sucesso!', 'success');
                    bootstrap.Modal.getInstance(document.getElementById('propertyModal')).hide();
                    loadProperties();
                } else {
                    showAlert(data.error || 'Erro ao salvar propriedade', 'danger');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showAlert('Erro de conexão', 'danger');
            });
        }

        function deleteProperty(propertyId) {
            // Verificar permissões
            const userData = JSON.parse(localStorage.getItem('user_data'));
            if (userData && userData.tipo === 'viewer') {
                showAlert('Você não tem permissão para deletar propriedades', 'warning');
                return;
            }
            
            showConfirmModal(
                'Tem certeza que deseja excluir esta propriedade? Esta ação não pode ser desfeita.',
                () => performDeleteProperty(propertyId)
            );
        }

        function performDeleteProperty(propertyId) {
            fetch('../api/deletar.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${accessToken}`
                },
                body: JSON.stringify({ id: propertyId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('Propriedade excluída com sucesso!', 'success');
                    loadProperties();
                } else {
                    showAlert(data.error || 'Erro ao excluir propriedade', 'danger');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showAlert('Erro de conexão', 'danger');
            });
        }

        function restoreProperty(propertyId) {
            // Verificar permissões
            const userData = JSON.parse(localStorage.getItem('user_data'));
            if (userData && userData.tipo === 'viewer') {
                showAlert('Você não tem permissão para restaurar propriedades', 'warning');
                return;
            }
            
            showConfirmModal(
                'Tem certeza que deseja restaurar esta propriedade?',
                () => performRestoreProperty(propertyId)
            );
        }

        function performRestoreProperty(propertyId) {
            fetch('../api/restaurar.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${accessToken}`
                },
                body: JSON.stringify({ id: propertyId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('Propriedade restaurada com sucesso!', 'success');
                    loadProperties();
                } else {
                    showAlert(data.error || 'Erro ao restaurar propriedade', 'danger');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                showAlert('Erro de conexão', 'danger');
            });
        }

        function deletePermanently(propertyId) {
            // Verificar permissões
            const userData = JSON.parse(localStorage.getItem('user_data'));
            if (userData && (userData.tipo === 'viewer' || userData.tipo === 'editor')) {
                showAlert('Você não tem permissão para deletar propriedades permanentemente', 'warning');
                return;
            }
            
            showConfirmModal(
                'ATENÇÃO: Esta ação irá deletar a propriedade permanentemente do banco de dados. Esta ação NÃO pode ser desfeita. Tem certeza?',
                () => performDeletePermanently(propertyId)
            );
        }

        function performDeletePermanently(propertyId) {
            fetch('../api/deletar-permanente.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${accessToken}`
                },
                body: JSON.stringify({ id: propertyId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('Propriedade deletada permanentemente!', 'success');
                    loadProperties();
                } else {
                    showAlert(data.error || 'Erro ao deletar propriedade permanentemente', 'danger');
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
