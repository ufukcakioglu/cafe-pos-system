<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masa Yönetimi - Kafe POS Sistemi</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .tables-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .area-section {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 2px solid #e0e0e0;
        }
        
        .area-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .area-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .add-table-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .add-table-btn:hover {
            background: #5a6fd8;
        }
        
        .tables-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 1rem;
        }
        
        .table-card {
            background: #f8f9fa;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .table-card:hover {
            border-color: #667eea;
            background: #f0f4ff;
        }
        
        .table-number {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }
        
        .table-name {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        .table-capacity {
            color: #888;
            font-size: 0.8rem;
        }
        
        .table-actions {
            margin-top: 0.5rem;
            display: flex;
            gap: 0.25rem;
            justify-content: center;
        }
        
        .btn-small {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
            border-radius: 4px;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .close {
            font-size: 1.5rem;
            cursor: pointer;
            color: #999;
        }
        
        .close:hover {
            color: #333;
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
                    <li><a href="?page=tables" class="active">Masalar</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Masa Yönetimi</h2>
                <p class="text-muted">Bölgelere göre masaları yönetin</p>
            </div>
            <div class="tables-container" id="tables-container">
                <!-- Masalar buraya yüklenecek -->
            </div>
        </div>
    </div>

    <!-- Masa Ekleme/Düzenleme Modal -->
    <div id="table-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-title">Yeni Masa</h3>
                <span class="close">&times;</span>
            </div>
            <form id="table-form">
                <input type="hidden" id="table-id">
                <input type="hidden" id="table-area-id">
                <div class="form-group">
                    <label class="form-label">Bölge</label>
                    <select id="area-select" class="form-control" required>
                        <option value="">Bölge seçin</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Masa Numarası</label>
                    <input type="text" id="table-number" class="form-control" placeholder="Örn: 1, 2, A1" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Masa Adı (Opsiyonel)</label>
                    <input type="text" id="table-name" class="form-control" placeholder="Örn: VIP Masa, Köşe Masa">
                </div>
                <div class="form-group">
                    <label class="form-label">Kapasite</label>
                    <input type="number" id="table-capacity" class="form-control" min="1" max="20" value="4" required>
                </div>
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <button type="button" id="cancel-table" class="btn btn-secondary">İptal</button>
                    <button type="submit" id="save-table" class="btn btn-primary">Kaydet</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let areas = [];
        let tables = [];
        let editingTableId = null;
        let currentAreaId = null;

        // Sayfa yüklendiğinde
        document.addEventListener('DOMContentLoaded', function() {
            loadAreas();
            loadTables();
            
            // Event listeners
            document.getElementById('table-form').addEventListener('submit', saveTable);
            document.getElementById('cancel-table').addEventListener('click', hideModal);
            document.querySelector('.close').addEventListener('click', hideModal);
            document.getElementById('table-modal').addEventListener('click', function(e) {
                if (e.target === this) hideModal();
            });
        });

        // Bölgeleri yükle
        async function loadAreas() {
            try {
                const response = await fetch('api/index.php?action=get_areas');
                const data = await response.json();
                
                if (data.success) {
                    areas = data.data;
                    updateAreaSelect();
                }
            } catch (error) {
                console.error('Bölgeler yüklenemedi:', error);
            }
        }

        // Masaları yükle
        async function loadTables() {
            try {
                const response = await fetch('api/index.php?action=get_tables');
                const data = await response.json();
                
                if (data.success) {
                    tables = data.data;
                    displayTables();
                }
            } catch (error) {
                console.error('Masalar yüklenemedi:', error);
            }
        }

        // Bölge seçimini güncelle
        function updateAreaSelect() {
            const areaSelect = document.getElementById('area-select');
            areaSelect.innerHTML = '<option value="">Bölge seçin</option>' + 
                areas.map(area => `<option value="${area.id}">${area.name}</option>`).join('');
        }

        // Masaları göster
        function displayTables() {
            const tablesContainer = document.getElementById('tables-container');
            
            if (areas.length === 0) {
                tablesContainer.innerHTML = '<p class="text-muted">Önce bölge oluşturun.</p>';
                return;
            }
            
            const groupedTables = {};
            tables.forEach(table => {
                if (!groupedTables[table.area_id]) {
                    groupedTables[table.area_id] = [];
                }
                groupedTables[table.area_id].push(table);
            });
            
            tablesContainer.innerHTML = areas.map(area => {
                const areaTables = groupedTables[area.id] || [];
                return `
                    <div class="area-section">
                        <div class="area-header">
                            <div class="area-title">
                                <span>🏢</span>
                                <span>${area.name}</span>
                            </div>
                            <button class="add-table-btn" onclick="showAddTableModal(${area.id})">
                                + Masa Ekle
                            </button>
                        </div>
                        <div class="tables-grid">
                            ${areaTables.map(table => `
                                <div class="table-card">
                                    <div class="table-number">${table.table_number}</div>
                                    <div class="table-name">${table.table_name || ''}</div>
                                    <div class="table-capacity">Kapasite: ${table.capacity}</div>
                                    <div class="table-actions">
                                        <button class="btn btn-small btn-secondary" onclick="editTable(${table.id})">Düzenle</button>
                                        <button class="btn btn-small btn-danger" onclick="deleteTable(${table.id})">Sil</button>
                                    </div>
                                </div>
                            `).join('')}
                            ${areaTables.length === 0 ? '<p class="text-muted">Bu bölgede masa bulunmuyor.</p>' : ''}
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Yeni masa modalını göster
        function showAddTableModal(areaId) {
            editingTableId = null;
            currentAreaId = areaId;
            document.getElementById('modal-title').textContent = 'Yeni Masa';
            document.getElementById('table-form').reset();
            document.getElementById('table-id').value = '';
            document.getElementById('table-area-id').value = areaId;
            document.getElementById('area-select').value = areaId;
            document.getElementById('table-modal').style.display = 'block';
        }

        // Masa düzenleme modalını göster
        function editTable(tableId) {
            const table = tables.find(t => t.id == tableId);
            if (!table) return;
            
            editingTableId = tableId;
            document.getElementById('modal-title').textContent = 'Masa Düzenle';
            document.getElementById('table-id').value = table.id;
            document.getElementById('table-area-id').value = table.area_id;
            document.getElementById('area-select').value = table.area_id;
            document.getElementById('table-number').value = table.table_number;
            document.getElementById('table-name').value = table.table_name || '';
            document.getElementById('table-capacity').value = table.capacity;
            document.getElementById('table-modal').style.display = 'block';
        }

        // Modalı gizle
        function hideModal() {
            document.getElementById('table-modal').style.display = 'none';
        }

        // Masa kaydet
        async function saveTable(e) {
            e.preventDefault();
            
            const tableId = document.getElementById('table-id').value;
            const areaId = document.getElementById('area-select').value;
            const tableNumber = document.getElementById('table-number').value;
            const tableName = document.getElementById('table-name').value;
            const capacity = document.getElementById('table-capacity').value;
            
            if (!areaId || !tableNumber || !capacity) {
                alert('Lütfen tüm gerekli alanları doldurun!');
                return;
            }
            
            try {
                const url = editingTableId ? 'api/index.php?action=update_table' : 'api/index.php?action=create_table';
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: tableId,
                        area_id: areaId,
                        table_number: tableNumber,
                        table_name: tableName,
                        capacity: capacity
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert(editingTableId ? 'Masa güncellendi!' : 'Masa oluşturuldu!');
                    hideModal();
                    loadTables();
                } else {
                    alert('Hata: ' + data.message);
                }
            } catch (error) {
                console.error('Masa kaydedilemedi:', error);
                alert('Masa kaydedilemedi!');
            }
        }

        // Masa sil
        async function deleteTable(tableId) {
            if (!confirm('Bu masayı silmek istediğinizden emin misiniz?')) {
                return;
            }
            
            try {
                const response = await fetch('api/index.php?action=delete_table', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: tableId
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Masa silindi!');
                    loadTables();
                } else {
                    alert('Hata: ' + data.message);
                }
            } catch (error) {
                console.error('Masa silinemedi:', error);
                alert('Masa silinemedi!');
            }
        }
    </script>
</body>
</html>
