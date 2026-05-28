<?php

class Database
{
    private $host = 'db';
    private $db = 'app_db';
    private $user = 'app_user';
    private $pass = 'superpassword';

    public function connect()
    {
        try {
            return new PDO(
                "pgsql:host={$this->host};dbname={$this->db}",
                $this->user,
                $this->pass
            );
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
}