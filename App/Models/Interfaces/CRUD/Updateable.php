<?php 

namespace App\Models\Interfaces\CRUD;
interface Updateable{
    public function update(array $data):mixed;
}
