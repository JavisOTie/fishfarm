<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "lab_test_results".
 *
 * @property int $test_id
 * @property int|null $cycle_id
 * @property string|null $test_date
 * @property string|null $test_type
 * @property string|null $parameter
 * @property string|null $result_value
 * @property string|null $unit
 * @property string|null $notes
 *
 * @property PondCycles $cycle
 */
class LabTestResults extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lab_test_results';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cycle_id', 'test_date', 'test_type', 'parameter', 'result_value', 'unit', 'notes'], 'default', 'value' => null],
            [['cycle_id'], 'integer'],
            [['test_date'], 'safe'],
            [['notes'], 'string'],
            [['test_type', 'parameter', 'result_value'], 'string', 'max' => 50],
            [['unit'], 'string', 'max' => 20],
            [['cycle_id'], 'exist', 'skipOnError' => true, 'targetClass' => PondCycles::class, 'targetAttribute' => ['cycle_id' => 'cycle_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'test_id' => 'Test ID',
            'cycle_id' => 'Cycle ID',
            'test_date' => 'Test Date',
            'test_type' => 'Test Type',
            'parameter' => 'Parameter',
            'result_value' => 'Result Value',
            'unit' => 'Unit',
            'notes' => 'Notes',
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

}
