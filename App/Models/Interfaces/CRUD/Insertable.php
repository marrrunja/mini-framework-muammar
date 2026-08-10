<?php 

namespace App\Models\Interfaces\CRUD;

interface Insertable{
    public function insert(array $data):mixed;
}
