<?php

namespace app\models;

use Yii;
use yii\base\Model;
use app\models\Users;

/**
 * ResetPasswordForm handles password reset requests.
 */
class ResetPasswordForm extends Model
{
    /**
     * @var string New password input by the user
     */
    public $password;

    /**
     * @var Users The user model associated with the reset token
     */
    private $_user;

    /**
     * Constructor
     *
     * @param string $token Password reset token
     * @param array $config
     * @throws \InvalidArgumentException if token is empty or invalid
     */
    public function __construct($token, $config = [])
    {
        if (empty($token)) {
            throw new \InvalidArgumentException('Password reset token cannot be blank.');
        }

        // Find user by token
        $this->_user = Users::findByPasswordResetToken($token);
        if (!$this->_user || !$this->_user->isPasswordResetTokenValid()) {
            throw new \InvalidArgumentException('Invalid or expired password reset token.');
        }

        parent::__construct($config);
    }

    /**
     * Validation rules
     *
     * @return array
     */
    public function rules()
    {
        return [
            ['password', 'required', 'message' => 'Password cannot be blank.'],
            ['password', 'string', 'min' => 6, 'message' => 'Password must be at least 6 characters.'],
        ];
    }

    /**
     * Resets the user's password
     *
     * @return bool Whether the password reset was successful
     */
    public function resetPassword()
    {
        $user = $this->_user;
        $user->setPassword($this->password);       // Hashes and sets the new password
        $user->removePasswordResetToken();         // Invalidate the token
        return $user->save(false);                 // Save without additional validation
    }
}
