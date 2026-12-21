
<?php

class config
{
    private static $pdo = null;

    public static function getConnexion()
    {
        if (self::$pdo === null) {

            $env = parse_ini_file(__DIR__ . '/.env');

            if ($env === false) {
                die("Erreur : fichier .env introuvable !");
            }

            $host = $env['DB_HOST'] ?? 'localhost';
            $dbname = $env['DB_NAME'] ?? '';
            $username = $env['DB_USER'] ?? 'root';
            $password = $env['DB_PASS'] ?? '';

            try {
                self::$pdo = new PDO(
                    "mysql:host=$host;dbname=$dbname;charset=utf8",
                    $username,
                    $password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );

            } catch (PDOException $e) {
                die("Erreur de connexion : " . $e->getMessage());
            }
        }

        return self::$pdo;
    }

    public static function env($cle)
    {
        $env = parse_ini_file(__DIR__ . '/.env');

        return $env[$cle] ?? '';
    }
}
?>
