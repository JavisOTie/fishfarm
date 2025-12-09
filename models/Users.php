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
        return static::findOne(['user_id' => $id, 'status' => 'active']);
    }

    /**
     * Find identity by access token (optional)
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    /**
     * Return unique ID for the user
     */
    public function getId()
    {
        return $this->user_id;
    }

    /**
     * Return auth key
     */
    public function getAuthKey()
    {
        if (empty($this->auth_key)) {
            $this->generateAuthKey();
            $this->save(false, ['auth_key']);
        }
        return $this->auth_key;
    }

    /**
     * Validate auth key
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

    /**
     * Generate random auth key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    // ---------------- Validation Rules ----------------
    public function rules()
    {
        return [
            [['username', 'email', 'password_hash', 'full_name', 'phone_number', 'created_at', 'status', 'auth_key'], 'default', 'value' => null],
            [['user_id'], 'required'],
            [['created_at'], 'safe'],
            [['user_id', 'username'], 'string', 'max' => 50],
            [['email', 'full_name'], 'string', 'max' => 100],
            [['password_hash'], 'string', 'max' => 255],
            [['phone_number', 'status', 'auth_key'], 'string', 'max' => 32],
            [['username'], 'unique'],
            [['email'], 'unique'],
            [['user_id'], 'unique'],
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
            'auth_key' => 'Auth Key',
        ];
    }

    // ---------------- Relations ----------------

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

    // ---------------- Helper Methods ----------------

    /**
     * Return display name for logged-in user
     */
    public function getDisplayName()
    {
        return $this->full_name ?: $this->username;
    }

    public function __get($name)
    {
        if ($name === 'displayName') {
            return $this->getDisplayName();
        }
        return parent::__get($name);
    }

    /**
     * Ensure auth_key is generated before saving a new user
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert && empty($this->auth_key)) {
                $this->generateAuthKey();
            }
            return true;
        }
        return false;
    }

    public function generatePasswordResetToken()
{
    $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    $this->password_reset_token_expire = date('Y-m-d H:i:s', time() + 3600); // valid for 1 hour
    return $this->save(false, ['password_reset_token', 'password_reset_token_expire']);
}

public function removePasswordResetToken()
{
    $this->password_reset_token = null;
    $this->password_reset_token_expire = null;
    return $this->save(false, ['password_reset_token', 'password_reset_token_expire']);
}

public static function findByPasswordResetToken($token)
{
    if (empty($token)) {
        return null;
    }

    return static::findOne([
        'password_reset_token' => $token,
        'status' => 'active',
    ]);
}

public function isPasswordResetTokenValid()
{
    if (empty($this->password_reset_token) || empty($this->password_reset_token_expire)) {
        return false;
    }
    return strtotime($this->password_reset_token_expire) >= time();
}

}
