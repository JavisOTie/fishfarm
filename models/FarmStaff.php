<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "farm_staff".
 *
 * @property string $staff_id
 * @property string|null $full_name
 * @property int|null $farm_id
 * @property string|null $role
 * @property string|null $email
 * @property string|null $phone_number
 * @property string|null $date_joined
 * @property string|null $status
 *
 * @property Expenses[] $expenses
 * @property Farms $farm
 * @property FeedingLogs[] $feedingLogs
 * @property HarvestRecords[] $harvestRecords
 * @property HealthIncidents[] $healthIncidents
 * @property HealthTreatmentLogs[] $healthTreatmentLogs
 * @property MortalityLogs[] $mortalityLogs
 * @property WelfareChecks[] $welfareChecks
 */
class FarmStaff extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'farm_staff';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['full_name', 'farm_id', 'role', 'email', 'phone_number', 'date_joined', 'status'], 'default', 'value' => null],
            [['staff_id'], 'required'],
            [['farm_id'], 'integer'],
            [['date_joined'], 'safe'],
            [['staff_id', 'role'], 'string', 'max' => 50],
            [['full_name', 'email'], 'string', 'max' => 100],
            [['phone_number', 'status'], 'string', 'max' => 20],
            [['staff_id'], 'unique'],
            [['farm_id'], 'exist', 'skipOnError' => true, 'targetClass' => Farms::class, 'targetAttribute' => ['farm_id' => 'farm_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'staff_id' => 'Staff ID',
            'full_name' => 'Full Name',
            'farm_id' => 'Farm ID',
            'role' => 'Role',
            'email' => 'Email',
            'phone_number' => 'Phone Number',
            'date_joined' => 'Date Joined',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[Expenses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenses()
    {
        return $this->hasMany(Expenses::class, ['staff_id' => 'staff_id']);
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
     * Gets query for [[FeedingLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeedingLogs()
    {
        return $this->hasMany(FeedingLogs::class, ['staff_id' => 'staff_id']);
    }

    /**
     * Gets query for [[HarvestRecords]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHarvestRecords()
    {
        return $this->hasMany(HarvestRecords::class, ['staff_id' => 'staff_id']);
    }

    /**
     * Gets query for [[HealthIncidents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHealthIncidents()
    {
        return $this->hasMany(HealthIncidents::class, ['staff_id' => 'staff_id']);
    }

    /**
     * Gets query for [[HealthTreatmentLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHealthTreatmentLogs()
    {
        return $this->hasMany(HealthTreatmentLogs::class, ['administered_by' => 'staff_id']);
    }

    /**
     * Gets query for [[MortalityLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMortalityLogs()
    {
        return $this->hasMany(MortalityLogs::class, ['reported_by' => 'staff_id']);
    }

    /**
     * Gets query for [[WelfareChecks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWelfareChecks()
    {
        return $this->hasMany(WelfareChecks::class, ['staff_id' => 'staff_id']);
    }

}
