<?php  

namespace App\Services;

use App\Models\User;

class UserService 
{

    private User $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function getAllData()
    {
        return $this->user->getAllData();
    }

    public function insert(array $data, ?string &$error = null)
    {
        try {
            return $this->user->insert($data);
        } catch (\Exception $e) {
            $error = $e->getMessage();
            return 0;
        }
    }

    public function update(array $data, ?string &$error = null)
    {
        try {
            return $this->user->update($data);
        } catch (\Exception $e) {
            $error = $e->getMessage();
            return 0;
        }
    }

    public function delete(array $data, ?string &$error = null)
    {
        try {
            return $this->user->delete($data);
        } catch (\Exception $e) {
            $error = $e->getMessage();
            return 0;
        }
    }
}
