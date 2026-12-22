    <?php
    $user = "root";
    $password = "root";
    $dbname = "GO";
    $host = "mysql-db";

    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $stmt = $pdo->query('SELECT arrival_city  FROM trips');
    require 'index.html';
    ?>
