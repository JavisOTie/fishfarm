<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Users extends ActiveRecord
{
    public static function tableName()
    {
        return 'users';
    }

    public function rules()
    {
        return [
            [['username', 'email', 'password_hash', 'full_name', 'phone_number', 'created_at', 'status'], 'default', 'value' => null],

            // Required field
            [['user_id'], 'required'],

            // Validate created_at (safe so datetime picker works)
            [['created_at'], 'safe'],

            // Length validations
            [['user_id', 'username'], 'string', 'max' => 50],
            [['email', 'full_name'], 'string', 'max' => 100],
            [['password_hash'], 'string', 'max' => 255],
            [['phone_number', 'status'], 'string', 'max' => 20],

            // Unique fields
            [['username'], 'unique'],
            [['email'], 'unique'],
            [['user_id'], 'unique'],

            // Custom validation
            ['user_id', 'match', 'pattern' => '/^[A-Za-z0-9_-]+$/', 'message' => 'User ID can only contain letters, numbers, underscores, and hyphens.'],

            ['phone_number', 'match', 'pattern' => '/^[0-9]{10,15}$/', 'message' => 'Phone number must contain only digits (10–15 digits).'],

            ['email', 'match', 'pattern' => '/^[a-zA-Z0-9._%+-]+@gmail\.com$/', 'message' => 'Email must be a valid Gmail address.'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'user_id' => 'User ID',
            'username' => 'Username',
            'email' => 'Email',
            'password_hash' => 'Password',
            'full_name' => 'Full Name',
            'phone_number' => 'Phone Number',
            'created_at' => 'Created At',
            'status' => 'Status',
        ];
    }

    public function getFarms()
    {
        return $this->hasMany(Farms::class, ['owner_id' => 'user_id']);
    }

    public function getRoles()
    {
        return $this->hasOne(Roles::class, ['role_id' => 'user_id']);
    }

    public function getUserRoles()
    {
        return $this->hasMany(UserRoles::class, ['user_id' => 'user_id']);
    }
}
