<?php
require 'autoload.php';

use App\Models\Admin;
use App\Models\RegularUser;
use App\Services\AuthService;
use App\Core\Database;

echo "<h2>--- User Management Database System Test ---</h2><br>";

// 1. Test Kullanıcı Nesnelerini Oluşturma
$admin = new Admin("Alice", "alice@example.com", "admin123");
$regularUser = new RegularUser("Bob", "bob@example.com", "user123");

// Veritabanı bağlantısını kontrol için alıyoruz
$db = Database::getInstance()->getConnection();

echo "<h3>[1] Registration Phase (Database Check)</h3>";

// Admin için mükerrer kayıt kontrolü
$stmt = $db->prepare("SELECT id FROM users WHERE email = :email");
$stmt->execute([':email' => $admin->getEmail()]);
if ($stmt->fetch()) {
    echo "Admin Alice ({$admin->getEmail()}) is already registered in the database. Skipping registration.<br>";
} else {
    echo "Registering Admin Alice... " . ($admin->register() ? "<font color='green'>Success!</font><br>" : "<font color='red'>Failed!</font><br>");
}

// Regular User için mükerrer kayıt kontrolü
$stmt = $db->prepare("SELECT id FROM users WHERE email = :email");
$stmt->execute([':email' => $regularUser->getEmail()]);
if ($stmt->fetch()) {
    echo "Regular User Bob ({$regularUser->getEmail()}) is already registered in the database. Skipping registration.<br>";
} else {
    echo "Registering Regular User Bob... " . ($regularUser->register() ? "<font color='green'>Success!</font><br>" : "<font color='red'>Failed!</font><br>");
}

echo "<hr>";

// 2. Giriş Kontrolleri (AuthService ve Polimorfizm Testi)
echo "<h3>[2] Authentication Phase (AuthService Test)</h3>";
$authService = new AuthService();

echo "<b>Testing Admin Login:</b><br>";
echo $authService->authenticate($admin, "alice@example.com", "admin123") . "<br><br>";

echo "<b>Testing Regular User Login:</b><br>";
echo $authService->authenticate($regularUser, "bob@example.com", "user123") . "<br><br>";

echo "<hr>";

// 3. Çıkış İşlemleri
echo "<h3>[3] Session Termination Phase</h3>";
echo $admin->logout() . "<br>";
echo $regularUser->logout() . "<br>";