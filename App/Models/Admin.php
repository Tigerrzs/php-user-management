<?php
namespace App\Models;

use App\Core\AbstractUser;
use App\Core\AuthInterface;
use App\Core\LoggerTrait;
use App\Core\Database;
use PDO;

class Admin extends AbstractUser implements AuthInterface {
    use LoggerTrait;

    public function userRole() { 
        return "Admin";
    }

    public function register() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)");
        return $stmt->execute([
            ':name' => $this->name,
            ':email' => $this->email,
            ':password' => $this->password,
            ':role' => $this->userRole()
        ]);
    }

    public function login($email, $password) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email AND role = 'Admin'");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $this->logActivity("Admin " . $this->name . " logged in.");
            return "Admin logged in successfully.";
        }
        return "Invalid credentials.";
    }

    public function logout() {
        $this->logActivity("Admin " . $this->name . " logged out.");
        return "Admin logged out.";
    }
}