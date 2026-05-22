<?php
namespace App\Core;

trait LoggerTrait {
    public function logActivity($message) {
        echo "[LOG]: " . $message . "<br>"; // Used to log user activity [cite: 413, 417, 418]
    }
}