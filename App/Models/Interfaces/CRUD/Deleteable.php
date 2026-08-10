<?php 

namespace App\Models\Interfaces\CRUD;
interface Deleteable{
    public function delete(array $data):mixed;
}
