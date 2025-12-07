<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "harvest_records".
 *
 * @property int $harvest_id
 * @property int|null $cycle_id
 * @property string|null $harvest_date
 * @property float|null $quantity_kg
 * @property float|null $market_price
 * @property string|null $staff_id
 * @property string|null $notes
 *
 * @property PondCycles $cycle
 * @property FarmStaff $staff
 */
class HarvestRecords extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'harvest_records';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cycle_id', 'harvest_date', 'quantity_kg', 'market_price', 'staff_id', 'notes'], 'default', 'value' => null],
            [['cycle_id'], 'integer'],
            [['harvest_date'], 'safe'],
            [['quantity_kg', 'market_price'], 'number'],
            [['notes'], 'string'],
            [['staff_id'], 'string', 'max' => 50],
            [['cycle_id'], 'exist', 'skipOnError' => true, 'targetClass' => PondCycles::class, 'targetAttribute' => ['cycle_id' => 'cycle_id']],
            [['staff_id'], 'exist', 'skipOnError' => true, 'targetClass' => FarmStaff::class, 'targetAttribute' => ['staff_id' => 'staff_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'harvest_id' => 'Harvest ID',
            'cycle_id' => 'Cycle ID',
            'harvest_date' => 'Harvest Date',
            'quantity_kg' => 'Quantity Kg',
            'market_price' => 'Market Price',
            'staff_id' => 'Staff ID',
            'notes' => 'Notes',
        ];
    }

    /**
     * Gets query for [[Cycle]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCycle()
    {
        return $this->hasOne(PondCycles::class, ['cycle_id' => 'cycle_id']);
    }

    /**
     * Gets query for [[Staff]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStaff()
    {
        return $this->hasOne(FarmStaff::class, ['staff_id' => 'staff_id']);
    }

}
