<?php
namespace App\Core;

abstract class AbstractUser {
    protected $name;
    protected $email;
    protected $password;

    public function __construct($name, $email, $password) {
        $this->name = $name;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT); // Passwords are hashed [cite: 364, 392]
    }

    public function getName() { 
        return $this->name; 
    }
    
    public function getEmail() { 
        return $this->email; 
    }

    abstract public function userRole(); // Force child classes to implement userRole() [cite: 402]
    abstract public function register();
}