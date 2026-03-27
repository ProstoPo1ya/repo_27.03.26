<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $zwierzeta = array("kot","pies","krolik","kon","tygrys","lew","mysz","papuga","pajak","swinia");
    echo $zwierzeta[0];
    echo $zwierzeta[1];
    echo $zwierzeta[2];
    echo $zwierzeta[3];
    echo $zwierzeta[4];
    echo $zwierzeta[5];
    echo $zwierzeta[6];
    echo $zwierzeta[7];
    echo $zwierzeta[8]; 
    echo $zwierzeta[9];
    echo Count($zwierzeta);
    for($i = 0;$i<Count($zwierzeta);$i++){
        echo "$zwierzeta[$i]";
    }
    echo "<hr>";
    for($i = 0; $i <= 10; $i+=2){
        echo "$i";
    }
    echo "<br>";
    for($i = 0; $i <= 10; $i++){
        if($i % 2 == 0){
            echo"$i";
        }
    }
    echo "<br>";
    for($i = 30; $i <= 100; $i+=10){
            echo "$i"; 
    }
    $nazwa= array("mango","kiwi","pomarancza","jablko","gruszka");
    $waga= array(66.0,56.98,46.0,35.78,35.97);
    $pochodzenie= array("Egipt","Polska","Turcja","Polska","Polska");
    $kolor= array("czerwone","brazowe","pomaranczowe","zielone","zolte");
    $cena= array(7.99,4.44,5.55,8.56,5.09);
    ?>
    <table>
        <tr>
            <th>nazwa</th>
            <th>waga</th>
            <th>pochodzenie</th>
            <th>kolor</th>
            <th>cena</th>
        </tr>
        <?php
        for($i=0;$i<Count($nazwa);$i++){
            echo
            "<tr>
                <td>$nazwa[$i]</td>
                <td>$waga[$i]</td>
                <td>$pochodzenie[$i]</td>
                <td>$kolor[$i]</td>
                <td>$cena[$i]</td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>