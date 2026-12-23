
<?php


// fonction database

function db() {

    static $pdo = null;

    if ($pdo === null) {

        $host = "localhost";
        $port = 3306;
        $dbname = "kari";
        $username = "root";
        $password = "MySqL2026MySqL";

        try {

            $pdo = new PDO(
                "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
                $username,
                $password
            );

            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        } catch (PDOException $e) {

            error_log($e->getMessage());

            die("Une erreur est survenue lors de la connexion à la base de données.");
        }
    }

    return $pdo;
}

// fonction redirect 

function redirect($url) {
    header("Location: " . $url);
    exit;
}

// fonction e 

function e($value){
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
     
}
