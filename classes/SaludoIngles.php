<?php
require_once 'Saludo.php';

class SaludoIngles implements Saludo {
    public function saludar($nombre) {
        return "Hello $nombre! How are you today?";
    }
}
?>