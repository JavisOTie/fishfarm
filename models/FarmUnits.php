<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "farm_units".
 *
 * @property int $unit_id
 * @property int|null $farm_id
 * @property string|null $unit_name
 * @property string|null $unit_type
 * @property int|null $capacity
 * @property string|null $created_at
 * @property string|null $status
 *
 * @property Farms $farm
 * @property PondsOrCages[] $pondsOrCages
 */
class FarmUnits extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'farm_units';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['farm_id', 'unit_name', 'unit_type', 'capacity', 'created_at', 'status'], 'default', 'value' => null],
            [['farm_id', 'capacity'], 'integer'],
            [['created_at'], 'safe'],
            [['unit_name', 'unit_type'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 20],
            [['farm_id'], 'exist', 'skipOnError' => true, 'targetClass' => Farms::class, 'targetAttribute' => ['farm_id' => 'farm_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'unit_id' => 'Unit ID',
            'farm_id' => 'Farm ID',
            'unit_name' => 'Unit Name',
            'unit_type' => 'Unit Type',
            'capacity' => 'Capacity',
            'created_at' => 'Created At',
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

    /**
     * Gets query for [[PondsOrCages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPondsOrCages()
    {
        return $this->hasMany(PondsOrCages::class, ['unit_id' => 'unit_id']);
    }

}
