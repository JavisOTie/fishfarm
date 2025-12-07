<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "user_roles".
 *
 * @property string $user_role_id
 * @property string|null $user_id
 * @property string|null $role_id
 * @property string|null $assigned_by
 * @property string|null $assigned_at
 * @property string|null $expires_at
 * @property string|null $status
 *
 * @property Roles $role
 * @property Users $user
 */
class UserRoles extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_roles';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'role_id', 'assigned_by', 'assigned_at', 'expires_at', 'status'], 'default', 'value' => null],
            [['user_role_id'], 'required'],
            [['assigned_at', 'expires_at'], 'safe'],
            [['user_role_id', 'user_id', 'role_id', 'assigned_by'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 20],
            [['user_role_id'], 'unique'],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Roles::class, 'targetAttribute' => ['role_id' => 'role_id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'user_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'user_role_id' => 'User Role ID',
            'user_id' => 'User ID',
            'role_id' => 'Role ID',
            'assigned_by' => 'Assigned By',
            'assigned_at' => 'Assigned At',
            'expires_at' => 'Expires At',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[Role]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRole()
    {
        return $this->hasOne(Roles::class, ['role_id' => 'role_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['user_id' => 'user_id']);
    }

}
