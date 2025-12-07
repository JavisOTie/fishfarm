<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "farm_risk_assessments".
 *
 * @property int $assessment_id
 * @property int|null $farm_id
 * @property string|null $assessment_date
 * @property string|null $risk_level
 * @property string|null $risk_type
 * @property string|null $description
 * @property string|null $mitigation_plan
 * @property string|null $status
 *
 * @property Farms $farm
 */
class FarmRiskAssessments extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'farm_risk_assessments';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['farm_id', 'assessment_date', 'risk_level', 'risk_type', 'description', 'mitigation_plan', 'status'], 'default', 'value' => null],
            [['farm_id'], 'integer'],
            [['assessment_date'], 'safe'],
            [['description', 'mitigation_plan'], 'string'],
            [['risk_level', 'status'], 'string', 'max' => 20],
            [['risk_type'], 'string', 'max' => 50],
            [['farm_id'], 'exist', 'skipOnError' => true, 'targetClass' => Farms::class, 'targetAttribute' => ['farm_id' => 'farm_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'assessment_id' => 'Assessment ID',
            'farm_id' => 'Farm ID',
            'assessment_date' => 'Assessment Date',
            'risk_level' => 'Risk Level',
            'risk_type' => 'Risk Type',
            'description' => 'Description',
            'mitigation_plan' => 'Mitigation Plan',
            'status' => 'Status',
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

}
