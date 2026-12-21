<?php
/**
 * Connexion PDO centralisée.
 * Les secrets restent dans .env (non versionné) ou dans les variables d'environnement.
 */
class config
{
    private static ?PDO $pdo = null;
    private static ?array $configuration = null;

    private static function configuration(): array
    {
        if (self::$configuration !== null) {
            return self::$configuration;
        }

        $values = [];
        $envFile = __DIR__ . DIRECTORY_SEPARATOR . '.env';
        if (is_file($envFile) && is_readable($envFile)) {
            $parsed = parse_ini_file($envFile, false, INI_SCANNER_RAW);
            if (is_array($parsed)) {
                $values = $parsed;
            }
        }

        // Les variables du système ont priorité sur le fichier local.
        foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS', 'DB_CHARSET', 'GEMINI_API_KEY', 'GEMINI_MODEL'] as $key) {
            $value = getenv($key);
            if ($value !== false) {
                $values[$key] = $value;
            }
        }

        self::$configuration = $values;
        return $values;
    }

    public static function getConnexion(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $env = self::configuration();
        $host = trim((string)($env['DB_HOST'] ?? 'localhost'));
        $dbname = trim((string)($env['DB_NAME'] ?? ''));
        $username = (string)($env['DB_USER'] ?? 'root');
        $password = (string)($env['DB_PASS'] ?? '');
        $charset = trim((string)($env['DB_CHARSET'] ?? 'utf8mb4'));

        if ($dbname === '') {
            throw new RuntimeException(
                'DB_NAME est manquant. Copiez .env.example vers .env et indiquez le nom réel de votre base.'
            );
        }
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $charset)) {
            throw new RuntimeException('DB_CHARSET invalide.');
        }

        $dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";
        try {
            self::$pdo = new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_STRINGIFY_FETCHES => false,
            ]);
        } catch (PDOException $e) {
            error_log('[CarthageSante][database] ' . $e->getMessage());
            throw new RuntimeException(
                'Connexion MySQL impossible. Vérifiez DB_HOST, DB_NAME, DB_USER, DB_PASS et le service MySQL.'
            );
        }

        return self::$pdo;
    }

    public static function env(string $cle): string
    {
        $values = self::configuration();
        return (string)($values[$cle] ?? '');
    }
}
