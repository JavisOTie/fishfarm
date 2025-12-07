<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "treatment_schedules".
 *
 * @property int $schedule_id
 * @property int|null $cycle_id
 * @property string|null $treatment_type
 * @property string|null $scheduled_date
 * @property int|null $frequency_days
 * @property string|null $medication
 * @property string|null $status
 *
 * @property PondCycles $cycle
 */
class TreatmentSchedules extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'treatment_schedules';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cycle_id', 'treatment_type', 'scheduled_date', 'frequency_days', 'medication', 'status'], 'default', 'value' => null],
            [['cycle_id', 'frequency_days'], 'integer'],
            [['scheduled_date'], 'safe'],
            [['treatment_type', 'medication'], 'string', 'max' => 100],
            [['status'], 'string', 'max' => 20],
            [['cycle_id'], 'exist', 'skipOnError' => true, 'targetClass' => PondCycles::class, 'targetAttribute' => ['cycle_id' => 'cycle_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'schedule_id' => 'Schedule ID',
            'cycle_id' => 'Cycle ID',
            'treatment_type' => 'Treatment Type',
            'scheduled_date' => 'Scheduled Date',
            'frequency_days' => 'Frequency Days',
            'medication' => 'Medication',
            'status' => 'Status',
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

}
