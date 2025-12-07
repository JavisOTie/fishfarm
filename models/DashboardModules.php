<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "dashboard_modules".
 *
 * @property int $module_id
 * @property string|null $module_name
 * @property string|null $description
 * @property int|null $default_columns
 * @property int|null $refresh_rate
 * @property string|null $status
 */
class DashboardModules extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'dashboard_modules';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['module_name', 'description', 'default_columns', 'refresh_rate', 'status'], 'default', 'value' => null],
            [['description'], 'string'],
            [['default_columns', 'refresh_rate'], 'integer'],
            [['module_name'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'module_id' => 'Module ID',
            'module_name' => 'Module Name',
            'description' => 'Description',
            'default_columns' => 'Default Columns',
            'refresh_rate' => 'Refresh Rate',
            'status' => 'Status',
        ];
    }

}
