<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menü Yönetimi - Kafe POS Sistemi</title>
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
        <!-- Menü Yönetimi -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Menü Yönetimi</h2>
                <div style="display: flex; gap: 1rem;">
                    <button onclick="showAddMenuForm()" class="btn btn-primary">Yeni Menü Öğesi</button>
                    <button onclick="loadMenuItems()" class="btn btn-success">Yenile</button>
                </div>
            </div>
            
            <!-- Menü Öğeleri Listesi -->
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ad</th>
                            <th>Kategori</th>
                            <th>Fiyat</th>
                            <th>Durum</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody id="menu-items-table">
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2rem;">
                                <div class="loading"></div>
                                <p>Menü öğeleri yükleniyor...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Menü Öğesi Ekleme/Düzenleme Modal -->
    <div id="menu-modal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-title">Yeni Menü Öğesi</h3>
                <span onclick="closeMenuModal()" class="close">&times;</span>
            </div>
            <form id="menu-form">
                <input type="hidden" id="menu-id" value="">
                <div class="form-group">
                    <label class="form-label">Ad</label>
                    <input type="text" id="menu-name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Açıklama</label>
                    <textarea id="menu-description" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Fiyat (₺)</label>
                    <input type="number" id="menu-price" class="form-control" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select id="menu-category" class="form-control" required>
                        <option value="">Kategori Seçin</option>
                        <option value="İçecekler">İçecekler</option>
                        <option value="Kahvaltı">Kahvaltı</option>
                        <option value="Ana Yemekler">Ana Yemekler</option>
                        <option value="Tatlılar">Tatlılar</option>
                        <option value="Atıştırmalıklar">Atıştırmalıklar</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Resim URL (Opsiyonel)</label>
                    <input type="url" id="menu-image" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">
                        <input type="checkbox" id="menu-available" checked> Mevcut
                    </label>
                </div>
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <button type="button" onclick="closeMenuModal()" class="btn btn-danger">İptal</button>
                    <button type="submit" class="btn btn-primary">Kaydet</button>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        // Menü yönetimi özel fonksiyonları
        document.addEventListener('DOMContentLoaded', function() {
            loadMenuItems();
            setupMenuForm();
        });

        async function loadMenuItems() {
            try {
                const response = await fetch('api/index.php?action=get_menu_items');
                const data = await response.json();
                
                if (data.success) {
                    displayMenuItemsTable(data.data);
                } else {
                    showToast('Menü öğeleri yüklenirken hata oluştu', 'error');
                }
            } catch (error) {
                console.error('Menü yükleme hatası:', error);
                showToast('Bağlantı hatası', 'error');
            }
        }

        function displayMenuItemsTable(menuItems) {
            const container = document.getElementById('menu-items-table');
            
            if (menuItems.length === 0) {
                container.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem;">Henüz menü öğesi bulunmuyor</td></tr>';
                return;
            }
            
            let html = '';
            menuItems.forEach(item => {
                const statusClass = item.is_available ? 'status-completed' : 'status-cancelled';
                const statusText = item.is_available ? 'Mevcut' : 'Mevcut Değil';
                
                html += `
                    <tr>
                        <td>${item.id}</td>
                        <td>${item.name}</td>
                        <td>${item.category}</td>
                        <td>${item.price} ₺</td>
                        <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                        <td>
                            <button onclick="editMenuItem(${item.id})" class="btn btn-sm btn-warning">Düzenle</button>
                            <button onclick="deleteMenuItem(${item.id})" class="btn btn-sm btn-danger">Sil</button>
                        </td>
                    </tr>
                `;
            });
            
            container.innerHTML = html;
        }

        function showAddMenuForm() {
            document.getElementById('modal-title').textContent = 'Yeni Menü Öğesi';
            document.getElementById('menu-form').reset();
            document.getElementById('menu-id').value = '';
            document.getElementById('menu-available').checked = true;
            document.getElementById('menu-modal').style.display = 'block';
        }

        function editMenuItem(id) {
            // Menü öğesi bilgilerini yükle ve formu doldur
            fetch(`api/index.php?action=get_menu_item&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const item = data.data;
                        document.getElementById('modal-title').textContent = 'Menü Öğesi Düzenle';
                        document.getElementById('menu-id').value = item.id;
                        document.getElementById('menu-name').value = item.name;
                        document.getElementById('menu-description').value = item.description || '';
                        document.getElementById('menu-price').value = item.price;
                        document.getElementById('menu-category').value = item.category;
                        document.getElementById('menu-image').value = item.image || '';
                        document.getElementById('menu-available').checked = item.is_available == 1;
                        document.getElementById('menu-modal').style.display = 'block';
                    }
                })
                .catch(error => {
                    console.error('Menü öğesi yükleme hatası:', error);
                    showToast('Menü öğesi yüklenemedi', 'error');
                });
        }

        function deleteMenuItem(id) {
            if (confirm('Bu menü öğesini silmek istediğinizden emin misiniz?')) {
                fetch('api/index.php?action=delete_menu_item', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Menü öğesi silindi', 'success');
                        loadMenuItems();
                    } else {
                        showToast('Silme işlemi başarısız: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Silme hatası:', error);
                    showToast('Bağlantı hatası', 'error');
                });
            }
        }

        function closeMenuModal() {
            document.getElementById('menu-modal').style.display = 'none';
        }

        function setupMenuForm() {
            document.getElementById('menu-form').addEventListener('submit', function(e) {
                e.preventDefault();
                saveMenuItem();
            });
        }

        async function saveMenuItem() {
            const formData = {
                id: document.getElementById('menu-id').value,
                name: document.getElementById('menu-name').value,
                description: document.getElementById('menu-description').value,
                price: document.getElementById('menu-price').value,
                category: document.getElementById('menu-category').value,
                image: document.getElementById('menu-image').value,
                is_available: document.getElementById('menu-available').checked ? 1 : 0
            };

            try {
                const action = formData.id ? 'update_menu_item' : 'create_menu_item';
                const response = await fetch(`api/index.php?action=${action}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(formData)
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showToast('Menü öğesi kaydedildi', 'success');
                    closeMenuModal();
                    loadMenuItems();
                } else {
                    showToast('Kaydetme işlemi başarısız: ' + data.message, 'error');
                }
            } catch (error) {
                console.error('Kaydetme hatası:', error);
                showToast('Bağlantı hatası', 'error');
            }
        }

        // Modal dışına tıklandığında kapat
        window.onclick = function(event) {
            const modal = document.getElementById('menu-modal');
            if (event.target == modal) {
                closeMenuModal();
            }
        }
    </script>

    <style>
        .modal {
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            margin: 0;
        }

        .close {
            font-size: 2rem;
            font-weight: bold;
            cursor: pointer;
            color: #999;
        }

        .close:hover {
            color: #333;
        }

        .modal form {
            padding: 1.5rem;
        }

        .table-container {
            overflow-x: auto;
        }
    </style>
</body>
</html>

