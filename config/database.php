<?php
class Database
{
    private $host;
    private $dbname;
    private $user;
    private $pass;

    public function __construct()
    {
        // Lee las credenciales desde un archivo aparte
        $c = require __DIR__ . '/credenciales.php';
        $this->host   = $c['host'];
        $this->dbname = $c['dbname'];
        $this->user   = $c['user'];
        $this->pass   = $c['pass'];
    }

    // Devuelve la conexión PDO
    public function getConnection(): PDO
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $pdo = new PDO($dsn, $this->user, $this->pass);
            // Lanza excepciones si hay errores SQL
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Devuelve los resultados como arreglos asociativos
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $pdo;
        } catch (PDOException $e) {
            die('Error de conexión: ' . $e->getMessage());
        }
    }
}