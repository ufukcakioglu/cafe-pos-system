<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sipariş Yönetimi - Kafe POS Sistemi</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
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
        
        .tables-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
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
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="logo">☕ Kafe POS</div>
            <nav>
                <ul class="nav-menu">
                    <li><a href="?page=dashboard">Dashboard</a></li>
                    <li><a href="?page=orders">Siparişler</a></li>
                    <li><a href="?page=menu">Menü</a></li>
                    <li><a href="?page=reports">Raporlar</a></li>
                    <li><a href="?page=areas">Bölgeler</a></li>
                    <li><a href="?page=tables">Masalar</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container">
        <!-- Bölge ve Masa Seçimi -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Bölge ve Masa Seçimi</h2>
            </div>
            <div class="areas-grid" id="areas-grid">
                <!-- Bölgeler buraya yüklenecek -->
            </div>
        </div>

        <!-- Sipariş Bölümü -->
        <div class="order-section hidden" id="order-section">
            <div class="card-header">
                <h2 class="card-title">Sipariş Oluştur</h2>
                <div id="selected-info" class="text-muted"></div>
            </div>
            
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
                <!-- Menü Seçimi -->
                <div>
                    <div class="form-group">
                        <label class="form-label">Müşteri Adı (Opsiyonel)</label>
                        <input type="text" id="customer-name" class="form-control" placeholder="Müşteri Adı">
                    </div>
                    
                    <!-- Kategori Tabları -->
                    <div class="category-tabs" id="category-tabs">
                        <!-- Kategoriler buraya yüklenecek -->
                    </div>
                    
                    <!-- Menü Öğeleri -->
                    <div class="menu-grid" id="menu-grid">
                        <!-- Menü öğeleri buraya yüklenecek -->
                    </div>
                </div>

                <!-- Sipariş Özeti -->
                <div>
                    <div class="order-summary">
                        <h3>Sipariş Özeti</h3>
                        <div id="order-items">
                            <!-- Sipariş öğeleri buraya yüklenecek -->
                        </div>
                        <div class="total-section" id="order-total">
                            Toplam: ₺0.00
                        </div>
                        <div style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                            <button id="save-order" class="btn btn-primary" style="flex: 1;">Siparişi Kaydet</button>
                            <button id="clear-order" class="btn btn-danger">Temizle</button>
                        </div>
                    </div>
                </div>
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

        // Sayfa yüklendiğinde
        document.addEventListener('DOMContentLoaded', function() {
            loadAreas();
            loadOrders();
            loadMenuItems();
            loadCategories();
            
            // Event listeners
            document.getElementById('save-order').addEventListener('click', saveOrder);
            document.getElementById('clear-order').addEventListener('click', clearOrder);
        });

        // Bölgeleri yükle
        async function loadAreas() {
            try {
                const response = await fetch('api/index.php?action=get_areas_with_tables');
                const data = await response.json();
                
                if (data.success) {
                    displayAreas(data.data);
                }
            } catch (error) {
                console.error('Bölgeler yüklenemedi:', error);
            }
        }

        // Bölgeleri göster
        function displayAreas(areasData) {
            const areasGrid = document.getElementById('areas-grid');
            const groupedAreas = {};
            
            // Bölgeleri grupla
            areasData.forEach(item => {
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

            areasGrid.innerHTML = '';
            
            Object.values(groupedAreas).forEach(area => {
                const areaCard = document.createElement('div');
                areaCard.className = 'area-card';
                areaCard.dataset.areaId = area.area_id;
                
                areaCard.innerHTML = `
                    <div class="area-title">
                        <span>🏢</span>
                        <span>${area.area_name}</span>
                    </div>
                    <div class="tables-grid">
                        ${area.tables.map(table => `
                            <div class="table-btn" data-table-id="${table.id}" data-table-number="${table.number}">
                                ${table.name || `Masa ${table.number}`}
                            </div>
                        `).join('')}
                    </div>
                `;
                
                // Bölge seçimi
                areaCard.addEventListener('click', (e) => {
                    if (e.target.classList.contains('table-btn')) return;
                    
                    document.querySelectorAll('.area-card').forEach(card => card.classList.remove('selected'));
                    areaCard.classList.add('selected');
                    selectedArea = area.area_id;
                });
                
                // Masa seçimi
                areaCard.querySelectorAll('.table-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        
                        if (selectedArea !== area.area_id) {
                            document.querySelectorAll('.area-card').forEach(card => card.classList.remove('selected'));
                            areaCard.classList.add('selected');
                            selectedArea = area.area_id;
                        }
                        
                        document.querySelectorAll('.table-btn').forEach(b => b.classList.remove('selected'));
                        btn.classList.add('selected');
                        selectedTable = btn.dataset.tableId;
                        
                        showOrderSection();
                    });
                });
                
                areasGrid.appendChild(areaCard);
            });
        }

        // Sipariş bölümünü göster
        function showOrderSection() {
            const orderSection = document.getElementById('order-section');
            const selectedInfo = document.getElementById('selected-info');
            
            if (selectedArea && selectedTable) {
                const areaName = document.querySelector(`[data-area-id="${selectedArea}"] .area-title span:last-child`).textContent;
                const tableNumber = document.querySelector(`[data-table-id="${selectedTable}"]`).textContent;
                
                selectedInfo.textContent = `${areaName} - ${tableNumber}`;
                orderSection.classList.remove('hidden');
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
            const orderItems = document.getElementById('order-items');
            const orderTotal = document.getElementById('order-total');
            
            orderItems.innerHTML = currentOrder.map(item => `
                <div class="order-item">
                    <div>
                        <div style="font-weight: 600;">${item.name}</div>
                        <div style="color: #666; font-size: 0.9rem;">₺${item.price.toFixed(2)}</div>
                    </div>
                    <div class="order-item-controls">
                        <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                        <span style="min-width: 30px; text-align: center;">${item.quantity}</span>
                        <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                        <button class="quantity-btn" onclick="removeFromOrder(${item.id})" style="color: #ff6b6b;">×</button>
                    </div>
                </div>
            `).join('');
            
            const total = currentOrder.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            orderTotal.textContent = `Toplam: ₺${total.toFixed(2)}`;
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
            
            const customerName = document.getElementById('customer-name').value;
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
            document.getElementById('customer-name').value = '';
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
</body>
</html>