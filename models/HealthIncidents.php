<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "health_incidents".
 *
 * @property int $incident_id
 * @property int|null $cycle_id
 * @property string|null $date
 * @property string|null $incident_type
 * @property string|null $description
 * @property string|null $staff_id
 * @property string|null $resolution
 *
 * @property PondCycles $cycle
 * @property FarmStaff $staff
 */
class HealthIncidents extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'health_incidents';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cycle_id', 'date', 'incident_type', 'description', 'staff_id', 'resolution'], 'default', 'value' => null],
            [['cycle_id'], 'integer'],
            [['date'], 'safe'],
            [['description', 'resolution'], 'string'],
            [['incident_type', 'staff_id'], 'string', 'max' => 50],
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
            'incident_id' => 'Incident ID',
            'cycle_id' => 'Cycle ID',
            'date' => 'Date',
            'incident_type' => 'Incident Type',
            'description' => 'Description',
            'staff_id' => 'Staff ID',
            'resolution' => 'Resolution',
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
