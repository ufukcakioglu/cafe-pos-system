<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bölge Yönetimi - Kafe POS Sistemi</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .areas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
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
        
        .area-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .area-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
        }
        
        .area-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            border-radius: 6px;
        }
        
        .area-description {
            color: #666;
            margin-bottom: 1rem;
        }
        
        .area-stats {
            display: flex;
            justify-content: space-between;
            color: #888;
            font-size: 0.9rem;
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
                    <li><a href="?page=areas" class="active">Bölgeler</a></li>
                    <li><a href="?page=tables">Masalar</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Bölge Yönetimi</h2>
                <button id="add-area-btn" class="btn btn-primary">+ Yeni Bölge</button>
            </div>
            <div class="areas-grid" id="areas-grid">
                <!-- Bölgeler buraya yüklenecek -->
            </div>
        </div>
    </div>

    <!-- Bölge Ekleme/Düzenleme Modal -->
    <div id="area-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-title">Yeni Bölge</h3>
                <span class="close">&times;</span>
            </div>
            <form id="area-form">
                <input type="hidden" id="area-id">
                <div class="form-group">
                    <label class="form-label">Bölge Adı</label>
                    <input type="text" id="area-name" class="form-control" placeholder="Örn: İç Mekan, Balkon" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Açıklama (Opsiyonel)</label>
                    <textarea id="area-description" class="form-control" rows="3" placeholder="Bölge hakkında açıklama..."></textarea>
                </div>
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <button type="button" id="cancel-area" class="btn btn-secondary">İptal</button>
                    <button type="submit" id="save-area" class="btn btn-primary">Kaydet</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let areas = [];
        let editingAreaId = null;

        // Sayfa yüklendiğinde
        document.addEventListener('DOMContentLoaded', function() {
            loadAreas();
            
            // Event listeners
            document.getElementById('add-area-btn').addEventListener('click', showAddAreaModal);
            document.getElementById('area-form').addEventListener('submit', saveArea);
            document.getElementById('cancel-area').addEventListener('click', hideModal);
            document.querySelector('.close').addEventListener('click', hideModal);
            document.getElementById('area-modal').addEventListener('click', function(e) {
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
                    displayAreas();
                }
            } catch (error) {
                console.error('Bölgeler yüklenemedi:', error);
            }
        }

        // Bölgeleri göster
        function displayAreas() {
            const areasGrid = document.getElementById('areas-grid');
            
            if (areas.length === 0) {
                areasGrid.innerHTML = '<p class="text-muted">Henüz bölge bulunmuyor. Yeni bölge ekleyin.</p>';
                return;
            }
            
            areasGrid.innerHTML = areas.map(area => `
                <div class="area-card">
                    <div class="area-header">
                        <div class="area-title">${area.name}</div>
                        <div class="area-actions">
                            <button class="btn btn-small btn-secondary" onclick="editArea(${area.id})">Düzenle</button>
                            <button class="btn btn-small btn-danger" onclick="deleteArea(${area.id})">Sil</button>
                        </div>
                    </div>
                    <div class="area-description">${area.description || 'Açıklama yok'}</div>
                    <div class="area-stats">
                        <span>Oluşturulma: ${new Date(area.created_at).toLocaleDateString('tr-TR')}</span>
                        <span>Durum: ${area.is_active ? 'Aktif' : 'Pasif'}</span>
                    </div>
                </div>
            `).join('');
        }

        // Yeni bölge modalını göster
        function showAddAreaModal() {
            editingAreaId = null;
            document.getElementById('modal-title').textContent = 'Yeni Bölge';
            document.getElementById('area-form').reset();
            document.getElementById('area-id').value = '';
            document.getElementById('area-modal').style.display = 'block';
        }

        // Bölge düzenleme modalını göster
        function editArea(areaId) {
            const area = areas.find(a => a.id == areaId);
            if (!area) return;
            
            editingAreaId = areaId;
            document.getElementById('modal-title').textContent = 'Bölge Düzenle';
            document.getElementById('area-id').value = area.id;
            document.getElementById('area-name').value = area.name;
            document.getElementById('area-description').value = area.description || '';
            document.getElementById('area-modal').style.display = 'block';
        }

        // Modalı gizle
        function hideModal() {
            document.getElementById('area-modal').style.display = 'none';
        }

        // Bölge kaydet
        async function saveArea(e) {
            e.preventDefault();
            
            const areaId = document.getElementById('area-id').value;
            const name = document.getElementById('area-name').value;
            const description = document.getElementById('area-description').value;
            
            if (!name.trim()) {
                alert('Bölge adı gerekli!');
                return;
            }
            
            try {
                const url = editingAreaId ? 'api/index.php?action=update_area' : 'api/index.php?action=create_area';
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: areaId,
                        name: name,
                        description: description
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert(editingAreaId ? 'Bölge güncellendi!' : 'Bölge oluşturuldu!');
                    hideModal();
                    loadAreas();
                } else {
                    alert('Hata: ' + data.message);
                }
            } catch (error) {
                console.error('Bölge kaydedilemedi:', error);
                alert('Bölge kaydedilemedi!');
            }
        }

        // Bölge sil
        async function deleteArea(areaId) {
            if (!confirm('Bu bölgeyi silmek istediğinizden emin misiniz?')) {
                return;
            }
            
            try {
                const response = await fetch('api/index.php?action=delete_area', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: areaId
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Bölge silindi!');
                    loadAreas();
                } else {
                    alert('Hata: ' + data.message);
                }
            } catch (error) {
                console.error('Bölge silinemedi:', error);
                alert('Bölge silinemedi!');
            }
        }
    </script>
</body>
</html>
