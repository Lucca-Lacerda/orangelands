const fs = require('fs');
const path = require('path');

// Dados das propriedades
const PROPERTIES = [
  {
    title: "324 Sandpiper St",
    address: "324 Sandpiper St, Lake Placid, FL 33852",
    parcel: "C-20-36-30-140-0180-0170",
    acres: "0.52",
    price: "$15,500",
    note: "Lake Placid — lote residencial",
    image: "terreno1.jpeg",
    city: "Lake Placid",
    state: "Flórida",
    zip: "33852"
  },
  {
    title: "Caribbean St (Interlachen)",
    address: "Caribbean St, Interlachen, FL 32148",
    parcel: "18-10-24-4074-0450-0260",
    acres: "0.23",
    price: "$10,500",
    note: "Interlachen — lote residencial",
    image: "terreno2.jpeg",
    city: "Interlachen",
    state: "Flórida",
    zip: "32148"
  },
  {
    title: "Easy Ln",
    address: "Easy Ln, Crescent City, FL 32189",
    parcel: "13-11-26-8244-0300-0200",
    acres: "0.37",
    price: "$5,500",
    note: "Crescent City — lote residencial",
    image: "terreno3.jpeg",
    city: "Crescent City",
    state: "Flórida",
    zip: "32189"
  },
  {
    title: "408 Mourning Dove Rd",
    address: "408 Mourning Dove Rd, Satsuma, FL 32189",
    parcel: "12-11-26-8240-0120-0050",
    acres: "0.23",
    price: "$11,000",
    note: "Satsuma — lote residencial",
    image: "terreno4.jpeg",
    city: "Satsuma",
    state: "Flórida",
    zip: "32189"
  },
  {
    title: "Adrian Ave (Interlachen)",
    address: "Adrian Ave, Interlachen, FL 32148",
    parcel: "09-10-24-4068-0480-0190",
    acres: "0.24",
    price: "$12,500",
    note: "Interlachen — lote residencial",
    image: "terreno5.jpeg",
    city: "Interlachen",
    state: "Flórida",
    zip: "32148"
  },
  {
    title: "5142 Pueblo Ave",
    address: "5142 Pueblo Ave, Sebring, FL 33872",
    parcel: "C-04-34-28-080-1080-0100",
    acres: "0.23",
    price: "$17,500",
    note: "Sebring — Sun 'n Lake",
    image: "terreno6.jpeg",
    city: "Sebring",
    state: "Flórida",
    zip: "33872"
  },
  {
    title: "Lake Lucy Cir (Interlachen)",
    address: "Lake Lucy Cir, Interlachen, FL 32148",
    parcel: "07-10-24-4211-0040-0140",
    acres: "0.26",
    price: "$10,900",
    note: "Interlachen — lote residencial",
    image: "terreno8.jpeg",
    city: "Interlachen",
    state: "Flórida",
    zip: "32148"
  },
  {
    title: "Delta Ct (Interlachen)",
    address: "Delta Ct, Interlachen, FL 32148",
    parcel: "08-10-24-4215-0340-0440",
    acres: "0.26",
    price: "$10,900",
    note: "Interlachen — lote residencial",
    image: "terreno9.jpeg",
    city: "Interlachen",
    state: "Flórida",
    zip: "32148"
  },
  {
    title: "123 Roebuck St",
    address: "123 Roebuck St, Georgetown, FL 32139",
    parcel: "06-13-27-4910-0060-0440",
    acres: "0.23",
    price: "$10,900",
    note: "Georgetown — lote residencial",
    image: "terreno10.jpeg",
    city: "Georgetown",
    state: "Flórida",
    zip: "32139"
  }
];

// Informações das regiões
const REGION_INFO = {
  'Sebring': {
    description: 'Sun \'n Lake, infraestrutura completa.',
    advantages: [
      'Infraestrutura completa e moderna',
      'Comunidade planejada',
      'Golf e recreação',
      'Segurança e tranquilidade'
    ],
    infrastructure: [
      'Escolas de excelência',
      'Shopping centers',
      'Hospitais especializados',
      'Aeroporto internacional próximo'
    ]
  },
  'Lake Placid': {
    description: 'Muitos lagos, bairros tranquilos.',
    advantages: [
      'Muitos lagos para recreação',
      'Bairros tranquilos e seguros',
      'Custo de vida acessível',
      'Clima subtropical agradável'
    ],
    infrastructure: [
      'Escolas de qualidade',
      'Hospitais próximos',
      'Shopping centers',
      'Aeroporto regional'
    ]
  },
  'Interlachen': {
    description: 'Expansão no condado de Putnam.',
    advantages: [
      'Crescimento econômico',
      'Preços acessíveis',
      'Natureza preservada',
      'Futuro promissor'
    ],
    infrastructure: [
      'Escolas em desenvolvimento',
      'Serviços básicos',
      'Vias de acesso',
      'Comunidade em expansão'
    ]
  },
  'Satsuma': {
    description: 'Próxima ao St. Johns River.',
    advantages: [
      'Próximo ao rio St. Johns',
      'Natureza exuberante',
      'Pesca e recreação',
      'Tranquilidade rural'
    ],
    infrastructure: [
      'Serviços essenciais',
      'Vias de acesso',
      'Comunidade pequena',
      'Conexão com Jacksonville'
    ]
  },
  'Crescent City': {
    description: 'Entre lagos e o rio.',
    advantages: [
      'Entre lagos e rios',
      'Paisagem natural',
      'Recreação aquática',
      'Vida pacífica'
    ],
    infrastructure: [
      'Serviços básicos',
      'Escolas locais',
      'Vias de acesso',
      'Comunidade acolhedora'
    ]
  },
  'Georgetown': {
    description: 'Perto do Lake George.',
    advantages: [
      'Próximo ao Lake George',
      'História rica',
      'Natureza preservada',
      'Cultura local'
    ],
    infrastructure: [
      'Serviços históricos',
      'Escolas tradicionais',
      'Vias de acesso',
      'Turismo local'
    ]
  }
};

// Função para gerar slug
function slugify(text) {
  return text.normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/(^-|-$)/g, '');
}

// Template HTML para cada propriedade
function generatePropertyHTML(property) {
  const region = REGION_INFO[property.city] || REGION_INFO['Sebring'];
  const slug = slugify(property.title);
  
  return `<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>${property.title} — Orange Lands USA</title>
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
        <span>${property.title}</span>
      </nav>
      <h1 class="text-4xl md:text-5xl font-bold mb-3">${property.title}</h1>
      <p class="text-xl text-orange-100 mb-2">${property.city}, ${property.state} ${property.zip}</p>
      <p class="text-lg text-orange-200">Parcel: ${property.parcel}</p>
    </div>
  </section>

  <main class="max-w-6xl mx-auto px-4 py-8">
    <!-- Main Image -->
    <div class="rounded-3xl overflow-hidden border bg-white shadow-lg mb-8">
      <img src="../assets/${property.image}" alt="${property.title}" class="w-full max-h-[500px] object-cover">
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
                <span class="text-gray-700">Lote residencial na ${property.state}</span>
              </div>
              <div class="flex items-center gap-3">
                <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                <span class="text-gray-700">Vias de acesso e energia</span>
              </div>
              <div class="flex items-center gap-3">
                <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                <span class="text-gray-700">Ideal para construir</span>
              </div>
            </div>
            <div class="space-y-3">
              <div class="flex items-center gap-3">
                <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                <span class="text-gray-700">Perfeito para investimento</span>
              </div>
              <div class="flex items-center gap-3">
                <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                <span class="text-gray-700">Bairro tranquilo</span>
              </div>
              <div class="flex items-center gap-3">
                <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                <span class="text-gray-700">${property.note}</span>
              </div>
            </div>
          </div>
        </section>

        <!-- Property Details -->
        <section class="property-feature rounded-2xl border bg-white p-6 shadow-sm">
          <h2 class="text-2xl font-bold text-gray-900 mb-4">Detalhes Técnicos</h2>
          <div class="grid sm:grid-cols-2 gap-6">
            <div>
              <h3 class="font-semibold text-gray-700 mb-2">Informações Básicas</h3>
              <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                  <span class="text-gray-600">Endereço:</span>
                  <span class="font-medium">${property.address.split(',')[0]}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Cidade:</span>
                  <span class="font-medium">${property.city}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Estado:</span>
                  <span class="font-medium">${property.state}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">CEP:</span>
                  <span class="font-medium">${property.zip}</span>
                </div>
              </div>
            </div>
            <div>
              <h3 class="font-semibold text-gray-700 mb-2">Especificações</h3>
              <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                  <span class="text-gray-600">Parcel ID:</span>
                  <span class="font-medium">${property.parcel}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Área:</span>
                  <span class="font-medium text-orange-600">${property.acres} acres</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Preço:</span>
                  <span class="font-medium text-green-600">${property.price}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Tipo:</span>
                  <span class="font-medium">Lote residencial</span>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Location Info -->
        <section class="property-feature rounded-2xl border bg-white p-6 shadow-sm">
          <h2 class="text-2xl font-bold text-gray-900 mb-4">Sobre ${property.city}</h2>
          <p class="text-gray-700 mb-4">
            ${region.description}
          </p>
          <div class="grid sm:grid-cols-2 gap-4 text-sm">
            <div>
              <h4 class="font-semibold text-gray-700 mb-2">Vantagens da Região</h4>
              <ul class="space-y-1 text-gray-600">
                ${region.advantages.map(adv => `<li>• ${adv}</li>`).join('')}
              </ul>
            </div>
            <div>
              <h4 class="font-semibold text-gray-700 mb-2">Infraestrutura</h4>
              <ul class="space-y-1 text-gray-600">
                ${region.infrastructure.map(infra => `<li>• ${infra}</li>`).join('')}
              </ul>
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
               href="https://wa.me/14074210074?text=Olá! Tenho interesse no terreno ${property.title}, ${property.city}. Pode me ajudar?" 
               target="_blank" rel="noopener">
              📱 Falar no WhatsApp
            </a>
            <a class="w-full px-4 py-3 rounded-xl border border-orange-300 text-orange-700 text-center font-medium hover:bg-orange-50 transition-colors block" 
               href="https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(property.address)}" 
               target="_blank" rel="noopener">
              🗺️ Abrir no Google Maps
            </a>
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
      <p class="text-gray-600">© 2025 Orange Lands USA — Especialistas em terrenos na ${property.state}</p>
      <div class="mt-4 flex justify-center gap-6 text-sm">
        <a href="../index.html" class="text-orange-600 hover:underline">Início</a>
        <a href="../index.html#terrenos" class="text-orange-600 hover:underline">Terrenos</a>
        <a href="../index.html#leilao" class="text-orange-600 hover:underline">Leilão</a>
        <a href="../index.html#contato" class="text-orange-600 hover:underline">Contato</a>
      </div>
    </div>
  </footer>

  <script>
    // Enhanced map functionality
    const address = "${property.address}";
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
        const response = await fetch(\`https://nominatim.openstreetmap.org/search?format=json&q=\${encodeURIComponent(addr)}&limit=1\`);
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
      marker.bindPopup(\`
        <div class="p-2">
          <strong class="text-orange-600">${property.title}</strong><br/>
          <span class="text-sm">${property.city}, ${property.state} ${property.zip}</span><br/>
          <span class="text-xs text-gray-600">Preço: ${property.price}</span>
        </div>
      \`);
      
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
      const coords = fallbackCoords(address);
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
  </script>
</body>
</html>`;
}

// Gerar todas as páginas
function generateAllProperties() {
  const propertiesDir = path.join(__dirname, 'properties');
  
  // Criar diretório se não existir
  if (!fs.existsSync(propertiesDir)) {
    fs.mkdirSync(propertiesDir, { recursive: true });
  }

  PROPERTIES.forEach(property => {
    const slug = slugify(property.title);
    const filename = `${slug}.html`;
    const filepath = path.join(propertiesDir, filename);
    
    const html = generatePropertyHTML(property);
    
    fs.writeFileSync(filepath, html, 'utf8');
    console.log(`✅ Gerado: ${filename}`);
  });
  
  console.log(`\n🎉 Todas as ${PROPERTIES.length} páginas foram geradas com sucesso!\n`);
}

// Executar se chamado diretamente
if (require.main === module) {
  generateAllProperties();
}

module.exports = { generateAllProperties, PROPERTIES };
