<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada</title>
</head>
<body>
    <?php
        $tab = $_GET['txt_tab'];

        echo '<h1>Tabuada a ser construida '.$tab.'</h1>';

        for($x = 0; $x < 11; $x++){
            $result = $x*$tab;
            echo "<p>{$x} x {$tab} = <span style='color:red;'>{$result}</span></p>\n";
        }
    ?>
</body>
</html>