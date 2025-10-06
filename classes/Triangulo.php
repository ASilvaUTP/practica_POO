<?php
require_once 'Figura.php';

class Triangulo extends Figura {
    private $base;
    private $altura;
    private $lado1;
    private $lado2;
    private $lado3;
    
    public function __construct($base, $altura, $lado1 = null, $lado2 = null, $lado3 = null) {
        $this->base = $base;
        $this->altura = $altura;
        $this->lado1 = $lado1 ?: $base;
        $this->lado2 = $lado2 ?: sqrt(pow($base/2, 2) + pow($altura, 2));
        $this->lado3 = $lado3 ?: $this->lado2;
    }
    
    public function calcularArea() {
        return ($this->base * $this->altura) / 2;
    }
    
    public function calcularPerimetro() {
        return $this->lado1 + $this->lado2 + $this->lado3;
    }
    
    public function mostrarInformacion() {
        $area = $this->calcularArea();
        $perimetro = $this->calcularPerimetro();
        
        return "
        <div class='figure-card'>
            <h3> Triángulo</h3>
            <p><strong>Base:</strong> {$this->base} unidades</p>
            <p><strong>Altura:</strong> {$this->altura} unidades</p>
            <p class='area'>Área: $area unidades²</p>
            <p class='perimetro'>Perímetro: $perimetro unidades</p>
        </div>
        ";
    }
}
?>