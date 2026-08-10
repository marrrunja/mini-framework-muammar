<?php 

namespace App\Models;

use App\Models\Interfaces\CRUD\Deleteable;
use App\Models\Interfaces\CRUD\Insertable;
use App\Models\Interfaces\CRUD\Readable;
use App\Models\Interfaces\CRUD\Updateable;
use Override;
use PDO;

class User extends Model implements Readable, Insertable, Updateable, Deleteable
{
    // jika tidak ada table nya, buat dahulu table user dengan field id, name, dan email
    protected $table = "users";

    #[Override]
    public function getAllData(): mixed
    {
        $stmt = $this->connection->prepare("SELECT id, name, email FROM $this->table");
        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    #[Override]
    public function insert(array $data): mixed
    {
        try {
            $stmt = $this->connection->prepare("INSERT INTO $this->table (name, email) VALUES (:name, :email)");
            $stmt->bindParam("name", $data["name"], PDO::PARAM_STR);
            $stmt->bindParam("email", $data["email"], PDO::PARAM_STR);
            $stmt->execute();
    
            return $stmt->rowCount();
        } catch (\PDOException $e) {
            throw $e;
        }
    }

    #[Override]
    public function update(array $data): mixed
    {
        try {
            $stmt = $this->connection->prepare("UPDATE $this->table SET name=:name WHERE id=:id");
            $stmt->bindParam("name", $data["name"], PDO::PARAM_STR);
            $stmt->bindParam("id", $data["id"], PDO::PARAM_INT);
            $stmt->execute();
     
            return $stmt->rowCount();
        } catch (\PDOException $e) {
            throw $e;
        }

    }

    #[Override]
    public function delete(array $data): mixed
    {
        $stmt = $this->connection->prepare("DELETE FROM $this->table WHERE id=:id");
        $stmt->bindParam("id", $data["id"], PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount();
    }

    
}