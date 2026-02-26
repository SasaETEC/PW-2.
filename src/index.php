<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        // $nome = "José Silva";
        // $idade = 18;
        // $salario = 3500.77;
        // $casado = false;
        // $habilitado = true;
        // $cursos = ["php","bd","front-end"];
        // var_dump(
        //     $nome,
        //     $idade,
        //     $salario,
        //     $casado,
        //     $habilitado,
        //     $cursos
        // );
        // $cursos = 10;
        // var_dump($cursos);

        $result = 0.1 + 0.2;
        echo "<h1>".number_format($result,20)."</h1>";
        if($result == 0.3)
            echo "Igual";
        else
            echo "Diferente";

    ?>
</body>
</html>
