/**
 * Kafe POS Sistemi - Ana JavaScript Dosyası
 */

// Global değişkenler
let currentOrder = {
    items: [],
    total: 0,
    tableNumber: '',
    customerName: ''
};

// DOM yüklendiğinde çalışacak fonksiyonlar
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
    loadMenuItems();
    setupEventListeners();
    initializeSidebar();
});

// Uygulamayı başlat
function initializeApp() {
    console.log('Kafe POS Sistemi başlatılıyor...');
    
    // Aktif sayfa linkini vurgula
    const currentPage = window.location.search.split('page=')[1] || 'dashboard';
    const navLinks = document.querySelectorAll('.nav-menu a');
    navLinks.forEach(link => {
        if (link.getAttribute('href').includes(currentPage)) {
            link.classList.add('active');
        }
    });
}

// Menü öğelerini yükle
async function loadMenuItems() {
    try {
        const response = await fetch('api/index.php?action=get_menu_items');
        const data = await response.json();
        
        if (data.success) {
            displayMenuItems(data.data);
        } else {
            showToast('Menü yüklenirken hata oluştu', 'error');
        }
    } catch (error) {
        console.error('Menü yükleme hatası:', error);
        showToast('Bağlantı hatası', 'error');
    }
}

// Menü öğelerini göster
function displayMenuItems(menuItems) {
    const menuContainer = document.getElementById('menu-container');
    if (!menuContainer) return;
    
    // Kategorilere göre grupla
    const categories = {};
    menuItems.forEach(item => {
        if (!categories[item.category]) {
            categories[item.category] = [];
        }
        categories[item.category].push(item);
    });
    
    // Her kategori için HTML oluştur
    let html = '';
    Object.keys(categories).forEach(category => {
        html += `
            <div class="menu-category">
                <h3 class="category-title">${category}</h3>
                <div class="menu-grid">
        `;
        
        categories[category].forEach(item => {
            html += `
                <div class="menu-item" onclick="addToOrder(${item.id}, '${item.name}', ${item.price})">
                    <div class="menu-item-image">
                        ${item.image ? `<img src="${item.image}" alt="${item.name}">` : '🍽️'}
                    </div>
                    <div class="menu-item-content">
                        <div class="menu-item-name">${item.name}</div>
                        <div class="menu-item-description">${item.description || ''}</div>
                        <div class="menu-item-price">${item.price} ₺</div>
                    </div>
                </div>
            `;
        });
        
        html += `
                </div>
            </div>
        `;
    });
    
    menuContainer.innerHTML = html;
}

// Siparişe öğe ekle
function addToOrder(menuItemId, name, price) {
    const existingItem = currentOrder.items.find(item => item.menu_item_id === menuItemId);
    
    if (existingItem) {
        existingItem.quantity += 1;
        existingItem.total_price = existingItem.quantity * existingItem.unit_price;
    } else {
        currentOrder.items.push({
            menu_item_id: menuItemId,
            name: name,
            quantity: 1,
            unit_price: price,
            total_price: price
        });
    }
    
    updateOrderDisplay();
    showToast(`${name} siparişe eklendi`, 'success');
}

// Sipariş görünümünü güncelle
function updateOrderDisplay() {
    const orderItemsContainer = document.getElementById('order-items');
    const orderTotalElement = document.getElementById('order-total');
    
    if (!orderItemsContainer) return;
    
    // Sipariş öğelerini göster
    let html = '';
    currentOrder.items.forEach((item, index) => {
        html += `
            <div class="order-item">
                <div class="item-info">
                    <span class="item-name">${item.name}</span>
                    <span class="item-price">${item.unit_price} ₺</span>
                </div>
                <div class="item-controls">
                    <button onclick="updateQuantity(${index}, -1)" class="btn btn-sm">-</button>
                    <span class="quantity">${item.quantity}</span>
                    <button onclick="updateQuantity(${index}, 1)" class="btn btn-sm">+</button>
                    <button onclick="removeItem(${index})" class="btn btn-sm btn-danger">×</button>
                </div>
                <div class="item-total">${item.total_price} ₺</div>
            </div>
        `;
    });
    
    orderItemsContainer.innerHTML = html;
    
    // Toplam tutarı hesapla
    currentOrder.total = currentOrder.items.reduce((sum, item) => sum + item.total_price, 0);
    
    if (orderTotalElement) {
        orderTotalElement.textContent = `${currentOrder.total.toFixed(2)} ₺`;
    }
}

// Miktar güncelle
function updateQuantity(index, change) {
    const item = currentOrder.items[index];
    item.quantity += change;
    
    if (item.quantity <= 0) {
        currentOrder.items.splice(index, 1);
    } else {
        item.total_price = item.quantity * item.unit_price;
    }
    
    updateOrderDisplay();
}

// Öğe kaldır
function removeItem(index) {
    currentOrder.items.splice(index, 1);
    updateOrderDisplay();
}

// Siparişi kaydet
async function saveOrder() {
    if (currentOrder.items.length === 0) {
        showToast('Sipariş boş olamaz', 'warning');
        return;
    }
    
    const tableNumber = document.getElementById('table-number')?.value || '';
    const customerName = document.getElementById('customer-name')?.value || '';
    
    if (!tableNumber) {
        showToast('Masa numarası gerekli', 'warning');
        return;
    }
    
    const orderData = {
        table_number: tableNumber,
        customer_name: customerName,
        items: currentOrder.items
    };
    
    try {
        const response = await fetch('api/index.php?action=create_order', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(orderData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('Sipariş başarıyla oluşturuldu', 'success');
            clearOrder();
        } else {
            showToast('Sipariş oluşturulamadı: ' + data.message, 'error');
        }
    } catch (error) {
        console.error('Sipariş kaydetme hatası:', error);
        showToast('Bağlantı hatası', 'error');
    }
}

// Siparişi temizle
function clearOrder() {
    currentOrder = {
        items: [],
        total: 0,
        tableNumber: '',
        customerName: ''
    };
    updateOrderDisplay();
    
    // Form alanlarını temizle
    const tableNumberInput = document.getElementById('table-number');
    const customerNameInput = document.getElementById('customer-name');
    
    if (tableNumberInput) tableNumberInput.value = '';
    if (customerNameInput) customerNameInput.value = '';
}

// Toast bildirimi göster
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    // Animasyon için kısa gecikme
    setTimeout(() => {
        toast.classList.add('show');
    }, 100);
    
    // 3 saniye sonra kaldır
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 3000);
}

// Event listener'ları ayarla
function setupEventListeners() {
    // Sipariş kaydet butonu
    const saveOrderBtn = document.getElementById('save-order');
    if (saveOrderBtn) {
        saveOrderBtn.addEventListener('click', saveOrder);
    }
    
    // Sipariş temizle butonu
    const clearOrderBtn = document.getElementById('clear-order');
    if (clearOrderBtn) {
        clearOrderBtn.addEventListener('click', clearOrder);
    }
    
    // Enter tuşu ile sipariş kaydetme
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && e.ctrlKey) {
            saveOrder();
        }
    });
}

// Sidebar fonksiyonları
function initializeSidebar() {
    // Aktif sayfa linkini vurgula
    const currentPage = window.location.search.split('page=')[1] || 'dashboard';
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        if (link.getAttribute('href') && link.getAttribute('href').includes(currentPage)) {
            link.classList.add('active');
        }
    });
    
    // Submenu toggle fonksiyonları
    const submenuItems = document.querySelectorAll('.has-submenu');
    submenuItems.forEach(item => {
        const link = item.querySelector('.nav-link');
        link.addEventListener('click', function(e) {
            e.preventDefault();
            // Submenu açma/kapama işlemi burada yapılabilir
            console.log('Submenu clicked:', this.querySelector('.nav-text').textContent);
        });
    });
}

// Sidebar açma/kapama
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const toggle = document.querySelector('.sidebar-toggle');
    const body = document.body;
    
    if (sidebar.classList.contains('open')) {
        // Sidebar'ı kapat
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
        toggle.classList.remove('open');
        body.classList.remove('sidebar-open');
    } else {
        // Sidebar'ı aç
        sidebar.classList.add('open');
        overlay.classList.add('show');
        toggle.classList.add('open');
        body.classList.add('sidebar-open');
    }
}

// ESC tuşu ile sidebar kapatma
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const sidebar = document.getElementById('sidebar');
        if (sidebar && sidebar.classList.contains('open')) {
            toggleSidebar();
        }
    }
});

// Siparişleri yükle
async function loadOrders() {
    try {
        const response = await fetch('api/index.php?action=get_orders');
        const data = await response.json();
        
        if (data.success) {
            displayOrders(data.data);
        } else {
            showToast('Siparişler yüklenirken hata oluştu', 'error');
        }
    } catch (error) {
        console.error('Sipariş yükleme hatası:', error);
        showToast('Bağlantı hatası', 'error');
    }
}

// Siparişleri göster
function displayOrders(orders) {
    const ordersContainer = document.getElementById('orders-container');
    if (!ordersContainer) return;
    
    let html = '';
    orders.forEach(order => {
        const statusClass = `status-${order.status}`;
        html += `
            <tr>
                <td>#${order.id}</td>
                <td>${order.table_number || '-'}</td>
                <td>${order.customer_name || '-'}</td>
                <td>${order.total_amount} ₺</td>
                <td><span class="status-badge ${statusClass}">${order.status}</span></td>
                <td>${new Date(order.created_at).toLocaleString('tr-TR')}</td>
                <td>
                    <button onclick="updateOrderStatus(${order.id}, 'preparing')" class="btn btn-sm btn-warning">Hazırlanıyor</button>
                    <button onclick="updateOrderStatus(${order.id}, 'ready')" class="btn btn-sm btn-success">Hazır</button>
                    <button onclick="updateOrderStatus(${order.id}, 'completed')" class="btn btn-sm btn-primary">Tamamlandı</button>
                </td>
            </tr>
        `;
    });
    
    ordersContainer.innerHTML = html;
}

// Sipariş durumunu güncelle
async function updateOrderStatus(orderId, status) {
    try {
        const response = await fetch('api/index.php?action=update_order_status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                order_id: orderId,
                status: status
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('Sipariş durumu güncellendi', 'success');
            loadOrders(); // Siparişleri yeniden yükle
        } else {
            showToast('Durum güncellenemedi: ' + data.message, 'error');
        }
    } catch (error) {
        console.error('Durum güncelleme hatası:', error);
        showToast('Bağlantı hatası', 'error');
    }
}

