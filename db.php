<?php
/**
 * Connexion PDO commune au projet Carthage Santé.
 * Les paramètres du fichier .env sont prioritaires ; sinon XAMPP local est utilisé.
 */
class config
{
    private static $pdo = null;

    public static function getConnexion(){
        if (!isset(self::$pdo)) {
            $env = @parse_ini_file(__DIR__ . '/.env');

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

    // ne5tho el valeur du GOOGLE_CLIENT_ID
    public static function env($cle){
        $env = @parse_ini_file(__DIR__ . '/.env');
        // si la cle existe on renvoie sa valeur, sinon texte vide
        if (isset($env[$cle])) {
            return $env[$cle];
        } else {
            return '';
        }
    }
}
