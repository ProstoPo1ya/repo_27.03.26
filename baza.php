<?php
    $conn = new mysqli("localhost","root","", "dania");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <table>
    <th>Id</th>    
    <th>typ</th>
    <th>nazwa</th>
    <th>cena</th>
    <?php
    $sql = "SELECT * FROM dania";
    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()){
        echo"
        <tr>
            <td>{$row['id']}</td>
            <td>{$row['typ']}</td>
            <td>{$row['nazwa']}</td>
            <td>{$row['cena']}</td>
        </tr>
        ";
    }
    ?>
    </table>
</body>
</html>
<?php
$conn -> close();
?>
