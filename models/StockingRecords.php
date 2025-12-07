<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "stocking_records".
 *
 * @property int $stocking_id
 * @property int|null $cycle_id
 * @property string|null $date_stocked
 * @property int|null $species_id
 * @property int|null $quantity
 * @property string|null $source
 * @property float|null $cost
 *
 * @property PondCycles $cycle
 * @property Species $species
 */
class StockingRecords extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'stocking_records';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cycle_id', 'date_stocked', 'species_id', 'quantity', 'source', 'cost'], 'default', 'value' => null],
            [['cycle_id', 'species_id', 'quantity'], 'integer'],
            [['date_stocked'], 'safe'],
            [['cost'], 'number'],
            [['source'], 'string', 'max' => 100],
            [['cycle_id'], 'exist', 'skipOnError' => true, 'targetClass' => PondCycles::class, 'targetAttribute' => ['cycle_id' => 'cycle_id']],
            [['species_id'], 'exist', 'skipOnError' => true, 'targetClass' => Species::class, 'targetAttribute' => ['species_id' => 'species_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'stocking_id' => 'Stocking ID',
            'cycle_id' => 'Cycle ID',
            'date_stocked' => 'Date Stocked',
            'species_id' => 'Species ID',
            'quantity' => 'Quantity',
            'source' => 'Source',
            'cost' => 'Cost',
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
     * Gets query for [[Species]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSpecies()
    {
        return $this->hasOne(Species::class, ['species_id' => 'species_id']);
    }

}
