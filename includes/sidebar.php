<?php
/**
 * Sol Yan Menü (Sidebar) - Adisyo Benzeri
 */
?>

<!-- Sol Yan Menü -->
<div id="sidebar" class="sidebar">
    <!-- Menü Toggle Butonu -->
    <div class="sidebar-toggle" onclick="toggleSidebar()">
        <span></span>
        <span></span>
        <span></span>
    </div>
    
    <!-- Menü İçeriği -->
    <div class="sidebar-content">
        <!-- Header -->
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <div class="logo-icon">🍽️</div>
                <div class="logo-text">
                    <h2>Adisyo</h2>
                    <p>SADE CAFE - 69926</p>
                </div>
            </div>
            <div class="sidebar-version">2.16.71</div>
        </div>
        
        <!-- Ana Menü -->
        <nav class="sidebar-nav">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="?page=dashboard" class="nav-link">
                        <span class="nav-icon">🏠</span>
                        <span class="nav-text">Ana Sayfa</span>
                    </a>
                </li>
                
                <li class="nav-item has-submenu">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">⊞</span>
                        <span class="nav-text">Entegrasyon İşlemleri</span>
                        <span class="nav-arrow">▼</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="?page=menu" class="nav-link">
                        <span class="nav-icon">📱</span>
                        <span class="nav-text">Dijital Menu</span>
                        <span class="nav-badge">Yepyeni</span>
                    </a>
                </li>
                
                <li class="nav-item has-submenu">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">📋</span>
                        <span class="nav-text">Tanımlamalar</span>
                        <span class="nav-arrow">▼</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="?page=orders" class="nav-link">
                        <span class="nav-icon">🛍️</span>
                        <span class="nav-text">Sipariş</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">🖥️</span>
                        <span class="nav-text">Mutfak</span>
                    </a>
                </li>
                
                <li class="nav-item has-submenu">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">💎</span>
                        <span class="nav-text">İşlemler</span>
                        <span class="nav-arrow">▼</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="?page=reports" class="nav-link">
                        <span class="nav-icon">📊</span>
                        <span class="nav-text">Raporlar</span>
                    </a>
                </li>
                
                <li class="nav-item has-submenu">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">👥</span>
                        <span class="nav-text">Kullanıcılar</span>
                        <span class="nav-arrow">▼</span>
                    </a>
                </li>
                
                <li class="nav-item has-submenu">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">⚙️</span>
                        <span class="nav-text">Ayarlar</span>
                        <span class="nav-arrow">▼</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <span class="nav-icon">⊡</span>
                        <span class="nav-text">Uygulama Mağazası</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        <!-- Promosyon Bölümü -->
        <div class="sidebar-promo">
            <div class="promo-content">
                <div class="promo-icon">🚀</div>
                <div class="promo-text">
                    <h4>Planınızı Yükseltin</h4>
                    <p>Daha fazla özellik için üst plana geçin.</p>
                </div>
            </div>
            <button class="promo-btn">Yükselt</button>
        </div>
        
        <!-- Çıkış -->
        <div class="sidebar-footer">
            <a href="#" class="logout-link">
                <span class="logout-icon">⚡</span>
                <span class="logout-text">Çıkış Yap</span>
            </a>
        </div>
    </div>
</div>

<!-- Overlay -->
<div id="sidebar-overlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>
