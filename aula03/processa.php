<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preocessa</title>
</head>
<body>
    <?php 
        $nome= $_POST['nome'];
        $idade= $_POST['idade'];
        $email= $_POST['email'];
        $anoatual= date('Y');
        $anonasc= $anoatual - $idade;
    ?>

    <p>Seu nome é: <?php echo $nome;?></p>
    <p>Você tem: <?php echo $idade;?> Anos de idade </p>
    <p>Seu email é:  <?php echo $email;?></p>
    <p>Seu ano de nascimento é: <?php echo $anonasc;?></p>
    <hr>

    <?php 
    if ($idade >= 18){
            echo "<p style='color: red';>VOCÊ É MAIOR DE IDADE - COR VERMELHA</p>";
        } else {
            echo "<p style='color:blue';>VOCÊ É MENOR DE IDADE - COR AZUL</p>";
        }   

        echo "<h1>Lista de Clientes</h1>";
        echo "<ul>";
        //LAÇO DE REP
        for ($i=1; $i <= 3 ; $i++) { 
            echo "<l1>Cliente $i</l1> <br>";
        }
        echo "<ul>";



    ?>  
    <hr>
    <!-- <h1>Lista de Clientes</h1>
    <ul>
        <l1>CLiente 1</l1>
        <l1>CLiente 2</l1>
        <l1>CLiente 3</l1>
    </ul> -->




    
</body>
</html>

