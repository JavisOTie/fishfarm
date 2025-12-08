<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "roles".
 *
 * @property string $role_id
 * @property string|null $role_name
 * @property string|null $description
 * @property string|null $created_at
 * @property string|null $status
 *
 * @property Permissions[] $permissions
 * @property Users $role
 * @property UserRoles[] $userRoles
 */
class Roles extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'roles';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['role_name', 'description', 'created_at', 'status'], 'default', 'value' => null],
            [['role_id'], 'required'],
            [['description'], 'string'],
            [['created_at'], 'safe'],
            [['role_id', 'role_name'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 20],
            [['role_id'], 'unique'],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['role_id' => 'user_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'role_id' => 'Assigned to',
            'role_name' => 'Role Name',
            'description' => 'Description',
            'created_at' => 'Created At',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[Permissions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPermissions()
    {
        return $this->hasMany(Permissions::class, ['role_id' => 'role_id']);
    }

    /**
     * Gets query for [[Role]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRole()
    {
        return $this->hasOne(Users::class, ['user_id' => 'role_id']);
    }

    /**
     * Gets query for [[UserRoles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserRoles()
    {
        return $this->hasMany(UserRoles::class, ['role_id' => 'role_id']);
    }

}
