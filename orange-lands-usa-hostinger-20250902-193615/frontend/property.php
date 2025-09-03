<?php
// Headers CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Desabilitar cache do navegador para desenvolvimento
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
header('ETag: "' . md5(time()) . '"');

// Configuração do backend
$BACKEND_URL = 'http://localhost:8000';

// Função para buscar propriedade por slug
function getPropertyBySlug($slug) {
    global $BACKEND_URL;
    
    try {
        $response = file_get_contents($BACKEND_URL . '/api/listar.php');
        $data = json_decode($response, true);
        
        if ($data['success']) {
            foreach ($data['data']['propriedades'] as $prop) {
                if ($prop['slug'] === $slug) {
                    return $prop;
                }
            }
        }
    } catch (Exception $e) {
        error_log('Erro ao buscar propriedade: ' . $e->getMessage());
    }
    
    return null;
}

// Obter slug da URL
$slug = $_GET['slug'] ?? '';
$property = getPropertyBySlug($slug);

// Se não encontrar a propriedade, redirecionar para 404
if (!$property) {
    http_response_code(404);
    echo '<!DOCTYPE html><html><head><title>Propriedade não encontrada</title></head><body><h1>Propriedade não encontrada</h1><p><a href="/">Voltar ao início</a></p></body></html>';
    exit;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta http-equiv="Expires" content="0">
  <title><?= htmlspecialchars($property['titulo']) ?> — Orange Lands USA</title>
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
      <a href="../index.html" class="flex items-center gap-3 font-bold text-lg hover:text-orange-600 transition-colors">
        <img src="../assets/logo.png" class="h-7 w-7 object-contain" alt="Orange Lands USA">
        <span>Orange Lands USA</span>
      </a>
      <a href="../index.html#terrenos" class="text-sm text-orange-600 hover:underline hover:text-orange-700 transition-colors">← Voltar aos terrenos</a>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="property-hero text-white">
    <div class="max-w-6xl mx-auto px-4 py-12">
      <nav class="text-sm text-orange-100 mb-4">
        <a href="../index.html" class="hover:text-white transition-colors">Início</a> 
        <span class="mx-2">·</span> 
        <span><?= htmlspecialchars($property['titulo']) ?></span>
      </nav>
      <h1 class="text-4xl md:text-5xl font-bold mb-3"><?= htmlspecialchars($property['titulo']) ?></h1>
      <p class="text-xl text-orange-100 mb-2"><?= htmlspecialchars($property['endereco']) ?></p>
      <p class="text-lg text-orange-200">Parcel: <?= htmlspecialchars($property['parcel']) ?></p>
    </div>
  </section>

  <main class="max-w-6xl mx-auto px-4 py-8">
    <!-- Main Image -->
    <div class="rounded-3xl overflow-hidden border bg-white shadow-lg mb-8">
      <img src="<?= htmlspecialchars($property['imagem_url'] ?? '../assets/terreno1.jpeg') ?>" 
           alt="<?= htmlspecialchars($property['titulo']) ?>" 
           class="w-full max-h-[500px] object-cover"
           onerror="this.src='../assets/terreno1.jpeg'">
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
                <span class="text-gray-700">Área de <?= htmlspecialchars($property['acres']) ?> acres</span>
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
            <?= nl2br(htmlspecialchars($property['descricao'])) ?>
          </p>
        </section>

        <!-- Features -->
        <section class="property-feature rounded-2xl border bg-white p-6 shadow-sm">
          <h2 class="text-2xl font-bold text-gray-900 mb-4">Características</h2>
          <div class="grid sm:grid-cols-2 gap-4">
            <div class="space-y-3">
              <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                <span class="text-gray-700">Área: <?= htmlspecialchars($property['acres']) ?> acres</span>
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
               href="https://wa.me/14074210074?text=Olá! Tenho interesse no terreno <?= urlencode($property['titulo']) ?>, <?= urlencode($property['endereco']) ?>. Pode me ajudar?" 
               target="_blank" rel="noopener">
              📱 Falar no WhatsApp
            </a>
            <button onclick="openPurchaseModal()" class="w-full px-4 py-3 rounded-xl border border-orange-300 text-orange-700 text-center font-medium hover:bg-orange-50 transition-colors">
              🛒 Comprar Terreno
            </button>
            <a class="w-full px-4 py-3 rounded-xl border border-gray-300 text-gray-700 text-center font-medium hover:bg-gray-50 transition-colors block" 
               href="../index.html#leilao">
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
              <span class="text-gray-700">Sebring, FL</span>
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
        <a href="../index.html" class="text-orange-600 hover:underline">Início</a>
        <a href="../index.html#terrenos" class="text-orange-600 hover:underline">Terrenos</a>
        <a href="../index.html#leilao" class="text-orange-600 hover:underline">Leilão</a>
        <a href="../index.html#contato" class="text-orange-600 hover:underline">Contato</a>
      </div>
    </div>
  </footer>

  <script>
    // Dados da propriedade para JavaScript
    const property = <?= json_encode($property) ?>;
    
    // Enhanced map functionality
    const address = property.endereco;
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
      { name: 'Georgetown', lat: 29.391, lon: -81.627 }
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
      if (!coords) coords = fallbackCoords(address);
      
      map.setView(coords, 15);
      
      const marker = L.marker(coords).addTo(map);
      marker.bindPopup(`
        <div class="p-2">
          <strong class="text-orange-600">${property.titulo}</strong><br/>
          <span class="text-sm">${property.endereco}</span><br/>
          <span class="text-xs text-gray-600">Preço: ${property.preco_formatado}</span>
        </div>
      `);
      
      // Add a circle to show approximate property boundaries
      L.circle(coords, {
        color: '#f97316',
        fillColor: '#f97316',
        fillOpacity: 0.1,
        radius: 100
      }).addTo(map);
    })();

    // Map controls
    document.getElementById('fitBounds').addEventListener('click', () => {
      const coords = [27.295, -81.37];
      map.setView(coords, 15);
    });

    document.getElementById('zoomIn').addEventListener('click', () => {
      map.zoomIn();
    });

    document.getElementById('zoomOut').addEventListener('click', () => {
      map.zoomOut();
    });

    // Performance optimizations
    let resizeTimeout;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimeout);
      resizeTimeout = setTimeout(() => {
        map.invalidateSize();
      }, 250);
    });

    // Modal de compra
    function openPurchaseModal() {
      const modal = document.getElementById('purchaseModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        // Preencher informações da propriedade
        document.getElementById('propertyTitle').textContent = property.titulo;
        document.getElementById('propertyAddress').textContent = property.endereco;
        document.getElementById('propertyPrice').textContent = property.preco_formatado;
        document.getElementById('propertyParcel').textContent = property.parcel;
        document.getElementById('propertyAcres').textContent = property.acres + ' acres';
        
        // Calcular valores
        const price = parseFloat(property.preco);
        const discount = price * 0.06;
        const finalPrice = price - discount;
        const downPayment = price * 0.20;
        const financedAmount = price - downPayment;
        const monthlyPayment = (financedAmount * 1.0899) / 36;
        
        document.getElementById('originalPrice').textContent = `$${price.toLocaleString()}`;
        document.getElementById('propertyPrice').textContent = `$${price.toLocaleString()}`;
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
        document.body.style.overflow = 'auto';
      }
    }

    function contactConsultant() {
      closePurchaseModal();
      
      // Usar localStorage para passar a mensagem de forma mais segura
      const message = `Olá! Gostaria de saber mais sobre o terreno ${property.titulo} (${property.endereco}).

Preco: ${property.preco_formatado}
Parcel: ${property.parcel}
Acres: ${property.acres} acres

Interesso-me pelas opcoes de pagamento a vista (com desconto de 6%) ou financiamento parcelado (20% entrada, 36x).

Por favor, entre em contato para mais detalhes.`;
      
      // Salvar mensagem no localStorage
      localStorage.setItem('propertyMessage', message);
      
      // Redirecionar para a página principal
      window.location.href = `../index.html#contato`;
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
          <button onclick="closePurchaseModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <div class="mt-4 p-4 bg-gray-50 rounded-lg">
          <h3 class="font-semibold text-lg" id="propertyTitle"><?= htmlspecialchars($property['titulo']) ?></h3>
          <p class="text-gray-600" id="propertyAddress"><?= htmlspecialchars($property['endereco']) ?></p>
          <p class="text-gray-600" id="propertyParcel">Parcel: <?= htmlspecialchars($property['parcel']) ?></p>
          <p class="text-gray-600" id="propertyAcres"><?= htmlspecialchars($property['acres']) ?> acres</p>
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
              <span id="originalPrice" class="font-semibold"><?= htmlspecialchars($property['preco_formatado']) ?></span>
            </div>
            <div class="flex justify-between">
              <span>Desconto (6%):</span>
              <span id="discountAmount" class="text-green-600 font-semibold">$<?= number_format($property['preco'] * 0.06, 0) ?></span>
            </div>
            <div class="flex justify-between text-lg font-bold text-green-800">
              <span>Preço final:</span>
              <span id="finalPrice">$<?= number_format($property['preco'] * 0.94, 0) ?></span>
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
              <span id="propertyPrice" class="font-semibold"><?= htmlspecialchars($property['preco_formatado']) ?></span>
            </div>
            <div class="flex justify-between">
              <span>Entrada (20%):</span>
              <span id="downPaymentAmount" class="font-semibold">$<?= number_format($property['preco'] * 0.20, 0) ?></span>
            </div>
            <div class="flex justify-between">
              <span>Valor financiado:</span>
              <span id="financedAmount" class="font-semibold">$<?= number_format($property['preco'] * 0.80, 0) ?></span>
            </div>
            <div class="flex justify-between">
              <span>Parcelas (36x):</span>
              <span id="monthlyPayment" class="font-semibold">$<?= number_format($property['preco'] * 0.80 / 36, 0) ?></span>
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
            <a href="https://wa.me/14074210074" target="_blank" class="flex-1 px-4 py-2 border border-orange-300 text-orange-700 text-center font-medium hover:bg-orange-50 transition-colors">
              WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
