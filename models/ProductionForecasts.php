<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "production_forecasts".
 *
 * @property int $forecast_id
 * @property int|null $farm_id
 * @property int|null $species_id
 * @property string|null $forecast_date
 * @property float|null $predicted_yield
 * @property float|null $confidence_level
 * @property string|null $notes
 *
 * @property Farms $farm
 * @property Species $species
 */
class ProductionForecasts extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'production_forecasts';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['farm_id', 'species_id', 'forecast_date', 'predicted_yield', 'confidence_level', 'notes'], 'default', 'value' => null],
            [['farm_id', 'species_id'], 'integer'],
            [['forecast_date'], 'safe'],
            [['predicted_yield', 'confidence_level'], 'number'],
            [['notes'], 'string'],
            [['farm_id'], 'exist', 'skipOnError' => true, 'targetClass' => Farms::class, 'targetAttribute' => ['farm_id' => 'farm_id']],
            [['species_id'], 'exist', 'skipOnError' => true, 'targetClass' => Species::class, 'targetAttribute' => ['species_id' => 'species_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'forecast_id' => 'Forecast ID',
            'farm_id' => 'Farm ID',
            'species_id' => 'Species ID',
            'forecast_date' => 'Forecast Date',
            'predicted_yield' => 'Predicted Yield',
            'confidence_level' => 'Confidence Level',
            'notes' => 'Notes',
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
     * Gets query for [[Species]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSpecies()
    {
        return $this->hasOne(Species::class, ['species_id' => 'species_id']);
    }

}
