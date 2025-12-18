<?php
function tabelPerkalian() {
    echo "<table>\n";
    echo "<thead>\n";
    echo "<tr>\n";
    echo "<th style='background-color: white;'>bilangan</th>\n";
    for ($kolom = 1; $kolom <= 10; $kolom++) {
        echo "<th style='background-color: #90EE90;'>$kolom</th>\n"; 
    }
    echo "</tr>\n";
    echo "</thead>\n";
    echo "<tbody>\n";
    for ($baris = 1; $baris <= 10; $baris++) {
        echo "<tr>\n";
        
        echo "<td style='background-color: lightgreen;'>$baris</td>\n"; 
        for ($kolom = 1; $kolom <= 10; $kolom++) {
            $hasil = $baris * $kolom;
            $style = "style='background-color: white;'"; 
            echo "<td $style>$hasil</td>\n";
        }
        echo "</tr>\n";
    }
    echo "</tbody>\n";
    echo "</table>\n";
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Tugas 2</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
            margin: 20px;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
            font-weight: bold;
        }
        th {
            background-color: #90EE90; 
        }
        td:first-child {
            background-color: lightgreen !important; 
        }
    </style>
</head>
<body>

<?php
tabelPerkalian();
?>

</body>
</html>