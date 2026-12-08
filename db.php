<?php
class config
{
    private static $pdo = null;
    private static $env = null;

    /** Charge .env uniquement s'il existe réellement. */
    private static function chargerEnv()
    {
        if (self::$env !== null) {
            return self::$env;
        }

        self::$env = [];
        $fichierEnv = __DIR__ . DIRECTORY_SEPARATOR . '.env';

        if (is_file($fichierEnv) && is_readable($fichierEnv)) {
            $valeurs = @parse_ini_file($fichierEnv, false, INI_SCANNER_RAW);
            if (is_array($valeurs)) {
                self::$env = $valeurs;
            }
        }

        return self::$env;
    }

    public static function getConnexion()
    {
        if (self::$pdo === null) {
            $env = self::chargerEnv();
            $host = $env['DB_HOST'] ?? 'localhost';
            $dbname = $env['DB_NAME'] ?? 'carthage_sante';
            $username = $env['DB_USER'] ?? 'root';
            $password = $env['DB_PASS'] ?? '';

            try {
                self::$pdo = new PDO(
                    "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
                    $username,
                    $password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            } catch (PDOException $e) {
                die('Erreur de connexion : ' . $e->getMessage());
            }
        }

        return self::$pdo;
    }

    public static function env($cle)
    {
        $env = self::chargerEnv();
        return $env[$cle] ?? '';
    }
}
?>
