<?php
    $conn = new mysqli("localhost","root","", "dania");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            border-collapse:collapse;
        }
        td,th{
            border: 1px solid black;
        }
        .obraz
        
        
        {
            width:100px;
            height:100px;
        }
    </style>
</head>
<body>
    
    <table>
    <th>Id</th>    
    <th>Gromady_id</th>
    <th>Odzywianie_id</th>
    <th>gatunek</th>
    <th>wystepowanie</th>
    <th>czy_zagrozony</th>
    <th>obraz</th>
    <?php
    $sql = "SELECT * FROM zwierzeta";
    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()){
        echo"
        <tr>
            <td>{$row['id']}</td>
            <td>{$row['Gromady_id']}</td>
            <td>{$row['Odzywianie_id']}</td>
            <td>{$row['gatunek']}</td>
            <td>{$row['wystepowanie']}</td>
            <td>{$row['czy_zagrozony']}</td>
            <td><img class ='obraz' src='{$row['obraz']}'></td>
        </tr>";
    }
    ?>
    </table>
</body>
</html>
<?php
$conn -> close();
?>