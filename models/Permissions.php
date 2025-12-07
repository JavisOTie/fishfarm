<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "permissions".
 *
 * @property int $permission_id
 * @property string|null $permission_name
 * @property string|null $description
 * @property string|null $role_id
 * @property string|null $created_at
 * @property string|null $status
 *
 * @property Roles $role
 */
class Permissions extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'permissions';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['permission_name', 'description', 'role_id', 'created_at', 'status'], 'default', 'value' => null],
            [['description'], 'string'],
            [['created_at'], 'safe'],
            [['permission_name', 'role_id'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 20],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Roles::class, 'targetAttribute' => ['role_id' => 'role_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'permission_id' => 'Permission ID',
            'permission_name' => 'Permission Name',
            'description' => 'Description',
            'role_id' => 'Role ID',
            'created_at' => 'Created At',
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

}
