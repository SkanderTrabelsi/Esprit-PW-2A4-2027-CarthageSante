<?php
/**
 * Connexion PDO commune au projet Carthage Santé.
 * Les paramètres du fichier .env sont prioritaires ; sinon XAMPP local est utilisé.
 */
class config
{
    private static $pdo = null;

    public static function getConnexion(): PDO
    {
        if (self::$pdo === null) {
            $env = @parse_ini_file(__DIR__ . '/.env') ?: [];

            $host = $env['DB_HOST'] ?? '127.0.0.1';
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
                die('Erreur de connexion à la base de données : ' . $e->getMessage());
            }
        }

        return self::$pdo;
    }

    public static function env(string $cle): string
    {
        $env = @parse_ini_file(__DIR__ . '/.env') ?: [];
        return isset($env[$cle]) ? (string) $env[$cle] : '';
    }
}
