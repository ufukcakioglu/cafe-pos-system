<?php
/**
 * Kafe POS Sistemi - Kurulum Scripti
 */

// Hata raporlamayı aç
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Veritabanı bağlantı bilgileri
$host = 'localhost';
$db_name = 'cafe_pos';
$username = 'root';
$password = '';

// Kurulum durumu
$installation_complete = false;
$error_message = '';

if ($_POST) {
    try {
        // Veritabanı bağlantısını test et
        $pdo = new PDO("mysql:host=$host", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Veritabanını oluştur
        $pdo->exec("CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE $db_name");
        
        // SQL dosyasını oku ve çalıştır
        $sql_file = __DIR__ . '/sql/database.sql';
        if (file_exists($sql_file)) {
            $sql = file_get_contents($sql_file);
            
            // SQL komutlarını ayır ve çalıştır
            $statements = explode(';', $sql);
            foreach ($statements as $statement) {
                $statement = trim($statement);
                if (!empty($statement)) {
                    $pdo->exec($statement);
                }
            }
        }
        
        // Yapılandırma dosyasını güncelle
        $config_content = "<?php
/**
 * Veritabanı Bağlantı Sınıfı
 */
class Database {
    private \$host = '$host';
    private \$db_name = '$db_name';
    private \$username = '$username';
    private \$password = '$password';
    private \$conn;

    public function getConnection() {
        \$this->conn = null;
        
        try {
            \$this->conn = new PDO(
                \"mysql:host=\" . \$this->host . \";dbname=\" . \$this->db_name . \";charset=utf8\",
                \$this->username,
                \$this->password
            );
            \$this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            \$this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException \$exception) {
            echo \"Bağlantı hatası: \" . \$exception->getMessage();
        }
        
        return \$this->conn;
    }
}
?>";
        
        file_put_contents(__DIR__ . '/config/database.php', $config_content);
        
        $installation_complete = true;
        
    } catch (Exception $e) {
        $error_message = 'Kurulum hatası: ' . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kafe POS Sistemi - Kurulum</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .install-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            padding: 3rem;
            max-width: 600px;
            width: 100%;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .logo h1 {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        
        .logo p {
            color: #666;
            font-size: 1.1rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .requirements {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        
        .requirements h3 {
            margin-bottom: 1rem;
            color: #333;
        }
        
        .requirements ul {
            list-style: none;
            padding: 0;
        }
        
        .requirements li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .requirements li:last-child {
            border-bottom: none;
        }
        
        .check {
            color: #28a745;
            font-weight: bold;
        }
        
        .cross {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="logo">
            <h1>☕ Kafe POS</h1>
            <p>Sistem Kurulumu</p>
        </div>
        
        <?php if ($installation_complete): ?>
            <div class="success">
                <h3>✅ Kurulum Başarılı!</h3>
                <p>Kafe POS sistemi başarıyla kuruldu. Artık sistemi kullanmaya başlayabilirsiniz.</p>
                <br>
                <a href="index.php" class="btn">Sisteme Giriş Yap</a>
            </div>
        <?php else: ?>
            <div class="requirements">
                <h3>📋 Sistem Gereksinimleri</h3>
                <ul>
                    <li>
                        PHP 7.4+ 
                        <?php echo version_compare(PHP_VERSION, '7.4.0', '>=') ? '<span class="check">✓</span>' : '<span class="cross">✗</span>'; ?>
                    </li>
                    <li>
                        MySQL 5.7+ 
                        <span class="check">✓</span>
                    </li>
                    <li>
                        PDO MySQL Extension 
                        <?php echo extension_loaded('pdo_mysql') ? '<span class="check">✓</span>' : '<span class="cross">✗</span>'; ?>
                    </li>
                    <li>
                        Yazma İzni 
                        <?php echo is_writable(__DIR__) ? '<span class="check">✓</span>' : '<span class="cross">✗</span>'; ?>
                    </li>
                </ul>
            </div>
            
            <?php if ($error_message): ?>
                <div class="error">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Veritabanı Sunucusu</label>
                    <input type="text" name="host" class="form-control" value="<?php echo $host; ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Veritabanı Adı</label>
                    <input type="text" name="db_name" class="form-control" value="<?php echo $db_name; ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Kullanıcı Adı</label>
                    <input type="text" name="username" class="form-control" value="<?php echo $username; ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Şifre</label>
                    <input type="password" name="password" class="form-control" value="<?php echo $password; ?>">
                </div>
                
                <button type="submit" class="btn">Kurulumu Başlat</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>

