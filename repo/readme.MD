# zadanie

To zadanie dla mnie bylo w miare proste.

---

## 1. Naglowki
#  bazy danych
## html
### php

---

## 2. cos waznego
 `**zwierzeta**`
`*id*`
 `***gatunek***`

---

## 3. etapy

* zaimportowac baze danych
* conn open
* stworzyc tabele html
* napisac kod tak, aby pobraly nam sie dane z bazy danych do strony
* napisac css
* conn close

---

## 4. Kod i komendy
wazna czesc

```bash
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