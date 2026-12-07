<?php
class config
{
    private static $pdo = null;
    private static $env = null;

    // lit une cle du .env (ex : config::env('APP_URL'))
    public static function env(string $key, $default = ''){
        if (self::$env === null) {
            $lu = @parse_ini_file(__DIR__ . '/.env');
            self::$env = ($lu === false) ? [] : $lu;
        }
        return self::$env[$key] ?? $default;
    }

    public static function getConnexion(){
        if (!isset(self::$pdo)) {
            $env = @parse_ini_file(__DIR__ . '/.env');
            if ($env === false) {
               die('Fichier .env introuvable dans ' . __DIR__);
            }

            $host = $env['DB_HOST'];
            $dbname = $env['DB_NAME'];
            $username = $env['DB_USER'];
            $password = $env['DB_PASS'];

            try {
                self::$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false //force la preparation des req
                    ]
                );
            } catch (Exception $e) {
                die('Erreur de connexion : ' . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
?>