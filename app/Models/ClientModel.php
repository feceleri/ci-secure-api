<?php 

namespace App\Models;

use CodeIgniter\Model;

Class ClientModel extends Model
{
    protected $table = 'client';
    protected $allowedFields = ['name', 'email', 'retainer_fee'];
    protected $updatedField = 'updated_at'; 
    // protected $primaryKey = 'id';   

    public function findClientByEmail(string $email)
    {
        $client = $this->asArray()->where(['email' => $email])->first();

        if (!$client) {
            throw new \Exception("Client not found for email: " . $email);
        }
        return $client;
    }

    public function findClientById(int $id)
    {
        $client = $this->asArray()->where(['id' => $id])->first();

        if (!$client) {
            throw new \Exception("Client not found for ID: " . $id);
        }
        return $client;
    }
    
}