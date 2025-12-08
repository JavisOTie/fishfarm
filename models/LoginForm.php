<?php

namespace app\models;

use Yii;
use yii\base\Model;
use app\models\Users;

class LoginForm extends Model
{
    public $user_id;
    public $password;
    public $rememberMe = true;

    /**
     * @var Users|null
     */
    private $_user = null;

    /**
     * Validation rules
     */
    public function rules()
    {
        return [
            [['user_id', 'password'], 'required'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    /**
     * Custom password validation
     */
    public function validatePassword($attribute, $params)
    {
        if ($this->hasErrors()) {
            return;
        }

        $user = $this->getUser();

        if (!$user) {
            $this->addError($attribute, 'User ID not found.');
            return;
        }

        if (!$user->validatePassword($this->password)) {
            $this->addError($attribute, 'Incorrect user ID or password.');
        }
    }

    /**
     * Attempt to log in the user
     */
    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login(
                $this->getUser(),
                $this->rememberMe ? 3600 * 24 * 30 : 0 // 30 days if rememberMe
            );
        }
        return false;
    }

    /**
     * Get the user based on user_id
     * @return Users|null
     */
    public function getUser()
    {
        if ($this->_user === null) {
            // Find user by user_id
            $this->_user = Users::findOne(['user_id' => $this->user_id]);
        }
        return $this->_user;
    }

    /**
     * Helper to get display name for logged-in user
     * Can be used in layouts or navbar
     * @return string|null
     */
    public function getDisplayName()
    {
        $user = $this->getUser();
        return $user ? $user->getDisplayName() : null;
    }
}
