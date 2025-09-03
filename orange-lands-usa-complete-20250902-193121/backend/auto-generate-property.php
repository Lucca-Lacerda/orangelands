<?php
/**
 * Gerador Automático de Arquivo HTML para Nova Propriedade - Orange Lands USA
 * Este script é chamado automaticamente quando uma nova propriedade é adicionada
 */

require_once 'config/db.php';

// Função para gerar slug
function generateSlug($title) {
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

// Função para gerar HTML da propriedade
function generatePropertyHTML($property) {
    $slug = generateSlug($property['titulo']);
    $preco_formatado = '$' . number_format($property['preco'], 0, '.', ',');
    
    $html = '<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>' . htmlspecialchars($property['titulo']) . ' — Orange Lands USA</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <style>
    .loading-spinner {
      width: 20px;
      height: 20px;
      border: 2px solid #f3f3f3;
      border-top: 2px solid #f97316;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body class="bg-gray-50">
  <div class="min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
          <div class="flex items-center">
            <a href="/" class="text-2xl font-bold text-orange-600">Orange Lands USA</a>
          </div>
          <nav class="hidden md:flex space-x-8">
            <a href="/" class="text-gray-700 hover:text-orange-600">Início</a>
            <a href="/#terrenos" class="text-gray-700 hover:text-orange-600">Terrenos</a>
            <a href="/#mapa" class="text-gray-700 hover:text-orange-600">Mapa</a>
            <a href="/#leilao" class="text-gray-700 hover:text-orange-600">Leilão</a>
            <a href="/#contato" class="text-gray-700 hover:text-orange-600">Contato</a>
          </nav>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Breadcrumb -->
      <nav class="mb-6">
        <ol class="flex items-center space-x-2 text-sm text-gray-500">
          <li><a href="/" class="hover:text-orange-600">Início</a></li>
          <li>/</li>
          <li><a href="/#terrenos" class="hover:text-orange-600">Terrenos</a></li>
          <li>/</li>
          <li><span>' . htmlspecialchars($property['titulo']) . '</span></li>
        </ol>
      </nav>

      <!-- Property Details -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Property Image -->
        <div class="space-y-4">
          <div class="aspect-w-16 aspect-h-12 bg-gray-200 rounded-lg overflow-hidden">
            <img src="../' . htmlspecialchars($property['imagem_url']) . '" 
                 alt="' . htmlspecialchars($property['titulo']) . '" 
                 class="w-full h-full object-cover"
                 onerror="this.src=\'../frontend/assets/terreno1.jpeg\'">
          </div>
        </div>

        <!-- Property Info -->
        <div class="space-y-6">
          <div>
            <span class="text-sm text-gray-500">' . htmlspecialchars($property['titulo']) . '</span>
            <h1 class="text-4xl md:text-5xl font-bold mb-3">' . htmlspecialchars($property['titulo']) . '</h1>
            <p class="text-xl text-gray-600">' . htmlspecialchars($property['endereco']) . '</p>
          </div>

          <div class="bg-white p-6 rounded-lg shadow-sm border">
            <h2 class="text-2xl font-bold mb-4">Detalhes da Propriedade</h2>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <span class="text-sm text-gray-500">Preço</span>
                <p class="text-2xl font-bold text-orange-600">' . $preco_formatado . '</p>
              </div>
              <div>
                <span class="text-sm text-gray-500">Acres</span>
                <p class="text-lg font-semibold">' . htmlspecialchars($property['acres']) . '</p>
              </div>
              <div>
                <span class="text-sm text-gray-500">Parcel</span>
                <p class="text-lg font-semibold">' . htmlspecialchars($property['parcel']) . '</p>
              </div>
              <div>
                <span class="text-sm text-gray-500">Status</span>
                <p class="text-lg font-semibold text-green-600">Disponível</p>
              </div>
            </div>
          </div>

          <div class="bg-white p-6 rounded-lg shadow-sm border">
            <h2 class="text-2xl font-bold mb-4">Descrição</h2>
            <p class="text-gray-700 leading-relaxed">' . nl2br(htmlspecialchars($property['descricao'])) . '</p>
          </div>

          <div class="flex space-x-4">
            <button class="bg-orange-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-orange-700 transition-colors">
              Comprar Agora
            </button>
            <button class="border border-orange-600 text-orange-600 px-8 py-3 rounded-lg font-semibold hover:bg-orange-50 transition-colors">
              Mais Informações
            </button>
          </div>
        </div>
      </div>

      <!-- Map Section -->
      <div class="mt-12">
        <h2 class="text-3xl font-bold mb-6">Localização</h2>
        <div class="bg-white p-6 rounded-lg shadow-sm border">
          <div id="map" class="h-96 rounded-lg"></div>
        </div>
      </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div>
            <h3 class="text-2xl font-bold mb-4">Orange Lands USA</h3>
            <p class="text-gray-400">Especialistas em propriedades e terrenos nos Estados Unidos.</p>
          </div>
          <div>
            <h4 class="text-lg font-semibold mb-4">Links Rápidos</h4>
            <ul class="space-y-2">
              <li><a href="/" class="text-gray-400 hover:text-white">Início</a></li>
              <li><a href="/#terrenos" class="text-gray-400 hover:text-white">Terrenos</a></li>
              <li><a href="/#mapa" class="text-gray-400 hover:text-white">Mapa</a></li>
              <li><a href="/#leilao" class="text-gray-400 hover:text-white">Leilão</a></li>
            </ul>
          </div>
          <div>
            <h4 class="text-lg font-semibold mb-4">Contato</h4>
            <p class="text-gray-400">Email: contato@orangelands.com</p>
            <p class="text-gray-400">Telefone: +1 (555) 123-4567</p>
          </div>
        </div>
        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
          <p>&copy; 2024 Orange Lands USA. Todos os direitos reservados.</p>
        </div>
      </div>
    </footer>
  </div>

  <script>
    // Inicializar mapa
    const map = L.map(\'map\').setView([28.5383, -81.3792], 10);
    
    L.tileLayer(\'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png\', {
      attribution: \'© OpenStreetMap contributors\'
    }).addTo(map);
    
    // Adicionar marcador para a propriedade
    const marker = L.marker([28.5383, -81.3792]).addTo(map);
    marker.bindPopup(\'<b>' . htmlspecialchars($property['titulo']) . '</b><br>' . htmlspecialchars($property['endereco']) . '\').openPopup();
  </script>
</body>
</html>';

    return $html;
}

// Função para gerar arquivo HTML para uma propriedade específica
function generatePropertyFile($property_id) {
    try {
        $db = getDB();
        
        $stmt = $db->prepare("
            SELECT 
                id,
                titulo,
                endereco,
                acres,
                parcel,
                preco,
                descricao,
                imagem_url
            FROM propriedades 
            WHERE id = ? AND isDeleted = FALSE
        ");
        
        $stmt->bind_param("i", $property_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $slug = generateSlug($row['titulo']);
            $html_file = '../frontend/properties/' . $slug . '.html';
            
            $html_content = generatePropertyHTML($row);
            
            if (file_put_contents($html_file, $html_content)) {
                return ['success' => true, 'message' => "Arquivo HTML criado: $slug.html"];
            } else {
                return ['success' => false, 'message' => "Erro ao criar arquivo HTML"];
            }
        } else {
            return ['success' => false, 'message' => "Propriedade não encontrada"];
        }
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => "Erro: " . $e->getMessage()];
    }
}

// Se chamado via POST com property_id
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $property_id = $input['property_id'] ?? null;
    
    if ($property_id) {
        $result = generatePropertyFile($property_id);
        header('Content-Type: application/json');
        echo json_encode($result);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'ID da propriedade não fornecido']);
    }
} else {
    echo "Este script deve ser chamado via POST com property_id";
}
?>
