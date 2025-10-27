<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kafe POS Sistemi</title>
    <link rel="stylesheet" href="assets/css/style.css">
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
        <!-- Dashboard Stats -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Günlük Özet</h2>
                <span id="current-date"></span>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
                <div class="stat-card">
                    <h3>Bugünkü Satış</h3>
                    <div class="stat-value" id="daily-sales">0 ₺</div>
                </div>
                <div class="stat-card">
                    <h3>Toplam Sipariş</h3>
                    <div class="stat-value" id="daily-orders">0</div>
                </div>
                <div class="stat-card">
                    <h3>Bekleyen Sipariş</h3>
                    <div class="stat-value" id="pending-orders">0</div>
                </div>
                <div class="stat-card">
                    <h3>Hazırlanan Sipariş</h3>
                    <div class="stat-value" id="preparing-orders">0</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Hızlı İşlemler</h2>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                <a href="?page=orders" class="btn btn-primary" style="text-align: center; padding: 2rem;">
                    <h3>📋 Sipariş Yönetimi</h3>
                    <p>Aktif siparişleri görüntüle ve yönet</p>
                </a>
                <a href="?page=menu" class="btn btn-success" style="text-align: center; padding: 2rem;">
                    <h3>🍽️ Menü Yönetimi</h3>
                    <p>Menü öğelerini düzenle</p>
                </a>
                <a href="?page=reports" class="btn btn-warning" style="text-align: center; padding: 2rem;">
                    <h3>📊 Raporlar</h3>
                    <p>Satış raporlarını görüntüle</p>
                </a>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Son Siparişler</h2>
                <button onclick="loadOrders()" class="btn btn-primary btn-sm">Yenile</button>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sipariş #</th>
                            <th>Masa</th>
                            <th>Müşteri</th>
                            <th>Tutar</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody id="recent-orders">
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 2rem;">
                                <div class="loading"></div>
                                <p>Siparişler yükleniyor...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        // Dashboard özel fonksiyonları
        document.addEventListener('DOMContentLoaded', function() {
            // Tarihi göster
            document.getElementById('current-date').textContent = new Date().toLocaleDateString('tr-TR');
            
            // Dashboard verilerini yükle
            loadDashboardData();
            loadRecentOrders();
        });

        async function loadDashboardData() {
            try {
                const response = await fetch('api/index.php?action=get_dashboard_stats');
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('daily-sales').textContent = data.data.daily_sales + ' ₺';
                    document.getElementById('daily-orders').textContent = data.data.daily_orders;
                    document.getElementById('pending-orders').textContent = data.data.pending_orders;
                    document.getElementById('preparing-orders').textContent = data.data.preparing_orders;
                }
            } catch (error) {
                console.error('Dashboard verileri yüklenemedi:', error);
            }
        }

        async function loadRecentOrders() {
            try {
                const response = await fetch('api/index.php?action=get_recent_orders');
                const data = await response.json();
                
                if (data.success) {
                    displayRecentOrders(data.data);
                }
            } catch (error) {
                console.error('Son siparişler yüklenemedi:', error);
            }
        }

        function displayRecentOrders(orders) {
            const container = document.getElementById('recent-orders');
            
            if (orders.length === 0) {
                container.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 2rem;">Henüz sipariş bulunmuyor</td></tr>';
                return;
            }
            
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
                            <button onclick="updateOrderStatus(${order.id}, 'preparing')" class="btn btn-sm btn-warning">Hazırla</button>
                            <button onclick="updateOrderStatus(${order.id}, 'ready')" class="btn btn-sm btn-success">Hazır</button>
                        </td>
                    </tr>
                `;
            });
            
            container.innerHTML = html;
        }
    </script>
</body>
</html>

