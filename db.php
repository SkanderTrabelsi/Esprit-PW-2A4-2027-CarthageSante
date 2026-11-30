<?php
class config
{
    private static $pdo = null;
    public static function getConnexion(){
        if (!isset(self::$pdo)) {
            $env = @parse_ini_file(__DIR__ . '/.env') ?: [];

            // Valeurs locales XAMPP par défaut. Les paramètres de .env restent prioritaires.
            $host = $env['DB_HOST'] ?? '127.0.0.1';
            $dbname = $env['DB_NAME'] ?? 'carthage_sante';
            $username = $env['DB_USER'] ?? 'root';
            $password = $env['DB_PASS'] ?? '';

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