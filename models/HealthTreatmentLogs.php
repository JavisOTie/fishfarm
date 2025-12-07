<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "health_treatment_logs".
 *
 * @property int $treatment_id
 * @property int|null $cycle_id
 * @property string|null $date
 * @property string|null $treatment_type
 * @property string|null $medication
 * @property string|null $dosage
 * @property string|null $administered_by
 * @property string|null $notes
 *
 * @property FarmStaff $administeredBy
 * @property PondCycles $cycle
 */
class HealthTreatmentLogs extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'health_treatment_logs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cycle_id', 'date', 'treatment_type', 'medication', 'dosage', 'administered_by', 'notes'], 'default', 'value' => null],
            [['cycle_id'], 'integer'],
            [['date'], 'safe'],
            [['notes'], 'string'],
            [['treatment_type', 'medication'], 'string', 'max' => 100],
            [['dosage', 'administered_by'], 'string', 'max' => 50],
            [['administered_by'], 'exist', 'skipOnError' => true, 'targetClass' => FarmStaff::class, 'targetAttribute' => ['administered_by' => 'staff_id']],
            [['cycle_id'], 'exist', 'skipOnError' => true, 'targetClass' => PondCycles::class, 'targetAttribute' => ['cycle_id' => 'cycle_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'treatment_id' => 'Treatment ID',
            'cycle_id' => 'Cycle ID',
            'date' => 'Date',
            'treatment_type' => 'Treatment Type',
            'medication' => 'Medication',
            'dosage' => 'Dosage',
            'administered_by' => 'Administered By',
            'notes' => 'Notes',
        ];
    }

    /**
     * Gets query for [[AdministeredBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAdministeredBy()
    {
        return $this->hasOne(FarmStaff::class, ['staff_id' => 'administered_by']);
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
