<?php
trait Calculator{
    public function sum($a, $b){
        return $a + $b;
    }
    public function sub($a, $b){
        return $a - $b; 
    }
    public function mul($a, $b){
        return $a * $b;
    }
    public function div($a, $b){
        return $a / $b;
    }
    public function sqr($a){
        return sqrt($a);
    }
}

class Rettangolo{
    public $base;
    public $altezza;
    use Calculator;
    public function __construct($_base, $_altezza){
        $this->base = $_base;
        $this->altezza = $_altezza;
    }
    public function calcolaArea(){
        return $this->mul($this->base, $this->altezza);
    }
    public function calcolaPerimetro(){
        $sommabase = $this->mul($this->base, 2);
        $sommaltezza = $this->mul($this->altezza, 2);
        return $this->sum($sommabase, $sommaltezza);
    }
    public function calcolaDiagonale(){
        $basequadrata = $this->mul($this->base, $this->base);
        $altezzaquadrata = $this->mul($this->altezza, $this->altezza);
        $somma = $this->sum($basequadrata, $altezzaquadrata);
        return $this->sqr($somma);
    }
}

$rettangolo1 = new Rettangolo(45, 50);
echo $rettangolo1->calcolaPerimetro();