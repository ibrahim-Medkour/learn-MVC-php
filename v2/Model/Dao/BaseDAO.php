<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

class BaseDAO
{
    protected PDO $connection;

    public function __construct()
    {
        $this->connection = getPDOConnection();
    }
}