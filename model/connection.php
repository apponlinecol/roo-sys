<?php

class Connection
{
    private static ?Connection $instance = null;
    private PDO $conn;

    private function __construct()
    {
        $server = $_ENV['DB_HTTP_HOST'];
        $host = $_ENV['DB_HOST'];
        $dbName = $_ENV['DB_NAME'];
        $charset = 'utf8';

        if ($_SERVER['HTTP_HOST'] === $server ) { $user = $_ENV['DB_USER_L']; $pass = $_ENV['DB_PASS_L']; }
        else { $user = $_ENV['DB_USER_P']; $pass = $_ENV['DB_PASS_P']; }

        $dsn = "mysql:host=$host;dbname=$dbName;charset=$charset";
        try { $this->conn = new PDO($dsn, $user, $pass, [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8" ]); }
        catch (PDOException $e) { error_log('Database Connection Error: ' . $e->getMessage()); throw new Exception('Database connection failed.'); }
    }

    public static function connect(): PDO
    {
        if (self::$instance === null) { self::$instance = new self(); }
        return self::$instance->conn;
    }
}