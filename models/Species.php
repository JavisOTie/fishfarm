<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "species".
 *
 * @property int $species_id
 * @property string|null $name
 * @property string|null $common_name
 * @property string|null $description
 * @property float|null $optimal_temp
 * @property float|null $optimal_ph
 * @property string|null $created_at
 *
 * @property PondCycles[] $pondCycles
 * @property ProductionForecasts[] $productionForecasts
 * @property StockingRecords[] $stockingRecords
 */
class Species extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'species';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'common_name', 'description', 'optimal_temp', 'optimal_ph', 'created_at'], 'default', 'value' => null],
            [['description'], 'string'],
            [['optimal_temp', 'optimal_ph'], 'number'],
            [['created_at'], 'safe'],
            [['name', 'common_name'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'species_id' => 'Species ID',
            'name' => 'Scientific Name',
            'common_name' => 'Common Name',
            'description' => 'Description',
            'optimal_temp' => 'Optimal Temprature(°C)',
            'optimal_ph' => 'Optimal Ph Value',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[PondCycles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPondCycles()
    {
        return $this->hasMany(PondCycles::class, ['species_id' => 'species_id']);
    }

    /**
     * Gets query for [[ProductionForecasts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductionForecasts()
    {
        return $this->hasMany(ProductionForecasts::class, ['species_id' => 'species_id']);
    }

    /**
     * Gets query for [[StockingRecords]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStockingRecords()
    {
        return $this->hasMany(StockingRecords::class, ['species_id' => 'species_id']);
    }

}
