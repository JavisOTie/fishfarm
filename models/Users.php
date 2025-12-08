<?php

namespace app\models;

use Yii;
use app\models\Farms;
use app\models\Roles;
use yii\db\ActiveRecord;
use app\models\UserRoles;
use yii\web\IdentityInterface;

class Users extends ActiveRecord implements IdentityInterface
{
    /**
     * Table name
     */
    public static function tableName()
    {
        return 'users';
    }

    // ---------------- IdentityInterface methods ----------------

    /**
     * Find identity by ID
     */
    public static function findIdentity($id)
    {
        return static::findOne(['user_id' => $id]);
    }

    /**
     * Find identity by access token (optional)
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    /**
     * Find user by username
     */
    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    /**
     * Return unique ID for the user
     */
    public function getId()
    {
        return $this->user_id;
    }

    /**
     * Return auth key (not used in this example)
     */
    public function getAuthKey()
    {
        return $this->auth_key ?? null;
    }

    /**
     * Validate auth key (not used)
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    // ---------------- Password handling ----------------

    /**
     * Validate password against hash
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Set password hash
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    // ---------------- Validation Rules ----------------
    public function rules()
    {
        return [
            // Default values
            [['username', 'email', 'password_hash', 'full_name', 'phone_number', 'created_at', 'status'], 'default', 'value' => null],

            // Required fields
            [['user_id'], 'required'],

            // Safe datetime
            [['created_at'], 'safe'],

            // Length validations
            [['user_id', 'username'], 'string', 'max' => 50],
            [['email', 'full_name'], 'string', 'max' => 100],
            [['password_hash'], 'string', 'max' => 255],
            [['phone_number', 'status'], 'string', 'max' => 20],

            // Unique validations
            [['username'], 'unique'],
            [['email'], 'unique'],
            [['user_id'], 'unique'],

            // Custom validation patterns
            ['user_id', 'match', 'pattern' => '/^[A-Za-z0-9_-]+$/', 'message' => 'User ID can only contain letters, numbers, underscores, and hyphens.'],
            ['phone_number', 'match', 'pattern' => '/^[0-9]{10,15}$/', 'message' => 'Phone number must contain only digits (10–15 digits).'],
            ['email', 'match', 'pattern' => '/^[a-zA-Z0-9._%+-]+@gmail\.com$/', 'message' => 'Email must be a valid Gmail address.'],
        ];
    }

    // ---------------- Attribute Labels ----------------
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

    // ---------------- Relations ----------------

    /**
     * Get related farms
     */
    public function getFarms()
    {
        return $this->hasMany(Farms::class, ['owner_id' => 'user_id']);
    }

    /**
     * Get related roles (one-to-one)
     */
    public function getRoles()
    {
        return $this->hasOne(Roles::class, ['role_id' => 'user_id']);
    }

    /**
     * Get related user roles (one-to-many)
     */
    public function getUserRoles()
    {
        return $this->hasMany(UserRoles::class, ['user_id' => 'user_id']);
    }

    // ---------------- Helper Methods ----------------

    /**
     * Return display name for logged-in user
     */
    public function getDisplayName()
    {
        return $this->full_name ?: $this->username ?: $this->user_id;
    }
}
