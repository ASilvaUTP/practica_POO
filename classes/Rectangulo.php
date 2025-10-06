<?php
require_once 'Figura.php';

class Rectangulo extends Figura {
    private $largo;
    private $ancho;
    
    public function __construct($largo, $ancho) {
        $this->largo = $largo;
        $this->ancho = $ancho;
    }
    
    public function calcularArea() {
        return $this->largo * $this->ancho;
    }
    
    public function calcularPerimetro() {
        return 2 * ($this->largo + $this->ancho);
    }
    
    public function mostrarInformacion() {
        $area = $this->calcularArea();
        $perimetro = $this->calcularPerimetro();
        
        return "
        <div class='figure-card'>
            <h3> Rectángulo</h3>
            <p><strong>Largo:</strong> {$this->largo} unidades</p>
            <p><strong>Ancho:</strong> {$this->ancho} unidades</p>
            <p class='area'>Área: $area unidades²</p>
            <p class='perimetro'>Perímetro: $perimetro unidades</p>
        </div>
        ";
    }
}
?>