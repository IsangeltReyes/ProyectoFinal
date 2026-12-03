<?php
class Database
{
    private $host = 'localhost';
    private $dbname = 'dblibreria';
    private $user = 'root';
    private $password = '';

    public function getConnection()
    {
        try {
            $db = new PDO("mysql:host=$this->host;dbname=$this->dbname;charset=utf8", $this->user, $this->password);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $db;
        } catch (PDOException $e) {
            die("Error de conexion: " . $e->getMessage());
        }
    }
}

$database = new Database();
$db = $database->getConnection();
