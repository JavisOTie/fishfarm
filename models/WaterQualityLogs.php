<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "water_quality_logs".
 *
 * @property int $water_quality_id
 * @property int|null $pond_cage_id
 * @property string|null $date
 * @property float|null $temperature_c
 * @property float|null $ph
 * @property float|null $dissolved_oxygen_mg
 * @property string|null $notes
 *
 * @property PondsOrCages $pondCage
 */
class WaterQualityLogs extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'water_quality_logs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pond_cage_id', 'date', 'temperature_c', 'ph', 'dissolved_oxygen_mg', 'notes'], 'default', 'value' => null],
            [['pond_cage_id'], 'integer'],
            [['date'], 'safe'],
            [['temperature_c', 'ph', 'dissolved_oxygen_mg'], 'number'],
            [['notes'], 'string'],
            [['pond_cage_id'], 'exist', 'skipOnError' => true, 'targetClass' => PondsOrCages::class, 'targetAttribute' => ['pond_cage_id' => 'pond_cage_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'water_quality_id' => 'Water Quality ID',
            'pond_cage_id' => 'Pond Cage ID',
            'date' => 'Date',
            'temperature_c' => 'Temperature C',
            'ph' => 'Ph',
            'dissolved_oxygen_mg' => 'Dissolved Oxygen Mg',
            'notes' => 'Notes',
        ];
    }

    /**
     * Gets query for [[PondCage]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPondCage()
    {
        return $this->hasOne(PondsOrCages::class, ['pond_cage_id' => 'pond_cage_id']);
    }

}
