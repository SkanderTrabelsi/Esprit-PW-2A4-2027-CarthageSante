
<?php

class Database
{
    private $host = "localhost";
    private $db_name = "carthagesante";
    private $username = "root";
    private $password = "";

    public function getConnection()
    {
        $conn = null;

        try {
            $conn = new PDO(
                "mysql:host=" . $this->host .
                ";dbname=" . $this->db_name .
                ";charset=utf8mb4",
                $this->username,
                $this->password
            );

            $conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }

        return $conn;
    }
}
