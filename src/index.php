<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="get">
        <label for="">Tabuada</label><input type="number" name="txt_tab">
        <br>
        <label for="">Início</label><input type="number" name="txt_inicio">
        <br>
        <label for="">Termino</label><input type="number" name="txt_termino">
        <br>
        <input type="submit" value="Enviar" name="btn_enviar">
    </form>
    <?php
        if(isset($_GET['txt_tab'])){

            $tab = $_GET['txt_tab'];
    
            echo '<h1>Tabuada a ser construida '.$tab.'</h1>';
    
            for($x = 0; $x < 11; $x++){
                $result = $x*$tab;
                echo "<p>{$x} x {$tab} = <span style='color:red;'>{$result}</span></p>\n";
            }
        }

    ?>
</body>
</html>
