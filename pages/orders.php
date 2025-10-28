    <style>
        /* Main Navigation Tabs */
        .main-nav-tabs {
            display: flex;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 0.25rem;
            margin-bottom: 1.5rem;
        }
        
        .main-nav-tab {
            flex: 1;
            padding: 1rem 2rem;
            text-align: center;
            background: transparent;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            color: #666;
        }
        
        .main-nav-tab.active {
            background: #667eea;
            color: white;
            box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
        }
        
        .main-nav-tab:hover:not(.active) {
            background: #e9ecef;
            color: #333;
        }
        
        /* Sub Navigation Tabs */
        .sub-nav-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        
        .sub-nav-tab {
            padding: 0.75rem 1.5rem;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            color: #666;
        }
        
        .sub-nav-tab.active {
            border-color: #667eea;
            background: #667eea;
            color: white;
        }
        
        .sub-nav-tab:hover:not(.active) {
            border-color: #667eea;
            background: #f8f9ff;
        }
        
        /* Tables Grid */
        .tables-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .table-card {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            font-weight: 600;
            font-size: 1.1rem;
            position: relative;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .table-card:hover {
            border-color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }
        
        .table-card.selected {
            border-color: #667eea;
            background: #667eea;
            color: white;
        }
        
        .table-card.occupied {
            border-color: #ff6b6b;
            background: #ff6b6b;
            color: white;
        }
        
        .table-card.occupied .table-name {
            color: white;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .table-card.occupied .customer-name {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        .table-card.occupied .order-amount {
            color: white;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .table-card.occupied .order-duration {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.8rem;
        }
        
        .table-card .table-actions {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            color: #666;
            font-size: 1.2rem;
            cursor: pointer;
        }
        
        .table-card.occupied .table-actions {
            color: white;
        }
        
        .table-card .table-name {
            color: #333;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        /* Areas Grid (for order creation) */
        .areas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .area-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        
        .area-card:hover {
            border-color: #667eea;
            transform: translateY(-2px);
        }
        
        .area-card.selected {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .area-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .table-btn {
            padding: 0.75rem;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            font-weight: 500;
        }
        
        .table-btn:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }
        
        .table-btn.selected {
            border-color: #667eea;
            background: #667eea;
            color: white;
        }
        
        .table-btn.occupied {
            border-color: #ff6b6b;
            background: #ff6b6b;
            color: white;
        }
        
        .order-section {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
        }
        
        .category-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        
        .category-tab {
            padding: 0.75rem 1.5rem;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .category-tab:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }
        
        .category-tab.active {
            border-color: #667eea;
            background: #667eea;
            color: white;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .menu-item {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .menu-item:hover {
            border-color: #667eea;
            transform: translateY(-2px);
        }
        
        .menu-item-name {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .menu-item-price {
            color: #667eea;
            font-weight: 600;
        }
        
        .order-summary {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .order-item-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #e0e0e0;
            background: white;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .quantity-btn:hover {
            background: #667eea;
            color: white;
        }
        
        .total-section {
            background: #667eea;
            color: white;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
            text-align: center;
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .hidden {
            display: none;
        }
        
        /* Tab Content */
        .tab-content {
            min-height: 400px;
        }
        
        /* Right side action buttons (like in the image) */
        .action-buttons {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .action-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f8f9fa;
            border: 2px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.2rem;
            color: #666;
        }
        
        .action-icon:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        .orders-button {
            background: #667eea;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .orders-button:hover {
            background: #5a6fd8;
            transform: translateY(-1px);
        }
        
        /* Container improvements */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem;
        }
        
        /* POS Interface Styles */
        .pos-header {
            background: #2c3e50;
            color: white;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 8px 8px 0 0;
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .back-btn {
            background: #34495e;
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1.2rem;
        }
        
        .table-name {
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .header-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .action-btn {
            background: #34495e;
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .header-center {
            flex: 1;
            max-width: 400px;
            margin: 0 2rem;
        }
        
        .search-input {
            width: 100%;
            padding: 0.75rem;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
        }
        
        .header-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.25rem;
        }
        
        .receipt-info, .order-status {
            font-size: 0.9rem;
            color: #bdc3c7;
        }
        
        .pos-main-content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            height: 60vh;
            background: white;
        }
        
        .order-panel {
            background: #f8f9fa;
            border-right: 2px solid #e0e0e0;
            padding: 1rem;
            overflow-y: auto;
        }
        
        .order-items {
            min-height: 200px;
        }
        
        .products-panel {
            padding: 1rem;
            overflow-y: auto;
        }
        
        .main-category-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }
        
        .main-category-tab {
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .main-category-tab.active {
            border-bottom: 3px solid #e74c3c;
            background: white;
        }
        
        .main-category-tab.favorite { background: #e74c3c; color: white; }
        .main-category-tab.cold-drinks { background: #3498db; color: white; }
        .main-category-tab.hot-drinks { background: #e91e63; color: white; }
        .main-category-tab.frozen { background: #3498db; color: white; }
        .main-category-tab.milkshake { background: #2ecc71; color: white; }
        .main-category-tab.hot-coffee { background: #e91e63; color: white; }
        
        .sub-category-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }
        
        .sub-category-tab {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 500;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        
        .sub-category-tab.active {
            background: #2c3e50;
            color: white;
        }
        
        .sub-category-tab.cold-coffee { background: #9b59b6; color: white; }
        .sub-category-tab.bubble-tea { background: #e91e63; color: white; }
        .sub-category-tab.sherbet { background: #f1c40f; color: #2c3e50; }
        .sub-category-tab.desserts { background: #2ecc71; color: white; }
        .sub-category-tab.square-toast { background: #3498db; color: white; }
        .sub-category-tab.bazlama-toast { background: #e91e63; color: white; }
        .sub-category-tab.breakfast { background: #3498db; color: white; }
        .sub-category-tab.consignment { background: #f1c40f; color: #2c3e50; }
        .sub-category-tab.snacks { background: #2ecc71; color: white; }
        .sub-category-tab.extras { background: #3498db; color: white; }
        .sub-category-tab.treats { background: #e91e63; color: white; }
        .sub-category-tab.homemade { background: #f1c40f; color: #2c3e50; }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .product-card {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .product-card:hover {
            border-color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }
        
        .product-name {
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .product-price {
            color: #2c3e50;
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }
        
        .product-stock {
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            font-weight: 600;
        }
        
        .stock-high { background: #2ecc71; color: white; }
        .stock-medium { background: #f1c40f; color: #2c3e50; }
        .stock-low { background: #e74c3c; color: white; }
        
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .page-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .page-info {
            font-weight: 600;
        }
        
        .pos-footer {
            background: #f8f9fa;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 0 0 8px 8px;
            border-top: 2px solid #e0e0e0;
        }
        
        .total-section {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        
        .total-label {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 0.25rem;
        }
        
        .total-amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2c3e50;
        }
        
        .save-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .save-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }
        
        .save-icon {
            font-size: 1.2rem;
        }
    </style>

<!-- Main Content -->
<div class="container">
        <!-- Main Navigation -->
        <div class="main-nav-tabs">
            <button class="main-nav-tab active">Bölgeler</button>
        </div>

        <!-- Regions View -->
        <div id="regions-view" class="tab-content">
            <!-- Sub Navigation for Regions -->
            <div class="sub-nav-tabs" id="sub-nav-tabs">
                <!-- Region tabs will be loaded here -->
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons">
                <div class="action-icon" title="Wi-Fi">📶</div>
                <div class="action-icon" title="Telefon">📞</div>
                <div class="action-icon" title="Yenile">🔄</div>
                <div class="action-icon" title="Kilit">🔒</div>
                <button class="orders-button" onclick="showOrderSection()">
                    🛒 Siparişler
                </button>
            </div>
            
            <!-- Tables Grid -->
            <div class="tables-grid" id="tables-grid">
                <!-- Tables will be loaded here -->
            </div>
        </div>

        <!-- Sipariş Bölümü -->
        <div class="order-section hidden" id="order-section">
            <!-- Header Bar -->
            <div class="pos-header">
                <div class="header-left">
                    <button class="back-btn" onclick="switchTab('regions')">←</button>
                    <span class="table-name" id="selected-table-name">Büyük masa</span>
                    <div class="header-actions">
                        <button class="action-btn">✏️</button>
                        <button class="action-btn">➕</button>
                        <button class="action-btn">👤</button>
                    </div>
                </div>
                <div class="header-center">
                    <input type="text" class="search-input" placeholder="Ürün Adı veya Barkod ile Arama">
                </div>
                <div class="header-right">
                    <div class="header-info">
                        <span class="receipt-info">Adisyon: <span id="receipt-number">0</span></span>
                        <span class="order-status">Sipariş Durumu: <span id="order-status">Hazırlanıyor</span></span>
                    </div>
                </div>
            </div>
            
            <!-- Main Content Area -->
            <div class="pos-main-content">
                <!-- Left Panel (Order Items) -->
                <div class="order-panel">
                    <div class="order-items" id="order-items-panel">
                        <!-- Sipariş öğeleri buraya yüklenecek -->
                    </div>
                    </div>
                    
                <!-- Right Panel (Products) -->
                <div class="products-panel">
                    <!-- Main Category Tabs -->
                    <div class="main-category-tabs" id="main-category-tabs">
                        <!-- Ana kategoriler buraya yüklenecek -->
                    </div>
                    
                    <!-- Sub Category Tabs -->
                    <div class="sub-category-tabs" id="sub-category-tabs">
                        <!-- Alt kategoriler buraya yüklenecek -->
                    </div>
                    
                    <!-- Products Grid -->
                    <div class="products-grid" id="products-grid">
                        <!-- Ürünler buraya yüklenecek -->
                </div>

                    <!-- Pagination -->
                    <div class="pagination">
                        <button class="page-btn">‹</button>
                        <span class="page-info">1/2</span>
                        <button class="page-btn">›</button>
                        </div>
                        </div>
                        </div>

            <!-- Bottom Footer -->
            <div class="pos-footer">
                <div class="total-section">
                    <div class="total-label">Toplam Tutar</div>
                    <div class="total-amount" id="total-amount">₺0,00</div>
                    </div>
                <button class="save-btn" id="save-order">
                    <span class="save-icon">🏷️</span>
                    KAYDET
                </button>
            </div>
        </div>

        <!-- Mevcut Siparişler -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Mevcut Siparişler</h2>
            </div>
            <div id="orders-list">
                <!-- Siparişler buraya yüklenecek -->
            </div>
        </div>
    </div>

    <script>
        let selectedArea = null;
        let selectedTable = null;
        let currentOrder = [];
        let menuItems = [];
        let categories = [];
        let areas = [];
        let currentView = 'regions';

        // Sayfa yüklendiğinde
        document.addEventListener('DOMContentLoaded', function() {
            loadAreas();
            loadOrders();
            loadMenuItems();
            loadCategories();
            
            // Event listeners
            document.getElementById('save-order').addEventListener('click', saveOrder);
            document.getElementById('clear-order').addEventListener('click', clearOrder);
            
            // Load regions view on page load
            if (currentView === 'regions') {
                loadRegionsView();
            }
        });

        // Load regions view (simplified since we only have regions now)
        function loadRegionsView() {
            console.log('loadRegionsView çağrıldı, areas:', areas);
            
            if (!areas || areas.length === 0) {
                console.log('Areas boş veya yok');
                return;
            }
            
            const groupedAreas = {};
            
            // Bölgeleri grupla
            areas.forEach(item => {
                if (!groupedAreas[item.area_id]) {
                    groupedAreas[item.area_id] = {
                        area_id: item.area_id,
                        area_name: item.area_name,
                        tables: []
                    };
                }
                if (item.table_id) {
                    groupedAreas[item.area_id].tables.push({
                        id: item.table_id,
                        number: item.table_number,
                        name: item.table_name,
                        capacity: item.capacity
                    });
                }
            });

            console.log('Gruplanmış bölgeler:', groupedAreas);

            // Create sub navigation tabs
            const subNavTabs = document.getElementById('sub-nav-tabs');
            if (!subNavTabs) {
                console.error('sub-nav-tabs elementi bulunamadı');
                return;
            }
            
            subNavTabs.innerHTML = Object.values(groupedAreas).map(area => `
                <div class="sub-nav-tab" data-area-id="${area.area_id}">
                    ${area.area_name} (${area.tables.length})
                </div>
            `).join('');

            // Add click handlers for sub tabs
            subNavTabs.querySelectorAll('.sub-nav-tab').forEach(tab => {
                tab.addEventListener('click', () => {
                    document.querySelectorAll('.sub-nav-tab').forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    displayTablesForArea(tab.dataset.areaId, groupedAreas);
                });
            });

            // Show first area by default
            if (Object.keys(groupedAreas).length > 0) {
                const firstAreaId = Object.keys(groupedAreas)[0];
                document.querySelector(`[data-area-id="${firstAreaId}"]`).classList.add('active');
                displayTablesForArea(firstAreaId, groupedAreas);
            }
        }

        // Bölgeleri yükle
        async function loadAreas() {
            try {
                const response = await fetch('api/index.php?action=get_areas_with_tables');
                const data = await response.json();
                
                if (data.success) {
                    areas = data.data;
                    console.log('Bölgeler yüklendi:', data.data); // Debug için
                    loadRegionsView();
                } else {
                    console.error('API hatası:', data.message);
                }
            } catch (error) {
                console.error('Bölgeler yüklenemedi:', error);
            }
        }


        // Display tables for selected area
        function displayTablesForArea(areaId, groupedAreas) {
            console.log('displayTablesForArea çağrıldı, areaId:', areaId, 'groupedAreas:', groupedAreas);
            
            const tablesGrid = document.getElementById('tables-grid');
            if (!tablesGrid) {
                console.error('tables-grid elementi bulunamadı');
                return;
            }
            
            const area = groupedAreas[areaId];
            if (!area) {
                console.log('Area bulunamadı:', areaId);
                return;
            }
            
            console.log('Gösterilecek area:', area);
            
            // Örnek aktif masa verileri (gerçek uygulamada API'den gelecek)
            const activeTables = {
                '1': { customer: 'Emel can', amount: 117.50, duration: '5 gün 18 s' },
                '3': { customer: 'Ahmet Yılmaz', amount: 85.00, duration: '2 gün 5 s' }
            };
            
            tablesGrid.innerHTML = area.tables.map(table => {
                const isOccupied = activeTables[table.id];
                const tableName = table.name || `Masa ${table.number}`;
                
                if (isOccupied) {
                    return `
                        <div class="table-card occupied" data-table-id="${table.id}" data-area-id="${areaId}">
                            <div class="table-actions">⋯</div>
                            <div class="table-name">${tableName}</div>
                            <div class="customer-name">${isOccupied.customer}</div>
                            <div class="order-amount">₺${isOccupied.amount.toFixed(2)}</div>
                            <div class="order-duration">${isOccupied.duration}</div>
                        </div>
                    `;
                } else {
                    return `
                        <div class="table-card" data-table-id="${table.id}" data-area-id="${areaId}">
                            <div class="table-name">${tableName}</div>
                        </div>
                    `;
                }
            }).join('');

            // Add click handlers for table cards
            tablesGrid.querySelectorAll('.table-card').forEach(card => {
                card.addEventListener('click', () => {
                    document.querySelectorAll('.table-card').forEach(c => c.classList.remove('selected'));
                    card.classList.add('selected');
                    
                    selectedArea = areaId;
                    selectedTable = card.dataset.tableId;
                    
                    // Open order creation screen
                    showOrderSection();
                });
            });
        }


        // Sipariş bölümünü göster
        function showOrderSection() {
            const orderSection = document.getElementById('order-section');
            const selectedTableName = document.getElementById('selected-table-name');
            
            if (selectedArea && selectedTable) {
                // Bölge ve masa adını bul
                const areaName = document.querySelector(`[data-area-id="${selectedArea}"]`)?.textContent || 'Bilinmeyen Bölge';
                const tableName = document.querySelector(`[data-table-id="${selectedTable}"] .table-name`)?.textContent || 'Bilinmeyen Masa';
                
                selectedTableName.textContent = `${areaName} - ${tableName}`;
                orderSection.classList.remove('hidden');
                
                // Load POS interface
                loadPOSInterface();
            }
        }

        // Load POS interface
        function loadPOSInterface() {
            loadMainCategories();
            loadSubCategories();
            loadProducts();
            updateOrderSummary();
        }

        // Load main categories
        function loadMainCategories() {
            const mainCategoryTabs = document.getElementById('main-category-tabs');
            const mainCategories = [
                { name: 'FAVORİ ÜRÜNLER', class: 'favorite' },
                { name: 'SOĞUK İÇECEKLER', class: 'cold-drinks' },
                { name: 'SICAK İÇECEKLER', class: 'hot-drinks' },
                { name: 'FROZEN ÇEŞİTLERİ', class: 'frozen' },
                { name: 'MİLKSHAKE ÇEŞİTLERİ', class: 'milkshake' },
                { name: 'SICAK KAHVE ÇEŞİTLERİ', class: 'hot-coffee' }
            ];

            mainCategoryTabs.innerHTML = mainCategories.map((category, index) => `
                <button class="main-category-tab ${category.class} ${index === 0 ? 'active' : ''}" 
                        data-category="${category.name}">
                    ${category.name}
                </button>
            `).join('');

            // Add click handlers
            mainCategoryTabs.querySelectorAll('.main-category-tab').forEach(tab => {
                tab.addEventListener('click', () => {
                    document.querySelectorAll('.main-category-tab').forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    loadSubCategories(tab.dataset.category);
                });
            });
        }

        // Load sub categories
        function loadSubCategories(mainCategory = 'FAVORİ ÜRÜNLER') {
            const subCategoryTabs = document.getElementById('sub-category-tabs');
            const subCategories = [
                { name: 'SOĞUK KAHVE', class: 'cold-coffee' },
                { name: 'BUBBLE TEA ÇEŞİTLERİ', class: 'bubble-tea' },
                { name: 'ŞERBET ÇEŞİTLERİ', class: 'sherbet' },
                { name: 'TATLILAR', class: 'desserts' },
                { name: 'KARE TOST', class: 'square-toast' },
                { name: 'BAZLAMA TOST', class: 'bazlama-toast' },
                { name: 'KAHVALTI', class: 'breakfast' },
                { name: 'EMANET', class: 'consignment' },
                { name: 'ABUR CUBUR', class: 'snacks' },
                { name: 'EKSTRALAR', class: 'extras' },
                { name: 'İKRAM', class: 'treats' },
                { name: 'EV YAPIMI', class: 'homemade' }
            ];

            subCategoryTabs.innerHTML = subCategories.map((category, index) => `
                <button class="sub-category-tab ${category.class} ${index === 0 ? 'active' : ''}" 
                        data-subcategory="${category.name}">
                    ${category.name}
                </button>
            `).join('');

            // Add click handlers
            subCategoryTabs.querySelectorAll('.sub-category-tab').forEach(tab => {
                tab.addEventListener('click', () => {
                    document.querySelectorAll('.sub-category-tab').forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    loadProducts(tab.dataset.subcategory);
                });
            });
        }

        // Load products
        function loadProducts(subCategory = 'SOĞUK KAHVE') {
            const productsGrid = document.getElementById('products-grid');
            
            // Gerçek menü öğelerini kullan
            if (menuItems && menuItems.length > 0) {
                productsGrid.innerHTML = menuItems.map(product => {
                    const stockClass = 'stock-high'; // Varsayılan olarak yüksek stok
                    
                    return `
                        <div class="product-card" data-product-id="${product.id}" data-price="${product.price}">
                            <div class="product-name">${product.name}</div>
                            <div class="product-price">₺${parseFloat(product.price).toFixed(2)}</div>
                            <div class="product-stock ${stockClass}">Stok: 50</div>
                        </div>
                    `;
                }).join('');

                // Add click handlers
                productsGrid.querySelectorAll('.product-card').forEach(card => {
                    card.addEventListener('click', () => {
                        const productId = card.dataset.productId;
                        const price = parseFloat(card.dataset.price);
                        const productName = card.querySelector('.product-name').textContent;
                        addToOrder({ name: productName, price: price, id: productId });
                    });
                });
            } else {
                // Fallback: örnek ürünler
                const sampleProducts = [
                    { id: 1, name: 'Türk Kahvesi', price: 15.00, stock: 37 },
                    { id: 2, name: 'Çay', price: 8.00, stock: 4 },
                    { id: 3, name: 'Latte', price: 25.00, stock: 10 },
                    { id: 4, name: 'Cappuccino', price: 22.00, stock: 27 },
                    { id: 5, name: 'Espresso', price: 18.00, stock: 50 }
                ];

                productsGrid.innerHTML = sampleProducts.map(product => {
                    const stockClass = product.stock > 20 ? 'stock-high' : 
                                     product.stock > 10 ? 'stock-medium' : 'stock-low';
                    
                    return `
                        <div class="product-card" data-product-id="${product.id}" data-price="${product.price}">
                            <div class="product-name">${product.name}</div>
                            <div class="product-price">₺${product.price.toFixed(2)}</div>
                            <div class="product-stock ${stockClass}">Stok: ${product.stock}</div>
                        </div>
                    `;
                }).join('');

                // Add click handlers
                productsGrid.querySelectorAll('.product-card').forEach(card => {
                    card.addEventListener('click', () => {
                        const productId = card.dataset.productId;
                        const price = parseFloat(card.dataset.price);
                        const productName = card.querySelector('.product-name').textContent;
                        addToOrder({ name: productName, price: price, id: productId });
                    });
                });
            }
        }

        // Menü öğelerini yükle
        async function loadMenuItems() {
            try {
                const response = await fetch('api/index.php?action=get_menu_items');
                const data = await response.json();
                
                if (data.success) {
                    menuItems = data.data;
                    displayMenuItems();
                }
            } catch (error) {
                console.error('Menü yüklenemedi:', error);
            }
        }

        // Kategorileri yükle
        async function loadCategories() {
            try {
                const response = await fetch('api/index.php?action=get_categories');
                const data = await response.json();
                
                if (data.success) {
                    
                    // API'den gelen veri [{"category":"Ana Yemekler"}, ...] şeklinde
                    // Sadece kategori isimlerini al
                    categories = data.data.map(item => item.category);
                    displayCategoryTabs();
                }
            } catch (error) {
                console.error('Kategoriler yüklenemedi:', error);
            }
        }

        // Kategori tablarını göster
        function displayCategoryTabs() {
            const categoryTabs = document.getElementById('category-tabs');
            console.log('categories',categories);
            categoryTabs.innerHTML = categories.map(category => `
                <div class="category-tab" data-category="${category}">
                    ${category}
                </div>
            `).join('');
            
            // İlk kategoriyi aktif yap
            if (categories.length > 0) {
                categoryTabs.querySelector('.category-tab').classList.add('active');
                displayMenuItems(categories[0]);
            }
            
            // Tab tıklama
            categoryTabs.querySelectorAll('.category-tab').forEach(tab => {
                tab.addEventListener('click', () => {
                    document.querySelectorAll('.category-tab').forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    displayMenuItems(tab.dataset.category);
                });
            });
        }

        // Menü öğelerini göster
        function displayMenuItems(category = null) {
            const menuGrid = document.getElementById('menu-grid');
            const filteredItems = category ? 
                menuItems.filter(item => item.category === category) : 
                menuItems;
            
            menuGrid.innerHTML = filteredItems.map(item => `
                <div class="menu-item" data-item-id="${item.id}">
                    <div class="menu-item-name">${item.name}</div>
                    <div class="menu-item-price">₺${parseFloat(item.price).toFixed(2)}</div>
                </div>
            `).join('');
            
            // Menü öğesi tıklama
            menuGrid.querySelectorAll('.menu-item').forEach(item => {
                item.addEventListener('click', () => {
                    const itemId = parseInt(item.dataset.itemId);
                    const menuItem = menuItems.find(m => m.id == itemId);
                    addToOrder(menuItem);
                });
            });
        }

        // Siparişe ekle
        function addToOrder(menuItem) {
            const existingItem = currentOrder.find(item => item.id === menuItem.id);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                currentOrder.push({
                    id: menuItem.id,
                    name: menuItem.name,
                    price: parseFloat(menuItem.price),
                    quantity: 1
                });
            }
            
            updateOrderSummary();
        }

        // Sipariş özetini güncelle
        function updateOrderSummary() {
            const orderItems = document.getElementById('order-items-panel');
            const totalAmount = document.getElementById('total-amount');
            
            if (currentOrder.length === 0) {
                orderItems.innerHTML = '<div style="text-align: center; color: #666; padding: 2rem;">Henüz ürün seçilmedi</div>';
                totalAmount.textContent = '₺0,00';
                return;
            }
            
            orderItems.innerHTML = currentOrder.map(item => `
                <div class="order-item" style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; border-bottom: 1px solid #e0e0e0; background: white; margin-bottom: 0.5rem; border-radius: 6px;">
                    <div style="flex: 1;">
                        <div style="font-weight: 600; font-size: 0.9rem;">${item.name}</div>
                        <div style="color: #666; font-size: 0.8rem;">₺${item.price.toFixed(2)}</div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <button class="quantity-btn" onclick="updateQuantity('${item.id}', -1)" style="width: 25px; height: 25px; border: 1px solid #e0e0e0; background: white; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center;">-</button>
                        <span style="min-width: 25px; text-align: center; font-weight: 600;">${item.quantity}</span>
                        <button class="quantity-btn" onclick="updateQuantity('${item.id}', 1)" style="width: 25px; height: 25px; border: 1px solid #e0e0e0; background: white; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center;">+</button>
                        <button class="quantity-btn" onclick="removeFromOrder('${item.id}')" style="width: 25px; height: 25px; border: 1px solid #e74c3c; background: #e74c3c; color: white; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center;">×</button>
                    </div>
                </div>
            `).join('');
            
            const total = currentOrder.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            totalAmount.textContent = `₺${total.toFixed(2)}`;
        }

        // Miktar güncelle
        function updateQuantity(itemId, change) {
            const item = currentOrder.find(i => i.id === itemId);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) {
                    removeFromOrder(itemId);
                } else {
                    updateOrderSummary();
                }
            }
        }

        // Siparişten çıkar
        function removeFromOrder(itemId) {
            currentOrder = currentOrder.filter(item => item.id !== itemId);
            updateOrderSummary();
        }

        // Siparişi kaydet
        async function saveOrder() {
            if (currentOrder.length === 0) {
                alert('Sipariş boş olamaz!');
                return;
            }
            
            if (!selectedArea || !selectedTable) {
                alert('Lütfen bölge ve masa seçin!');
                return;
            }
            
            const customerName = (document.getElementById('customer-name')?.value || '');
            const totalAmount = currentOrder.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            const orderData = {
                area_id: selectedArea,
                table_id: selectedTable,
                customer_name: customerName,
                total_amount: totalAmount,
                items: currentOrder
            };
            
            try {
                const response = await fetch('api/index.php?action=create_order', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(orderData)
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Sipariş başarıyla kaydedildi!');
                    clearOrder();
                    loadOrders();
                } else {
                    alert('Sipariş kaydedilemedi: ' + data.message);
                }
            } catch (error) {
                console.error('Sipariş kaydedilemedi:', error);
                alert('Sipariş kaydedilemedi!');
            }
        }

        // Siparişi temizle
        function clearOrder() {
            currentOrder = [];
            const customerInput = document.getElementById('customer-name');
            if (customerInput) customerInput.value = '';
            updateOrderSummary();
        }

        // Siparişleri yükle
        async function loadOrders() {
            try {
                const response = await fetch('api/index.php?action=get_orders');
                const data = await response.json();
                
                if (data.success) {
                    displayOrders(data.data);
                }
            } catch (error) {
                console.error('Siparişler yüklenemedi:', error);
            }
        }

        // Siparişleri göster
        function displayOrders(orders) {
            const ordersList = document.getElementById('orders-list');
            
            if (orders.length === 0) {
                ordersList.innerHTML = '<p class="text-muted">Henüz sipariş bulunmuyor.</p>';
                return;
            }
            
            ordersList.innerHTML = orders.map(order => `
                <div class="card" style="margin-bottom: 1rem;">
                    <div class="card-body">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <h4>Sipariş #${order.id}</h4>
                                <p>Masa: ${order.table_number || 'Belirtilmemiş'}</p>
                                <p>Müşteri: ${order.customer_name || 'Belirtilmemiş'}</p>
                                <p>Toplam: ₺${parseFloat(order.total_amount).toFixed(2)}</p>
                            </div>
                            <div>
                                <select class="form-control" onchange="updateOrderStatus(${order.id}, this.value)">
                                    <option value="pending" ${order.status === 'pending' ? 'selected' : ''}>Bekliyor</option>
                                    <option value="preparing" ${order.status === 'preparing' ? 'selected' : ''}>Hazırlanıyor</option>
                                    <option value="ready" ${order.status === 'ready' ? 'selected' : ''}>Hazır</option>
                                    <option value="completed" ${order.status === 'completed' ? 'selected' : ''}>Tamamlandı</option>
                                    <option value="cancelled" ${order.status === 'cancelled' ? 'selected' : ''}>İptal</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // Sipariş durumunu güncelle
        async function updateOrderStatus(orderId, status) {
            try {
                const response = await fetch('api/index.php?action=update_order_status', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        order_id: orderId,
                        status: status
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    loadOrders();
                } else {
                    alert('Durum güncellenemedi: ' + data.message);
                }
            } catch (error) {
                console.error('Durum güncellenemedi:', error);
            }
        }
</script>