<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raporlar - Kafe POS Sistemi</title>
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
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container">
        <!-- Rapor Filtreleri -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Rapor Filtreleri</h2>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Başlangıç Tarihi</label>
                    <input type="date" id="start-date" class="form-control" value="<?php echo date('Y-m-01'); ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Bitiş Tarihi</label>
                    <input type="date" id="end-date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Rapor Türü</label>
                    <select id="report-type" class="form-control">
                        <option value="daily">Günlük Satış</option>
                        <option value="weekly">Haftalık Satış</option>
                        <option value="monthly">Aylık Satış</option>
                        <option value="category">Kategori Bazlı</option>
                        <option value="popular">Popüler Ürünler</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">&nbsp;</label>
                    <button onclick="generateReport()" class="btn btn-primary" style="width: 100%;">Rapor Oluştur</button>
                </div>
            </div>
        </div>

        <!-- Özet İstatistikler -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Özet İstatistikler</h2>
                <button onclick="loadSummaryStats()" class="btn btn-primary btn-sm">Yenile</button>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;" id="summary-stats">
                <div class="stat-card">
                    <h3>Toplam Satış</h3>
                    <div class="stat-value" id="total-sales">0 ₺</div>
                </div>
                <div class="stat-card">
                    <h3>Toplam Sipariş</h3>
                    <div class="stat-value" id="total-orders">0</div>
                </div>
                <div class="stat-card">
                    <h3>Ortalama Sipariş</h3>
                    <div class="stat-value" id="avg-order">0 ₺</div>
                </div>
                <div class="stat-card">
                    <h3>En Popüler Ürün</h3>
                    <div class="stat-value" id="popular-item">-</div>
                </div>
            </div>
        </div>

        <!-- Günlük Satış Grafiği -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Günlük Satış Trendi</h2>
            </div>
            <div id="sales-chart" style="height: 300px; display: flex; align-items: center; justify-content: center;">
                <p>Grafik yükleniyor...</p>
            </div>
        </div>

        <!-- Kategori Bazlı Satış -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Kategori Bazlı Satış</h2>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th>Satış Adedi</th>
                            <th>Toplam Tutar</th>
                            <th>Ortalama Fiyat</th>
                        </tr>
                    </thead>
                    <tbody id="category-sales">
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 2rem;">
                                <div class="loading"></div>
                                <p>Veriler yükleniyor...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Popüler Ürünler -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">En Popüler Ürünler</h2>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sıra</th>
                            <th>Ürün Adı</th>
                            <th>Satış Adedi</th>
                            <th>Toplam Tutar</th>
                            <th>Kategori</th>
                        </tr>
                    </thead>
                    <tbody id="popular-items">
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 2rem;">
                                <div class="loading"></div>
                                <p>Veriler yükleniyor...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Detaylı Sipariş Listesi -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Detaylı Sipariş Listesi</h2>
                <div style="display: flex; gap: 1rem;">
                    <button onclick="exportToCSV()" class="btn btn-success btn-sm">CSV İndir</button>
                    <button onclick="printReport()" class="btn btn-primary btn-sm">Yazdır</button>
                </div>
            </div>
            <div class="table-container">
                <table class="table" id="detailed-orders">
                    <thead>
                        <tr>
                            <th>Sipariş #</th>
                            <th>Tarih</th>
                            <th>Masa</th>
                            <th>Müşteri</th>
                            <th>Tutar</th>
                            <th>Durum</th>
                        </tr>
                    </thead>
                    <tbody id="detailed-orders-list">
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2rem;">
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
        // Raporlar sayfası özel fonksiyonları
        document.addEventListener('DOMContentLoaded', function() {
            loadSummaryStats();
            loadCategorySales();
            loadPopularItems();
            loadDetailedOrders();
        });

        async function loadSummaryStats() {
            try {
                const response = await fetch('api/index.php?action=get_summary_stats');
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('total-sales').textContent = data.data.total_sales + ' ₺';
                    document.getElementById('total-orders').textContent = data.data.total_orders;
                    document.getElementById('avg-order').textContent = data.data.avg_order + ' ₺';
                    document.getElementById('popular-item').textContent = data.data.popular_item || '-';
                }
            } catch (error) {
                console.error('Özet istatistikler yüklenemedi:', error);
            }
        }

        async function loadCategorySales() {
            try {
                const response = await fetch('api/index.php?action=get_category_sales');
                const data = await response.json();
                
                if (data.success) {
                    displayCategorySales(data.data);
                }
            } catch (error) {
                console.error('Kategori satışları yüklenemedi:', error);
            }
        }

        function displayCategorySales(categoryData) {
            const container = document.getElementById('category-sales');
            
            if (categoryData.length === 0) {
                container.innerHTML = '<tr><td colspan="4" style="text-align: center; padding: 2rem;">Veri bulunmuyor</td></tr>';
                return;
            }
            
            let html = '';
            categoryData.forEach(category => {
                html += `
                    <tr>
                        <td>${category.category}</td>
                        <td>${category.total_quantity}</td>
                        <td>${category.total_amount} ₺</td>
                        <td>${category.avg_price} ₺</td>
                    </tr>
                `;
            });
            
            container.innerHTML = html;
        }

        async function loadPopularItems() {
            try {
                const response = await fetch('api/index.php?action=get_popular_items');
                const data = await response.json();
                
                if (data.success) {
                    displayPopularItems(data.data);
                }
            } catch (error) {
                console.error('Popüler ürünler yüklenemedi:', error);
            }
        }

        function displayPopularItems(items) {
            const container = document.getElementById('popular-items');
            
            if (items.length === 0) {
                container.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 2rem;">Veri bulunmuyor</td></tr>';
                return;
            }
            
            let html = '';
            items.forEach((item, index) => {
                html += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.name}</td>
                        <td>${item.total_quantity}</td>
                        <td>${item.total_amount} ₺</td>
                        <td>${item.category}</td>
                    </tr>
                `;
            });
            
            container.innerHTML = html;
        }

        async function loadDetailedOrders() {
            try {
                const response = await fetch('api/index.php?action=get_orders');
                const data = await response.json();
                
                if (data.success) {
                    displayDetailedOrders(data.data);
                }
            } catch (error) {
                console.error('Detaylı siparişler yüklenemedi:', error);
            }
        }

        function displayDetailedOrders(orders) {
            const container = document.getElementById('detailed-orders-list');
            
            if (orders.length === 0) {
                container.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem;">Sipariş bulunmuyor</td></tr>';
                return;
            }
            
            let html = '';
            orders.forEach(order => {
                const statusClass = `status-${order.status}`;
                html += `
                    <tr>
                        <td>#${order.id}</td>
                        <td>${new Date(order.created_at).toLocaleDateString('tr-TR')}</td>
                        <td>${order.table_number || '-'}</td>
                        <td>${order.customer_name || '-'}</td>
                        <td>${order.total_amount} ₺</td>
                        <td><span class="status-badge ${statusClass}">${order.status}</span></td>
                    </tr>
                `;
            });
            
            container.innerHTML = html;
        }

        function generateReport() {
            const startDate = document.getElementById('start-date').value;
            const endDate = document.getElementById('end-date').value;
            const reportType = document.getElementById('report-type').value;
            
            if (!startDate || !endDate) {
                showToast('Lütfen tarih aralığını seçin', 'warning');
                return;
            }
            
            showToast('Rapor oluşturuluyor...', 'success');
            // Burada rapor oluşturma işlemi yapılabilir
        }

        function exportToCSV() {
            showToast('CSV dosyası indiriliyor...', 'success');
            // CSV export işlemi burada yapılabilir
        }

        function printReport() {
            window.print();
        }
    </script>

    <style>
        .stat-card {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
        }

        .stat-card h3 {
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: bold;
        }

        @media print {
            .header, .btn, .form-group {
                display: none !important;
            }
            
            .container {
                margin: 0;
                padding: 0;
            }
        }
    </style>
</body>
</html>

