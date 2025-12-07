<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "pond_cycles".
 *
 * @property int $cycle_id
 * @property int|null $pond_cage_id
 * @property int|null $species_id
 * @property string|null $start_date
 * @property string|null $end_date
 * @property int|null $initial_stock
 * @property int|null $current_stock
 * @property string|null $status
 *
 * @property FeedingLogs[] $feedingLogs
 * @property HarvestRecords[] $harvestRecords
 * @property HealthIncidents[] $healthIncidents
 * @property HealthTreatmentLogs[] $healthTreatmentLogs
 * @property LabTestResults[] $labTestResults
 * @property MortalityLogs[] $mortalityLogs
 * @property PondsOrCages $pondCage
 * @property Recommendations[] $recommendations
 * @property Species $species
 * @property StockingRecords[] $stockingRecords
 * @property TreatmentSchedules[] $treatmentSchedules
 * @property WelfareChecks[] $welfareChecks
 */
class PondCycles extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pond_cycles';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pond_cage_id', 'species_id', 'start_date', 'end_date', 'initial_stock', 'current_stock', 'status'], 'default', 'value' => null],
            [['pond_cage_id', 'species_id', 'initial_stock', 'current_stock'], 'integer'],
            [['start_date', 'end_date'], 'safe'],
            [['status'], 'string', 'max' => 20],
            [['pond_cage_id'], 'exist', 'skipOnError' => true, 'targetClass' => PondsOrCages::class, 'targetAttribute' => ['pond_cage_id' => 'pond_cage_id']],
            [['species_id'], 'exist', 'skipOnError' => true, 'targetClass' => Species::class, 'targetAttribute' => ['species_id' => 'species_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'cycle_id' => 'Cycle ID',
            'pond_cage_id' => 'Pond Cage ID',
            'species_id' => 'Species ID',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'initial_stock' => 'Initial Stock',
            'current_stock' => 'Current Stock',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[FeedingLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeedingLogs()
    {
        return $this->hasMany(FeedingLogs::class, ['cycle_id' => 'cycle_id']);
    }

    /**
     * Gets query for [[HarvestRecords]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHarvestRecords()
    {
        return $this->hasMany(HarvestRecords::class, ['cycle_id' => 'cycle_id']);
    }

    /**
     * Gets query for [[HealthIncidents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHealthIncidents()
    {
        return $this->hasMany(HealthIncidents::class, ['cycle_id' => 'cycle_id']);
    }

    /**
     * Gets query for [[HealthTreatmentLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHealthTreatmentLogs()
    {
        return $this->hasMany(HealthTreatmentLogs::class, ['cycle_id' => 'cycle_id']);
    }

    /**
     * Gets query for [[LabTestResults]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLabTestResults()
    {
        return $this->hasMany(LabTestResults::class, ['cycle_id' => 'cycle_id']);
    }

    /**
     * Gets query for [[MortalityLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMortalityLogs()
    {
        return $this->hasMany(MortalityLogs::class, ['cycle_id' => 'cycle_id']);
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

    /**
     * Gets query for [[Recommendations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRecommendations()
    {
        return $this->hasMany(Recommendations::class, ['cycle_id' => 'cycle_id']);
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

    /**
     * Gets query for [[StockingRecords]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStockingRecords()
    {
        return $this->hasMany(StockingRecords::class, ['cycle_id' => 'cycle_id']);
    }

    /**
     * Gets query for [[TreatmentSchedules]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTreatmentSchedules()
    {
        return $this->hasMany(TreatmentSchedules::class, ['cycle_id' => 'cycle_id']);
    }

    /**
     * Gets query for [[WelfareChecks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWelfareChecks()
    {
        return $this->hasMany(WelfareChecks::class, ['cycle_id' => 'cycle_id']);
    }

}
