<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Orange Lands USA</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        .navbar-brand {
            font-weight: bold;
            color: #fd7e14 !important;
        }
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
        }
        .btn-orange {
            background-color: #fd7e14;
            border-color: #fd7e14;
            color: white;
        }
        .btn-orange:hover {
            background-color: #e8690b;
            border-color: #e8690b;
            color: white;
        }
        .table th {
            background-color: #f8f9fa;
            border-top: none;
        }
        .modal-header {
            background-color: #fd7e14;
            color: white;
        }
        .alert {
            border-radius: 0.375rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-home me-2"></i>
                Orange Lands USA - Painel Admin
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text text-light">
                    <i class="fas fa-user me-1"></i>
                    Administrador
                </span>
            </div>
        </div>
    </nav>

    <!-- Container Principal -->
    <div class="container mt-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0">
                        <i class="fas fa-building me-2 text-orange"></i>
                        Gerenciamento de Propriedades
                    </h1>
                    <button class="btn btn-orange" onclick="abrirModalAdicionar()">
                        <i class="fas fa-plus me-1"></i>
                        Nova Propriedade
                    </button>
                </div>
                <p class="text-muted">Gerencie todas as propriedades da Orange Lands USA</p>
            </div>
        </div>

        <!-- Alertas -->
        <div id="alertContainer"></div>

        <!-- Estatísticas -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-home fa-2x text-primary mb-2"></i>
                        <h5 class="card-title" id="totalPropriedades">0</h5>
                        <p class="card-text text-muted">Total de Propriedades</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-dollar-sign fa-2x text-success mb-2"></i>
                        <h5 class="card-title" id="valorTotal">$0</h5>
                        <p class="card-text text-muted">Valor Total</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-map-marker-alt fa-2x text-info mb-2"></i>
                        <h5 class="card-title" id="totalAcres">0</h5>
                        <p class="card-text text-muted">Total de Acres</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                        <h5 class="card-title" id="ultimaAtualizacao">-</h5>
                        <p class="card-text text-muted">Última Atualização</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabela de Propriedades -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>
                        Lista de Propriedades
                    </h5>
                    <div class="input-group" style="width: 300px;">
                        <input type="text" class="form-control" id="searchInput" placeholder="Buscar propriedades...">
                        <button class="btn btn-outline-secondary" type="button" onclick="filtrarPropriedades()">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="propriedadesTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Imagem</th>
                                <th>Título</th>
                                <th>Endereço</th>
                                <th>Acres</th>
                                <th>Preço</th>
                                <th>Criado em</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody id="propriedadesTableBody">
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    <i class="fas fa-spinner fa-spin me-2"></i>
                                    Carregando propriedades...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Adicionar/Editar Propriedade -->
    <div class="modal fade" id="propriedadeModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">
                        <i class="fas fa-plus me-2"></i>
                        Nova Propriedade
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="propriedadeForm">
                        <input type="hidden" id="propriedadeId">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="titulo" class="form-label">Título *</label>
                                    <input type="text" class="form-control" id="titulo" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="parcel" class="form-label">Parcel *</label>
                                    <input type="text" class="form-control" id="parcel" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="endereco" class="form-label">Endereço Completo *</label>
                            <input type="text" class="form-control" id="endereco" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="acres" class="form-label">Acres *</label>
                                    <input type="number" class="form-control" id="acres" step="0.01" min="0.01" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="preco" class="form-label">Preço (USD) *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" id="preco" step="0.01" min="0.01" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="imagem_url" class="form-label">Imagem da Propriedade <small class="text-muted">(Opcional)</small></label>
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="imagem_url" placeholder="https://exemplo.com/imagem.jpg ou deixe vazio para usar imagem padrão">
                                    <div class="form-text">Deixe vazio para usar imagem padrão ou insira URL externa</div>
                                </div>
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-outline-secondary w-100" onclick="abrirUploadImagem()">
                                        <i class="fas fa-upload me-1"></i>Upload
                                    </button>
                                </div>
                            </div>
                            <div id="previewImagem" class="mt-2" style="display: none;">
                                <img id="imagemPreview" src="" alt="Preview" class="img-thumbnail" style="max-width: 200px; max-height: 150px;">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição *</label>
                            <textarea class="form-control" id="descricao" rows="4" required></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>
                        Cancelar
                    </button>
                    <button type="button" class="btn btn-orange" onclick="salvarPropriedade()">
                        <i class="fas fa-save me-1"></i>
                        Salvar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmação de Exclusão -->
    <div class="modal fade" id="confirmarExclusaoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Confirmar Exclusão
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Tem certeza que deseja excluir a propriedade <strong id="propriedadeExcluirTitulo"></strong>?</p>
                    <p class="text-danger"><small>Esta ação não pode ser desfeita.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" onclick="confirmarExclusao()">
                        <i class="fas fa-trash me-1"></i>
                        Excluir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Upload de Imagem -->
    <div class="modal fade" id="uploadImagemModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-upload me-2"></i>
                        Upload de Imagem
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="uploadForm" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="arquivoImagem" class="form-label">Selecionar Imagem</label>
                            <input type="file" class="form-control" id="arquivoImagem" accept="image/*" required>
                            <div class="form-text">
                                Formatos aceitos: JPG, PNG, WebP. Máximo: 5MB
                            </div>
                        </div>
                        
                        <div id="uploadProgress" class="progress mb-3" style="display: none;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                        </div>
                        
                        <div id="uploadPreview" class="text-center" style="display: none;">
                            <img id="uploadPreviewImg" src="" alt="Preview" class="img-thumbnail" style="max-width: 100%; max-height: 200px;">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-orange" onclick="fazerUpload()" id="btnUpload">
                        <i class="fas fa-upload me-1"></i>
                        Fazer Upload
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Variáveis globais
        let propriedades = [];
        let propriedadeParaExcluir = null;
        let modal = null;
        let confirmarModal = null;
        let uploadModal = null;

        // Inicialização
        document.addEventListener('DOMContentLoaded', function() {
            modal = new bootstrap.Modal(document.getElementById('propriedadeModal'));
            confirmarModal = new bootstrap.Modal(document.getElementById('confirmarExclusaoModal'));
            uploadModal = new bootstrap.Modal(document.getElementById('uploadImagemModal'));
            
            carregarPropriedades();
            
            // Event listener para busca
            document.getElementById('searchInput').addEventListener('keyup', function(e) {
                if (e.key === 'Enter') {
                    filtrarPropriedades();
                }
            });
            
            // Event listener para preview de imagem no upload
            document.getElementById('arquivoImagem').addEventListener('change', function(e) {
                const arquivo = e.target.files[0];
                if (arquivo) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('uploadPreviewImg').src = e.target.result;
                        document.getElementById('uploadPreview').style.display = 'block';
                    };
                    reader.readAsDataURL(arquivo);
                }
            });
        });

        // Carregar propriedades
        async function carregarPropriedades() {
            try {
                const response = await fetch('../api/listar.php');
                const data = await response.json();
                
                if (data.success) {
                    propriedades = data.data.propriedades;
                    atualizarTabela();
                    atualizarEstatisticas();
                } else {
                    mostrarAlerta('Erro ao carregar propriedades: ' + data.error, 'danger');
                }
            } catch (error) {
                mostrarAlerta('Erro de conexão: ' + error.message, 'danger');
            }
        }

        // Atualizar tabela
        function atualizarTabela() {
            const tbody = document.getElementById('propriedadesTableBody');
            
            if (propriedades.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            <i class="fas fa-inbox me-2"></i>
                            Nenhuma propriedade encontrada
                        </td>
                    </tr>
                `;
                return;
            }
            
            tbody.innerHTML = propriedades.map(prop => `
                <tr>
                    <td>${prop.id}</td>
                    <td>
                        <img src="../${prop.imagem_url || 'assets/terreno1.jpeg'}" 
                             alt="${prop.titulo}" 
                             class="img-thumbnail" 
                             style="width: 50px; height: 50px; object-fit: cover;">
                    </td>
                    <td>
                        <strong>${prop.titulo}</strong>
                        <br><small class="text-muted">${prop.parcel}</small>
                    </td>
                    <td>${prop.endereco}</td>
                    <td>${prop.acres_formatado}</td>
                    <td><strong class="text-success">${prop.preco_formatado}</strong></td>
                    <td>${formatarData(prop.criado_em)}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary" onclick="editarPropriedade(${prop.id})" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-outline-danger" onclick="excluirPropriedade(${prop.id}, '${prop.titulo}')" title="Excluir">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // Atualizar estatísticas
        function atualizarEstatisticas() {
            document.getElementById('totalPropriedades').textContent = propriedades.length;
            
            const valorTotal = propriedades.reduce((sum, prop) => sum + prop.preco, 0);
            document.getElementById('valorTotal').textContent = '$' + valorTotal.toLocaleString();
            
            const totalAcres = propriedades.reduce((sum, prop) => sum + prop.acres, 0);
            document.getElementById('totalAcres').textContent = totalAcres.toFixed(2);
            
            if (propriedades.length > 0) {
                const ultima = propriedades[0];
                document.getElementById('ultimaAtualizacao').textContent = formatarData(ultima.atualizado_em);
            }
        }

        // Filtrar propriedades
        function filtrarPropriedades() {
            const termo = document.getElementById('searchInput').value.toLowerCase();
            
            if (!termo) {
                atualizarTabela();
                return;
            }
            
            const filtradas = propriedades.filter(prop => 
                prop.titulo.toLowerCase().includes(termo) ||
                prop.endereco.toLowerCase().includes(termo) ||
                prop.parcel.toLowerCase().includes(termo)
            );
            
            const tbody = document.getElementById('propriedadesTableBody');
            
            if (filtradas.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            <i class="fas fa-search me-2"></i>
                            Nenhuma propriedade encontrada para "${termo}"
                        </td>
                    </tr>
                `;
                return;
            }
            
            tbody.innerHTML = filtradas.map(prop => `
                <tr>
                    <td>${prop.id}</td>
                    <td>
                        <img src="../${prop.imagem_url || 'assets/terreno1.jpeg'}" 
                             alt="${prop.titulo}" 
                             class="img-thumbnail" 
                             style="width: 50px; height: 50px; object-fit: cover;">
                    </td>
                    <td>
                        <strong>${prop.titulo}</strong>
                        <br><small class="text-muted">${prop.parcel}</small>
                    </td>
                    <td>${prop.endereco}</td>
                    <td>${prop.acres_formatado}</td>
                    <td><strong class="text-success">${prop.preco_formatado}</strong></td>
                    <td>${formatarData(prop.criado_em)}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary" onclick="editarPropriedade(${prop.id})" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-outline-danger" onclick="excluirPropriedade(${prop.id}, '${prop.titulo}')" title="Excluir">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // Abrir modal para adicionar
        function abrirModalAdicionar() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus me-2"></i>Nova Propriedade';
            document.getElementById('propriedadeForm').reset();
            document.getElementById('propriedadeId').value = '';
            document.getElementById('imagem_url').value = ''; // Limpar URL da imagem
            document.getElementById('previewImagem').style.display = 'none'; // Esconder preview
            modal.show();
        }

        // Editar propriedade
        async function editarPropriedade(id) {
            try {
                const response = await fetch(`../api/buscar.php?id=${id}`);
                const data = await response.json();
                
                if (data.success) {
                    const prop = data.data;
                    
                    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Editar Propriedade';
                    document.getElementById('propriedadeId').value = prop.id;
                    document.getElementById('titulo').value = prop.titulo;
                    document.getElementById('endereco').value = prop.endereco;
                    document.getElementById('acres').value = prop.acres;
                    document.getElementById('parcel').value = prop.parcel;
                    document.getElementById('preco').value = prop.preco;
                    document.getElementById('descricao').value = prop.descricao;
                    document.getElementById('imagem_url').value = prop.imagem_url || '';
                    
                    // Atualizar preview da imagem
                    if (prop.imagem_url) {
                        document.getElementById('imagemPreview').src = '../' + prop.imagem_url;
                        document.getElementById('previewImagem').style.display = 'block';
                    } else {
                        document.getElementById('previewImagem').style.display = 'none';
                    }
                    
                    modal.show();
                } else {
                    mostrarAlerta('Erro ao carregar propriedade: ' + data.error, 'danger');
                }
            } catch (error) {
                mostrarAlerta('Erro de conexão: ' + error.message, 'danger');
            }
        }

        // Salvar propriedade
        async function salvarPropriedade() {
            const id = document.getElementById('propriedadeId').value;
            const isEdit = id !== '';
            
            // Validar formulário
            const form = document.getElementById('propriedadeForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            
            // Coletar dados
            const dados = {
                titulo: document.getElementById('titulo').value,
                endereco: document.getElementById('endereco').value,
                acres: parseFloat(document.getElementById('acres').value),
                parcel: document.getElementById('parcel').value,
                preco: parseFloat(document.getElementById('preco').value),
                descricao: document.getElementById('descricao').value,
                imagem_url: document.getElementById('imagem_url').value.trim() || null
            };
            
            // Se for edição e não tiver imagem, usar a existente
            if (isEdit && !dados.imagem_url) {
                const propriedadeAtual = propriedades.find(p => p.id == id);
                if (propriedadeAtual && propriedadeAtual.imagem_url) {
                    dados.imagem_url = propriedadeAtual.imagem_url;
                }
            }
            
            // Se não tiver imagem, usar imagem padrão
            if (!dados.imagem_url) {
                dados.imagem_url = 'assets/terreno1.jpeg';
            }
            
            if (isEdit) {
                dados.id = parseInt(id);
            }
            
            try {
                const url = isEdit ? '../api/atualizar.php' : '../api/adicionar.php';
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(dados)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    mostrarAlerta(result.message, 'success');
                    modal.hide();
                    carregarPropriedades();
                } else {
                    mostrarAlerta('Erro: ' + result.error, 'danger');
                }
            } catch (error) {
                mostrarAlerta('Erro de conexão: ' + error.message, 'danger');
            }
        }

        // Excluir propriedade
        function excluirPropriedade(id, titulo) {
            propriedadeParaExcluir = id;
            document.getElementById('propriedadeExcluirTitulo').textContent = titulo;
            confirmarModal.show();
        }

        // Confirmar exclusão
        async function confirmarExclusao() {
            if (!propriedadeParaExcluir) return;
            
            try {
                const response = await fetch('../api/deletar.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: propriedadeParaExcluir })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    mostrarAlerta(result.message, 'success');
                    confirmarModal.hide();
                    carregarPropriedades();
                } else {
                    mostrarAlerta('Erro: ' + result.error, 'danger');
                }
            } catch (error) {
                mostrarAlerta('Erro de conexão: ' + error.message, 'danger');
            }
            
            propriedadeParaExcluir = null;
        }

        // Mostrar alerta
        function mostrarAlerta(mensagem, tipo) {
            const container = document.getElementById('alertContainer');
            const alertId = 'alert-' + Date.now();
            
            container.innerHTML = `
                <div class="alert alert-${tipo} alert-dismissible fade show" id="${alertId}" role="alert">
                    ${mensagem}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            // Auto-remover após 5 segundos
            setTimeout(() => {
                const alert = document.getElementById(alertId);
                if (alert) {
                    alert.remove();
                }
            }, 5000);
        }

        // Formatar data
        function formatarData(dataString) {
            const data = new Date(dataString);
            return data.toLocaleDateString('pt-BR') + ' ' + data.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });
        }

        // Função para abrir modal de upload de imagem
        function abrirUploadImagem() {
            // Limpar formulário e preview
            document.getElementById('uploadForm').reset();
            document.getElementById('uploadPreview').style.display = 'none';
            document.getElementById('uploadProgress').style.display = 'none';
            document.getElementById('btnUpload').disabled = false;
            
            uploadModal.show();
        }

        // Função para fazer upload da imagem
        async function fazerUpload() {
            const arquivoInput = document.getElementById('arquivoImagem');
            const arquivo = arquivoInput.files[0];
            
            if (!arquivo) {
                mostrarAlerta('Selecione uma imagem para fazer upload', 'warning');
                return;
            }
            
            // Validar tamanho (5MB)
            if (arquivo.size > 5 * 1024 * 1024) {
                mostrarAlerta('Arquivo muito grande. Máximo permitido: 5MB', 'warning');
                return;
            }
            
            // Validar tipo
            const tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            if (!tiposPermitidos.includes(arquivo.type)) {
                mostrarAlerta('Tipo de arquivo não permitido. Use JPG, PNG ou WebP', 'warning');
                return;
            }
            
            // Preparar FormData
            const formData = new FormData();
            formData.append('imagem', arquivo);
            
            // Mostrar progresso
            document.getElementById('uploadProgress').style.display = 'block';
            document.getElementById('btnUpload').disabled = true;
            
            try {
                const response = await fetch('../api/upload.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    // Atualizar campo de imagem no modal principal
                    document.getElementById('imagem_url').value = result.data.url;
                    
                    // Atualizar preview no modal principal
                    document.getElementById('imagemPreview').src = '../' + result.data.url;
                    document.getElementById('previewImagem').style.display = 'block';
                    
                    // Fechar modal de upload
                    uploadModal.hide();
                    
                    // Mostrar sucesso
                    mostrarAlerta('Imagem enviada com sucesso!', 'success');
                    
                } else {
                    mostrarAlerta('Erro no upload: ' + result.error, 'danger');
                }
                
            } catch (error) {
                mostrarAlerta('Erro de conexão: ' + error.message, 'danger');
            } finally {
                // Esconder progresso e reabilitar botão
                document.getElementById('uploadProgress').style.display = 'none';
                document.getElementById('btnUpload').disabled = false;
            }
        }
    </script>
</body>
</html>


