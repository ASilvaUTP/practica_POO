<?php
require_once 'Figura.php';

class Circulo extends Figura {
    private $radio;
    
    public function __construct($radio) {
        $this->radio = $radio;
    }
    
    public function calcularArea() {
        return pi() * pow($this->radio, 2);
    }
    
    public function calcularPerimetro() {
        return 2 * pi() * $this->radio;
    }
    
    public function mostrarInformacion() {
        $area = number_format($this->calcularArea(), 2);
        $perimetro = number_format($this->calcularPerimetro(), 2);
        
        return "
        <div class='figure-card'>
            <h3> Círculo</h3>
            <p><strong>Radio:</strong> {$this->radio} unidades</p>
            <p class='area'>Área: $area unidades²</p>
            <p class='perimetro'>Perímetro: $perimetro unidades</p>
        </div>
        ";
    }
}
?>