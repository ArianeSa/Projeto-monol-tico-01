<?php 

require 'Objeto2.class.php';
class Objeto1 {

    public function pegarNome1() {
        $obj2 =new Objeto2();
        $retorno_do_objeto2= $obj2->pegarNome1();
        return $retorno_do_objeto2;
    } //metodos

    public function pegarNome2() {
        return 'eu sou ariane2';
    }

    public function pegarNome3() {
        return 'eu sou ariane3';
    }
}






?>