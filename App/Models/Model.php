<?php 

namespace App\Models;

use App\Database\Database;

abstract class Model {
    protected ?\PDO $connection = null;
    protected $table = '';

    public function __construct()
    {
        $this->connection = Database::getConnection();
    }
}

