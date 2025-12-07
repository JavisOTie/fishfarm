<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "welfare_checks".
 *
 * @property int $check_id
 * @property int|null $cycle_id
 * @property string|null $date
 * @property string|null $condition
 * @property string|null $notes
 * @property string|null $staff_id
 *
 * @property PondCycles $cycle
 * @property FarmStaff $staff
 */
class WelfareChecks extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'welfare_checks';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cycle_id', 'date', 'condition', 'notes', 'staff_id'], 'default', 'value' => null],
            [['cycle_id'], 'integer'],
            [['date'], 'safe'],
            [['notes'], 'string'],
            [['condition', 'staff_id'], 'string', 'max' => 50],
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
            'check_id' => 'Check ID',
            'cycle_id' => 'Cycle ID',
            'date' => 'Date',
            'condition' => 'Condition',
            'notes' => 'Notes',
            'staff_id' => 'Staff ID',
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
