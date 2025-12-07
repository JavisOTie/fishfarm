<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "mortality_logs".
 *
 * @property int $mortality_id
 * @property int|null $cycle_id
 * @property string|null $date
 * @property int|null $quantity
 * @property string|null $cause
 * @property string|null $reported_by
 * @property string|null $notes
 *
 * @property PondCycles $cycle
 * @property FarmStaff $reportedBy
 */
class MortalityLogs extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mortality_logs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cycle_id', 'date', 'quantity', 'cause', 'reported_by', 'notes'], 'default', 'value' => null],
            [['cycle_id', 'quantity'], 'integer'],
            [['date'], 'safe'],
            [['notes'], 'string'],
            [['cause'], 'string', 'max' => 255],
            [['reported_by'], 'string', 'max' => 50],
            [['cycle_id'], 'exist', 'skipOnError' => true, 'targetClass' => PondCycles::class, 'targetAttribute' => ['cycle_id' => 'cycle_id']],
            [['reported_by'], 'exist', 'skipOnError' => true, 'targetClass' => FarmStaff::class, 'targetAttribute' => ['reported_by' => 'staff_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'mortality_id' => 'Mortality ID',
            'cycle_id' => 'Cycle ID',
            'date' => 'Date',
            'quantity' => 'Quantity',
            'cause' => 'Cause',
            'reported_by' => 'Reported By',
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
     * Gets query for [[ReportedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReportedBy()
    {
        return $this->hasOne(FarmStaff::class, ['staff_id' => 'reported_by']);
    }

}
