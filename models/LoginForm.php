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
            // Login using Yii::$app->user
            return Yii::$app->user->login(
                $this->getUser(),
                $this->rememberMe ? 3600 * 24 * 30 : 0 // 30 days
            );
        }
        return false;
    }

    /**
     * Get the user based on user_id
     * @return Users|null
     */
    // public function getUser()
    // {
    //     if ($this->_user === null) {
    //         // Fetch user by user_id from DB
    //         $this->_user = Users::find()
    //             ->where(['user_id' => $this->user_id, 'status' => 'active'])
    //             ->one();
    //     }
    //     return $this->_user;
    // }
    public function getUser()
{
    if ($this->_user === null) {
        $this->_user = Users::findOne(['user_id' => $this->user_id, 'status' => 'active']);
    }
    return $this->_user;
}

    /**
     * Get the display name of the logged-in user
     * Fallbacks: full_name -> username -> user_id
     * @return string
     */
    public static function getLoggedInName()
    {
        $user = Yii::$app->user->identity;

        if (!$user) {
            return 'Guest';
        }

        return $user->full_name ?: $user->username ?: $user->user_id;
    }
}
