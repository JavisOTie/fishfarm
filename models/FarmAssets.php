<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "farm_assets".
 *
 * @property int $asset_id
 * @property int|null $farm_id
 * @property string|null $name
 * @property string|null $asset_type
 * @property string|null $purchase_date
 * @property float|null $value
 * @property string|null $condition
 * @property string|null $status
 *
 * @property Farms $farm
 */
class FarmAssets extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'farm_assets';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['farm_id', 'name', 'asset_type', 'purchase_date', 'value', 'condition', 'status'], 'default', 'value' => null],
            [['farm_id'], 'integer'],
            [['purchase_date'], 'safe'],
            [['value'], 'number'],
            [['name'], 'string', 'max' => 100],
            [['asset_type'], 'string', 'max' => 50],
            [['condition', 'status'], 'string', 'max' => 20],
            [['farm_id'], 'exist', 'skipOnError' => true, 'targetClass' => Farms::class, 'targetAttribute' => ['farm_id' => 'farm_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'asset_id' => 'Asset ID',
            'farm_id' => 'Farm ID',
            'name' => 'Name',
            'asset_type' => 'Asset Type',
            'purchase_date' => 'Purchase Date',
            'value' => 'Value',
            'condition' => 'Condition',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[Farm]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFarm()
    {
        return $this->hasOne(Farms::class, ['farm_id' => 'farm_id']);
    }

}
