<?php
  $produtos=  $produtos = ['Produtos' => [
        [
            'nome' => 'Lápis',
            'Preço' => 2.50,
            'Qtd' => 50
        ],
        [
            'nome' => 'Ada Pascalina',
            'Preço' => 35,
            'Qtd' => 35
        ],
        [
            'nome' => 'Delphino da Silva',
            'Preço' => 26,
            'Qtd' => 'M'
        ]]];

    $json_str = json_encode($produtos);
    echo "$json_str";
    file_put_contents("empregados.json", $json_str);
?>