<?php
/**
 * Página Direta de Propriedades - Orange Lands USA
 * Funciona diretamente no servidor de desenvolvimento PHP
 */

// Log de debug
error_log("DEBUG: properties-direct.php executado");

// Forçar Content-Type correto
header('Content-Type: text/html; charset=utf-8');

// Headers para evitar cache
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Função para gerar slug
function generateSlug($title) {
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

// Função para buscar propriedade por slug no banco
function findPropertyBySlug($slug) {
    try {
        require_once 'config/db-properties.php';
        $db = getDBProperties();
        
        $stmt = $db->prepare("SELECT id FROM propriedades WHERE LOWER(REPLACE(REPLACE(REPLACE(titulo, ' ', '-'), '.', ''), ',', '')) = ?");
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['id'];
        }
        
        // Tentar busca mais flexível
        $stmt2 = $db->prepare("SELECT id, titulo FROM propriedades");
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        
        while ($row = $result2->fetch_assoc()) {
            $generatedSlug = generateSlug($row['titulo']);
            if ($generatedSlug === $slug) {
                return $row['id'];
            }
        }
        
        return null;
    } catch (Exception $e) {
        error_log("Erro ao buscar propriedade por slug: " . $e->getMessage());
        return null;
    }
}

// Extrair o nome da propriedade da URL
$request_uri = $_SERVER['REQUEST_URI'];
$property_name = '';

error_log("DEBUG: Request URI: " . $request_uri);

if (preg_match('/\/properties\/([^\/]+)\.html$/', $request_uri, $matches)) {
    $property_name = $matches[1];
    error_log("DEBUG: Nome extraído da URL: " . $property_name);
} elseif (preg_match('/\/properties\/([^\/]+)$/', $request_uri, $matches)) {
    $property_name = $matches[1];
    error_log("DEBUG: Nome extraído da URL (sem .html): " . $property_name);
}

// Se não encontrou na URL, tentar por parâmetro GET
if (empty($property_name)) {
    $property_name = $_GET['slug'] ?? '';
    error_log("DEBUG: Nome do parâmetro GET slug: " . $property_name);
}

// Se ainda não encontrou, tentar por ID
$property_id = $_GET['id'] ?? '';

if (empty($property_id) && !empty($property_name)) {
    // Buscar propriedade por slug no banco de dados
    $property_id = findPropertyBySlug($property_name);
    if ($property_id) {
        error_log("DEBUG: ID encontrado no banco: " . $property_id);
    } else {
        error_log("DEBUG: Nome não encontrado no banco: " . $property_name);
    }
}

error_log("DEBUG: ID final da propriedade: " . $property_id);

if (empty($property_id)) {
    error_log("ERROR: Nenhum ID de propriedade encontrado");
    http_response_code(404);
    echo '<h1>Propriedade não encontrada</h1>';
    echo '<p>A propriedade solicitada não foi encontrada no sistema.</p>';
    echo '<p>URL solicitada: ' . htmlspecialchars($request_uri) . '</p>';
    echo '<p>Nome da propriedade: ' . htmlspecialchars($property_name) . '</p>';
    echo '<p>ID da propriedade: ' . htmlspecialchars($property_id) . '</p>';
    echo '<p><a href="/test-refresh.html">← Voltar ao Teste</a></p>';
    exit;
}

// Incluir configuração do banco
require_once 'config/db-properties.php';

try {
    $db = getDBProperties();
    error_log("DEBUG: Conexão com banco estabelecida");
    
    // Buscar propriedade por ID
    $stmt = $db->prepare("SELECT * FROM propriedades WHERE id = ?");
    $stmt->bind_param("i", $property_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        error_log("ERROR: Propriedade não encontrada no banco - ID: " . $property_id);
        http_response_code(404);
        echo '<h1>Propriedade não encontrada</h1>';
        echo '<p>A propriedade solicitada não foi encontrada no sistema.</p>';
        echo '<p>ID da propriedade: ' . htmlspecialchars($property_id) . '</p>';
        echo '<p><a href="/test-refresh.html">← Voltar ao Teste</a></p>';
        exit;
    }
    
    $property = $result->fetch_assoc();
    $stmt->close();
    
    error_log("DEBUG: Propriedade encontrada: " . $property['titulo']);
    
} catch (Exception $e) {
    error_log("ERROR: Erro ao buscar propriedade: " . $e->getMessage());
    http_response_code(500);
    echo '<h1>Erro interno do servidor</h1>';
    echo '<p>Erro ao buscar propriedade: ' . $e->getMessage() . '</p>';
    echo '<p><a href="/test-refresh.html">← Voltar ao Teste</a></p>';
    exit;
}

// Função generateSlug já declarada acima

$property_slug = generateSlug($property['titulo']);

// Calcular valores de pagamento
$price = floatval($property['preco']);
$discount = $price * 0.06;
$finalPrice = $price - $discount;
$downPayment = $price * 0.20;
$financedAmount = $price - $downPayment;
$monthlyPayment = ($financedAmount * 1.0899) / 36;

// Determinar coordenadas baseado na cidade
function getCityCoordinates($address) {
    $cities = [
        'sebring' => [27.495, -81.441],
        'lake placid' => [27.295, -81.370],
        'interlachen' => [29.623, -81.889],
        'crescent city' => [29.442, -81.510],
        'satsuma' => [29.543, -81.611],
        'georgetown' => [29.391, -81.627],
        'vineland' => [28.549, -81.372]
    ];
    
    $address_lower = strtolower($address);
    foreach ($cities as $city => $coords) {
        if (strpos($address_lower, $city) !== false) {
            return $coords;
        }
    }
    
    return [28.1, -81.6]; // Coordenadas padrão da Flórida
}

$coordinates = getCityCoordinates($property['endereco']);

error_log("DEBUG: Renderizando HTML para propriedade ID: " . $property_id);
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo htmlspecialchars($property['titulo']); ?> — Orange Lands USA</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <style>
    #map{height:380px}
    @media (max-width: 768px) {
      #map{height:300px}
    }
    .property-hero {
      background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
    }
    .map-controls {
      position: absolute;
      top: 10px;
      right: 10px;
      z-index: 1000;
      background: white;
      border-radius: 8px;
      padding: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .map-controls button {
      display: block;
      width: 100%;
      margin-bottom: 5px;
      padding: 6px 12px;
      border: 1px solid #e5e7eb;
      border-radius: 6px;
      background: white;
      cursor: pointer;
      font-size: 12px;
      transition: all 0.2s;
    }
    .map-controls button:hover {
      background: #f97316;
      color: white;
      border-color: #f97316;
    }
    .map-controls button:last-child {
      margin-bottom: 0;
    }
    .property-feature {
      transition: all 0.2s ease-in-out;
    }
    .property-feature:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-900">
  <!-- Header -->
  <header class="bg-white border-b sticky top-0 z-40">
    <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
      <a href="../frontend/index.html" class="flex items-center gap-3 font-bold text-lg hover:text-orange-600 transition-colors">
        <img src="../frontend/assets/logo.png" class="h-7 w-7 object-contain" alt="Orange Lands USA">
        <span>Orange Lands USA</span>
      </a>
      <a href="../frontend/index.html#terrenos" class="text-sm text-orange-600 hover:underline hover:text-orange-700 transition-colors">← Voltar aos terrenos</a>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="property-hero text-white">
    <div class="max-w-6xl mx-auto px-4 py-12">
      <nav class="text-sm text-orange-100 mb-4">
        <a href="../frontend/index.html" class="hover:text-white transition-colors">Início</a> 
        <span class="mx-2">·</span> 
        <span><?php echo htmlspecialchars($property['titulo']); ?></span>
      </nav>
      <h1 class="text-4xl md:text-5xl font-bold mb-3"><?php echo htmlspecialchars($property['titulo']); ?></h1>
      <p class="text-xl text-orange-100 mb-2"><?php echo htmlspecialchars($property['endereco']); ?></p>
      <p class="text-lg text-orange-200">Área: <?php echo $property['acres']; ?> acres</p>
    </div>
  </section>

  <main class="max-w-6xl mx-auto px-4 py-8">
    <!-- Main Image -->
    <div class="rounded-3xl overflow-hidden border bg-white shadow-lg mb-8">
      <?php if (!empty($property['imagem_url'])): ?>
        <img src="serve-image.php?path=<?php echo urlencode($property['imagem_url']); ?>" 
             alt="<?php echo htmlspecialchars($property['titulo']); ?>" 
             class="w-full max-h-[500px] object-cover">
      <?php else: ?>
        <img src="../frontend/assets/terreno1.jpeg" 
             alt="<?php echo htmlspecialchars($property['titulo']); ?>" 
             class="w-full max-h-[500px] object-cover">
      <?php endif; ?>
    </div>

    <!-- Property Details Grid -->
    <div class="grid lg:grid-cols-3 gap-8">
      <!-- Main Info -->
      <div class="lg:col-span-2 space-y-6">
        <!-- Highlights -->
        <section class="property-feature rounded-2xl border bg-white p-6 shadow-sm">
          <h2 class="text-2xl font-bold text-gray-900 mb-4">Destaques da Propriedade</h2>
          <div class="grid sm:grid-cols-2 gap-4">
            <div class="space-y-3">
              <div class="flex items-center gap-3">
                <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                <span class="text-gray-700">Lote residencial na Flórida</span>
              </div>
              <div class="flex items-center gap-3">
                <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                <span class="text-gray-700">Área de <?php echo $property['acres']; ?> acres</span>
              </div>
              <div class="flex items-center gap-3">
                <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                <span class="text-gray-700">Localização privilegiada</span>
              </div>
            </div>
            <div class="space-y-3">
              <div class="flex items-center gap-3">
                <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                <span class="text-gray-700">Fácil acesso às rodovias</span>
              </div>
              <div class="flex items-center gap-3">
                <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                <span class="text-gray-700">Próximo a shopping centers</span>
              </div>
              <div class="flex items-center gap-3">
                <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                <span class="text-gray-700">Escolas nas proximidades</span>
              </div>
            </div>
          </div>
        </section>

        <!-- Description -->
        <section class="property-feature rounded-2xl border bg-white p-6 shadow-sm">
          <h2 class="text-2xl font-bold text-gray-900 mb-4">Descrição</h2>
          <p class="text-gray-700 leading-relaxed">
            <?php echo htmlspecialchars($property['descricao'] ?: 'Excelente terreno localizado na Flórida, oferecendo uma localização privilegiada com fácil acesso às principais rodovias, próximo a shopping centers, escolas e todas as comodidades necessárias para uma vida confortável.'); ?>
          </p>
        </section>

        <!-- Features -->
        <section class="property-feature rounded-2xl border bg-white p-6 shadow-sm">
          <h2 class="text-2xl font-bold text-gray-900 mb-4">Características</h2>
          <div class="grid sm:grid-cols-2 gap-4">
            <div class="space-y-3">
              <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                <span class="text-gray-700">Área: <?php echo $property['acres']; ?> acres</span>
              </div>
              <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                <span class="text-gray-700">Zona: Residencial</span>
              </div>
              <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                <span class="text-gray-700">Topografia: Plana</span>
              </div>
            </div>
            <div class="space-y-3">
              <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                <span class="text-gray-700">Acesso: Público</span>
              </div>
              <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                <span class="text-gray-700">Serviços: Disponíveis</span>
              </div>
              <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                <span class="text-gray-700">Segurança: Alta</span>
              </div>
            </div>
          </div>
        </section>
      </div>

      <!-- Sidebar -->
      <div class="space-y-6">
        <!-- Quick Actions -->
        <section class="property-feature rounded-2xl border bg-white p-6 shadow-sm">
          <h2 class="text-xl font-bold text-gray-900 mb-4">Ações Rápidas</h2>
          <div class="space-y-3">
            <a class="w-full px-4 py-3 rounded-xl bg-orange-600 text-white text-center font-medium hover:bg-orange-700 transition-colors block" 
               href="https://wa.me/14074210074?text=Olá! Tenho interesse no terreno <?php echo urlencode($property['titulo']); ?>, <?php echo urlencode($property['endereco']); ?>. Pode me ajudar?" 
               target="_blank" rel="noopener">
              📱 Falar no WhatsApp
            </a>
            <button onclick="openPurchaseModal()" class="w-full px-4 py-3 rounded-xl border border-orange-300 text-orange-700 text-center font-medium hover:bg-orange-50 transition-colors">
              🛒 Comprar Terreno
            </button>
            <a class="w-full px-4 py-3 rounded-xl border border-gray-300 text-gray-700 text-center font-medium hover:bg-gray-50 transition-colors block" 
               href="../frontend/index.html#leilao">
              💰 Representação em Leilão
            </a>
          </div>
        </section>

        <!-- Map Section -->
        <section class="property-feature rounded-2xl border bg-white p-6 shadow-sm">
          <h2 class="text-xl font-bold text-gray-900 mb-4">Localização no Mapa</h2>
          <div id="map" class="rounded-xl overflow-hidden border relative"></div>
          <div class="map-controls">
            <button id="fitBounds">Ajustar</button>
            <button id="zoomIn">Zoom +</button>
            <button id="zoomOut">Zoom -</button>
          </div>
        </section>

        <!-- Contact Info -->
        <section class="property-feature rounded-2xl border bg-white p-6 shadow-sm">
          <h2 class="text-xl font-bold text-gray-900 mb-4">Entre em Contato</h2>
          <div class="space-y-3 text-sm">
            <div class="flex items-center gap-3">
              <span class="text-orange-600">📧</span>
              <span class="text-gray-700">contato@orangelands.com</span>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-orange-600">📱</span>
              <span class="text-gray-700">+1 (407) 421-0074</span>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-orange-600">📍</span>
              <span class="text-gray-700"><?php echo htmlspecialchars(explode(',', $property['endereco'])[1] ?? 'Flórida'); ?></span>
            </div>
          </div>
        </section>
      </div>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-white border-t mt-16">
    <div class="max-w-6xl mx-auto px-4 py-8 text-center">
      <p class="text-gray-600">© 2025 Orange Lands USA — Especialistas em terrenos na Flórida</p>
      <div class="mt-4 flex justify-center gap-6 text-sm">
        <a href="../frontend/index.html" class="text-orange-600 hover:underline">Início</a>
        <a href="../frontend/index.html#terrenos" class="text-orange-600 hover:underline">Terrenos</a>
        <a href="../frontend/index.html#leilao" class="text-orange-600 hover:underline">Leilão</a>
        <a href="../frontend/index.html#contato" class="text-orange-600 hover:underline">Contato</a>
      </div>
    </div>
  </footer>

  <script>
    // Enhanced map functionality
    const address = "<?php echo addslashes($property['endereco']); ?>";
    const map = L.map('map');
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { 
      maxZoom: 19,
      attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Cache for coordinates
    const coordinateCache = new Map();

    async function geocodeAddress(addr) {
      if (coordinateCache.has(addr)) {
        return coordinateCache.get(addr);
      }

      try {
        const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(addr)}&limit=1`);
        const data = await response.json();
        
        if (data && data[0]) {
          const coords = [parseFloat(data[0].lat), parseFloat(data[0].lon)];
          coordinateCache.set(addr, coords);
          return coords;
        }
      } catch (error) {
        console.warn('Geocoding failed for:', addr, error);
      }
      
      return null;
    }

    const CITY_FALLBACK = [
      { name: 'Sebring', lat: 27.495, lon: -81.441 },
      { name: 'Lake Placid', lat: 27.295, lon: -81.370 },
      { name: 'Interlachen', lat: 29.623, lon: -81.889 },
      { name: 'Crescent City', lat: 29.442, lon: -81.510 },
      { name: 'Satsuma', lat: 29.543, lon: -81.611 },
      { name: 'Georgetown', lat: 29.391, lon: -81.627 },
      { name: 'Vineland', lat: 28.549, lon: -81.372 }
    ];

    function fallbackCoords(addr) {
      for (const c of CITY_FALLBACK) {
        if (addr.toLowerCase().includes(c.name.toLowerCase())) {
          return [c.lat, c.lon];
        }
      }
      return [28.1, -81.6];
    }

    // Initialize map
    (async () => {
      let coords = await geocodeAddress(address);
      
      if (!coords) {
        coords = fallbackCoords(address);
      }
      
      map.setView(coords, 15);
      
      // Add marker
      const marker = L.marker(coords).addTo(map);
      marker.bindPopup(`<b><?php echo addslashes($property['titulo']); ?></b><br>${address}`).openPopup();
      
      // Fit bounds to marker
      const bounds = L.latLngBounds(coords);
      map.fitBounds(bounds, { padding: [20, 20] });
    })();

    // Map controls
    document.getElementById('fitBounds').addEventListener('click', () => {
      const coords = [<?php echo $coordinates[0]; ?>, <?php echo $coordinates[1]; ?>];
      const bounds = L.latLngBounds(coords);
      map.fitBounds(bounds, { padding: [20, 20] });
    });

    document.getElementById('zoomIn').addEventListener('click', () => {
      map.zoomIn();
    });

    document.getElementById('zoomOut').addEventListener('click', () => {
      map.zoomOut();
    });

    // Modal functions
    function openPurchaseModal() {
      const modal = document.getElementById('purchaseModal');
      if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        
        // Preencher informações da propriedade
        document.getElementById('propertyTitle').textContent = '<?php echo addslashes($property['titulo']); ?>';
        document.getElementById('propertyAddress').textContent = '<?php echo addslashes($property['endereco']); ?>';
        document.getElementById('propertyPrice').textContent = '$<?php echo number_format($property['preco'], 0, ',', '.'); ?>';
        document.getElementById('propertyAcres').textContent = '<?php echo $property['acres']; ?> acres';
        
        // Calcular valores
        const price = <?php echo $property['preco']; ?>;
        const discount = price * 0.06;
        const finalPrice = price - discount;
        const downPayment = price * 0.20;
        const financedAmount = price - downPayment;
        const monthlyPayment = (financedAmount * 1.0899) / 36;
        
        document.getElementById('originalPrice').textContent = `$${price.toLocaleString()}`;
        document.getElementById('discountAmount').textContent = `$${discount.toLocaleString()}`;
        document.getElementById('finalPrice').textContent = `$${finalPrice.toLocaleString()}`;
        document.getElementById('downPaymentAmount').textContent = `$${downPayment.toLocaleString()}`;
        document.getElementById('financedAmount').textContent = `$${financedAmount.toLocaleString()}`;
        document.getElementById('monthlyPayment').textContent = `$${monthlyPayment.toFixed(0)}`;
      }
    }

    function closePurchaseModal() {
      const modal = document.getElementById('purchaseModal');
      if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = 'auto';
      }
    }

    function contactConsultant() {
      closePurchaseModal();
      
      // Redirecionar para a página principal com mensagem pré-preenchida
      const message = `Olá! Gostaria de saber mais sobre o terreno <?php echo addslashes($property['titulo']); ?> (<?php echo addslashes($property['endereco']); ?>).

Preço: $<?php echo number_format($property['preco'], 0, ',', '.'); ?>
Acres: <?php echo $property['acres']; ?> acres

Interesso-me pelas opções de pagamento à vista (com desconto de 6%) ou financiamento parcelado (20% entrada, 36x).

Por favor, entre em contato para mais detalhes.`;
      
      // Salvar mensagem no localStorage
      localStorage.setItem('propertyMessage', message);
      
      // Redirecionar para a página principal
      window.location.href = `../frontend/index.html#contato`;
    }

    // Fechar modal ao clicar fora
    document.addEventListener('click', (e) => {
      const modal = document.getElementById('purchaseModal');
      if (e.target === modal) {
        closePurchaseModal();
      }
    });

    // Fechar modal com ESC
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closePurchaseModal();
      }
    });
  </script>

  <!-- Modal de Compra -->
  <div id="purchaseModal" class="fixed inset-0 bg-black bg-opacity-50 z-[9999] hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
      <div class="p-6 border-b">
        <div class="flex items-center justify-between">
          <h2 class="text-2xl font-bold text-gray-900">Comprar Terreno</h2>
          <button onclick="closePurchaseModal()" class="text-orange-400 hover:text-orange-600 text-2xl">&times;</button>
        </div>
        <div class="mt-4 p-4 bg-gray-50 rounded-lg">
          <h3 class="font-semibold text-lg" id="propertyTitle"><?php echo htmlspecialchars($property['titulo']); ?></h3>
          <p class="text-gray-600" id="propertyAddress"><?php echo htmlspecialchars($property['endereco']); ?></p>
          <p class="text-gray-700" id="propertyAcres"><?php echo $property['acres']; ?> acres</p>
        </div>
      </div>
      
      <div class="p-6">
        <h3 class="text-lg font-semibold mb-4">Opções de Pagamento</h3>
        
        <!-- Opção 1: Pagamento à Vista -->
        <div class="mb-6 p-4 border-2 border-green-200 rounded-lg bg-green-50">
          <div class="flex items-center justify-between mb-3">
            <h4 class="text-lg font-semibold text-green-800">Pagamento à Vista</h4>
            <span class="text-sm text-green-600 font-medium">Economia de 6%</span>
          </div>
          <div class="space-y-2">
            <div class="flex justify-between">
              <span>Preço original:</span>
              <span id="originalPrice" class="font-semibold">$<?php echo number_format($property['preco'], 0, ',', '.'); ?></span>
            </div>
            <div class="flex justify-between">
              <span>Desconto (6%):</span>
              <span id="discountAmount" class="text-green-600 font-semibold">$<?php echo number_format($discount, 0, ',', '.'); ?></span>
            </div>
            <div class="flex justify-between text-lg font-bold text-green-800">
              <span>Preço final:</span>
              <span id="finalPrice">$<?php echo number_format($finalPrice, 0, ',', '.'); ?></span>
            </div>
          </div>
          <button class="w-full mt-4 px-4 py-3 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors">
            Comprar à Vista
          </button>
        </div>
        
        <!-- Opção 2: Financiamento Parcelado -->
        <div class="mb-6 p-4 border-2 border-blue-200 rounded-lg bg-blue-50">
          <div class="flex items-center justify-between mb-3">
            <h4 class="text-lg font-semibold text-blue-800">Financiamento Parcelado</h4>
            <span class="text-sm text-blue-600 font-medium">3 anos • 20% entrada</span>
          </div>
          <div class="space-y-2">
            <div class="flex justify-between">
              <span>Preço do terreno:</span>
              <span id="propertyPrice" class="font-semibold">$<?php echo number_format($property['preco'], 0, ',', '.'); ?></span>
            </div>
            <div class="flex justify-between">
              <span>Entrada (20%):</span>
              <span id="downPaymentAmount" class="font-semibold">$<?php echo number_format($downPayment, 0, ',', '.'); ?></span>
            </div>
            <div class="flex justify-between">
              <span>Valor financiado:</span>
              <span id="financedAmount" class="font-semibold">$<?php echo number_format($financedAmount, 0, ',', '.'); ?></span>
            </div>
            <div class="flex justify-between">
              <span>Parcelas (36x):</span>
              <span id="monthlyPayment" class="text-blue-600 font-semibold">$<?php echo number_format($monthlyPayment, 0, ',', '.'); ?></span>
            </div>
            <div class="flex justify-between">
              <span>Taxa de juros:</span>
              <span class="text-sm text-gray-600">8.99% ao ano</span>
            </div>
          </div>
          <button class="w-full mt-4 px-4 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
            Financiar Terreno
          </button>
        </div>
        
        <!-- Informações de Contato -->
        <div class="p-4 bg-orange-50 border border-orange-200 rounded-lg">
          <h4 class="font-semibold text-orange-800 mb-2">Precisa de ajuda?</h4>
          <p class="text-sm text-orange-700 mb-3">Nossa equipe está pronta para ajudar você a escolher a melhor opção de pagamento.</p>
          <div class="flex gap-2">
            <button onclick="contactConsultant()" class="flex-1 px-4 py-2 bg-orange-600 text-white text-center font-medium rounded-lg hover:bg-orange-700 transition-colors">
              Falar com Consultor
            </button>
            <a href="https://wa.me/14074210074" target="_blank" class="flex-1 px-4 py-2 border border-orange-300 text-orange-700 text-center font-medium rounded-lg hover:bg-orange-50 transition-colors">
              WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
