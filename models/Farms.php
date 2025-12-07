<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "farms".
 *
 * @property int $farm_id
 * @property string|null $farm_name
 * @property string|null $location
 * @property string|null $owner_id
 * @property float|null $size_hectares
 * @property string|null $created_at
 * @property string|null $status
 *
 * @property BiosecurityLogs[] $biosecurityLogs
 * @property Budgets[] $budgets
 * @property Expenses[] $expenses
 * @property FarmAssets[] $farmAssets
 * @property FarmRiskAssessments[] $farmRiskAssessments
 * @property FarmStaff[] $farmStaff
 * @property FarmUnits[] $farmUnits
 * @property KpiValues[] $kpiValues
 * @property Users $owner
 * @property ProductionForecasts[] $productionForecasts
 * @property Sales[] $sales
 */
class Farms extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'farms';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['farm_name', 'location', 'owner_id', 'size_hectares', 'created_at', 'status'], 'default', 'value' => null],
            [['size_hectares'], 'number'],
            [['created_at'], 'safe'],
            [['farm_name'], 'string', 'max' => 100],
            [['location'], 'string', 'max' => 255],
            [['owner_id'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 20],
            [['owner_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['owner_id' => 'user_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'farm_id' => 'Farm ID',
            'farm_name' => 'Farm Name',
            'location' => 'Location',
            'owner_id' => 'Owner ID',
            'size_hectares' => 'Size Hectares',
            'created_at' => 'Created At',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[BiosecurityLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBiosecurityLogs()
    {
        return $this->hasMany(BiosecurityLogs::class, ['farm_id' => 'farm_id']);
    }

    /**
     * Gets query for [[Budgets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBudgets()
    {
        return $this->hasMany(Budgets::class, ['farm_id' => 'farm_id']);
    }

    /**
     * Gets query for [[Expenses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenses()
    {
        return $this->hasMany(Expenses::class, ['farm_id' => 'farm_id']);
    }

    /**
     * Gets query for [[FarmAssets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFarmAssets()
    {
        return $this->hasMany(FarmAssets::class, ['farm_id' => 'farm_id']);
    }

    /**
     * Gets query for [[FarmRiskAssessments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFarmRiskAssessments()
    {
        return $this->hasMany(FarmRiskAssessments::class, ['farm_id' => 'farm_id']);
    }

    /**
     * Gets query for [[FarmStaff]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFarmStaff()
    {
        return $this->hasMany(FarmStaff::class, ['farm_id' => 'farm_id']);
    }

    /**
     * Gets query for [[FarmUnits]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFarmUnits()
    {
        return $this->hasMany(FarmUnits::class, ['farm_id' => 'farm_id']);
    }

    /**
     * Gets query for [[KpiValues]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKpiValues()
    {
        return $this->hasMany(KpiValues::class, ['farm_id' => 'farm_id']);
    }

    /**
     * Gets query for [[Owner]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOwner()
    {
        return $this->hasOne(Users::class, ['user_id' => 'owner_id']);
    }

    /**
     * Gets query for [[ProductionForecasts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductionForecasts()
    {
        return $this->hasMany(ProductionForecasts::class, ['farm_id' => 'farm_id']);
    }

    /**
     * Gets query for [[Sales]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSales()
    {
        return $this->hasMany(Sales::class, ['farm_id' => 'farm_id']);
    }

}
