<?php
    require 'AlunoTO.class.php';
    require 'Objeto1.class.php';
    require 'Calculadora.class.php';
  
    $meu_array = @array(); //instanciou um array

    print_r($meu_array);

    $meu_array[] = 'ariane'; //inseri itens sucessivos no array
    $meu_array[] = 'felipe';
    $meu_array[] = 'joao';
    $meu_array[] = 'amrcos';
    $meu_array[] = 'cesar';
    print_r($meu_array);

    foreach($meu_array as $item) { 
        echo $item. '<br>'; 
    } //varri o array - peguei item a item e fui apresentando

    $aluno = new AlunoTO(); //atribuimos uma instância do AlunoTo na variavel aluno
    print_r($aluno);

    $aluno->setNome('ariane'); //usamos o metodo setnome dentro do objeto para atribuir um valor na variavel privada -> private $nome;

    print_r($aluno);
    echo $aluno->getNome();

    $obj1 =new Objeto1();
    echo $obj1->pegarNome1();

    $calc =new Calculadora();
    $resultado =$calc->somaNumeros(10,3);
        echo $resultado;
?>