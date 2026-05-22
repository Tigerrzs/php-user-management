<?php
namespace App\Core;

interface AuthInterface {
    public function login($email, $password); // Defines authentication methods [cite: 405, 409]
    public function logout();
}