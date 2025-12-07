<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "feeding_logs".
 *
 * @property int $feeding_id
 * @property int|null $cycle_id
 * @property string|null $date
 * @property string|null $feed_type
 * @property float|null $quantity_kg
 * @property string|null $staff_id
 * @property string|null $notes
 *
 * @property PondCycles $cycle
 * @property FarmStaff $staff
 */
class FeedingLogs extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'feeding_logs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cycle_id', 'date', 'feed_type', 'quantity_kg', 'staff_id', 'notes'], 'default', 'value' => null],
            [['cycle_id'], 'integer'],
            [['date'], 'safe'],
            [['quantity_kg'], 'number'],
            [['notes'], 'string'],
            [['feed_type', 'staff_id'], 'string', 'max' => 50],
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
            'feeding_id' => 'Feeding ID',
            'cycle_id' => 'Cycle ID',
            'date' => 'Date',
            'feed_type' => 'Feed Type',
            'quantity_kg' => 'Quantity Kg',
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
