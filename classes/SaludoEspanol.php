<?php
require_once 'Saludo.php';

class SaludoEspanol implements Saludo {
    public function saludar($nombre) {
        return "¡Hola $nombre! ¿Cómo estás hoy?";
    }
}
?>