<?php

namespace app\models;

use Yii;
use yii\base\Model;
use app\models\Users;

/**
 * ResetPasswordForm handles password reset via token.
 */
class ResetPasswordForm extends Model
{
    public $password; // New password input
    private $_user;   // The user associated with the token

    /**
     * Constructor.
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
     */
    public function rules()
    {
        return [
            [['password'], 'required', 'message' => 'Password cannot be blank.'],
            [['password'], 'string', 'min' => 6, 'message' => 'Password must be at least 6 characters long.'],
        ];
    }

    /**
     * Resets the user's password
     *
     * @return bool Whether the password was reset successfully
     */
    public function resetPassword()
    {
        $user = $this->_user;
        $user->setPassword($this->password);       // Hash and set new password
        $user->removePasswordResetToken();         // Remove the token
        return $user->save(false);                 // Save user without validation
    }
}
