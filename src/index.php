<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>   

    <fieldset style="max-width: 50%; margin: 0 auto;">
        <legend>Tabuada dinâmica</legend>
        <form method="get">
            <label for="">Início</label>
            <input type="number" name="txt_inicio">
            <br>
            <label for="">Fim</label>
            <input type="number" name="txt_fim">
            <br>
            <label for="">Tabuada</label>
            <input type="number" name="txt_tab">
            <br>
            <input type="submit" name="btn_calc" value="Calcular">
        </form>
    </fieldset>    

    <?php
        if(isset($_GET['btn_calc'])){
            $inicio =   $_GET['txt_inicio'];
            $fim    =   $_GET['txt_fim'];
            $tab    =   $_GET['txt_tab'];

            echo '<h1>Utilizando o for</h1>';
            for($i = $inicio; $i <= $fim; $i++){
                $result = $i * $tab;
                echo "<h3>{$i} x {$tab} = {$result}</h3>\n";
            }
            
            echo '<h1>Utilizando o while</h1>';
            while($inicio <= $fim){
                $result = $inicio * $tab;
                echo "<h3>{$inicio} x {$tab} = {$result}</h3>\n";
                $inicio++;
            }

            echo '<h1>Utilizando "do while"</h1>';
            do{
                $result = $inicio * $tab;
                echo "<h3>{$inicio} x {$tab} = {$result}</h3>\n";
                $inicio++;
            }while($inicio < $fim);

        }


        if(isset($_GET["tab"])){

            $tab = $_GET['tab'];
            
            // (x++) ou (x = x + 1) ou (x += 1)
            // x = 0 vai até 10
            echo '<h1>Utilizando o for</h1>';
            echo 
            '<pre>
            for($x=0; $x < 11; $x++){
                $result = $x * $tab;
                echo "< p>{$x} x {$tab} = {$result}< /p>";
            }
            </pre>';
            for($x=0; $x < 11; $x++){
                $result = $x * $tab;
                echo "<p>{$x} x {$tab} = {$result}</p>";
            }

            echo '<hr/>';
            echo '<h1>Utilizando o while</h1>';

            echo '
            <pre>
            $x = 0;
            while($x < 11){
                $result = $x * $tab;
                echo "< p>{$x} x {$tab} = {$result}< /p>";
                $x++;
            }
            </pre>
            ';

            $x = 0;
            while($x < 11){
                $result = $x * $tab;
                echo "<p>{$x} x {$tab} = {$result}</p>";
                $x++;
            }


            echo '<hr/>';
            echo '<h1>Utilizando o do while</h1>';

            echo '
            <pre>
            $x = 0;
            do
            {
                $result = $x * $tab;
                echo "< p>{$x} x {$tab} = {$result}< /p>";
                $x++;
            }while($x < 11);            
            </pre>
            ';

            $x = 0;
            do
            {
                $result = $x * $tab;
                echo "<p>{$x} x {$tab} = {$result}</p>";
                $x++;
            }while($x < 11);

        }
    ?>
</body>
</html>
