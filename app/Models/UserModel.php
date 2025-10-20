<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user';
    protected $allowedFields = ['name', 'email', 'password'];
    protected $updatedField = 'updated_at';

    protected $beforeInsert = ['beforeInsert'];
    protected $beforeUpdate = ['beforeUpdate'];

    protected function beforeInsert(array $data): array
    {
        return $this->passwordHash($data);
    }
    protected function beforeUpdate(array $data): array
    {
        return $this->passwordHash($data);
    }

    private function passwordHash(array $data): array
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    public function findUserByEmail(string $email)
    {
        $user = $this->asArray()->where(['email' => $email])->first();

        if (!$user) {
            throw new \Exception("User not found for email: " . $email);
        }
        return $user;
    }
}
