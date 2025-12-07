<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "biosecurity_logs".
 *
 * @property int $biosecurity_id
 * @property int|null $farm_id
 * @property string|null $date
 * @property string|null $check_type
 * @property string|null $performed_by
 * @property string|null $result
 * @property string|null $notes
 *
 * @property Farms $farm
 */
class BiosecurityLogs extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'biosecurity_logs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['farm_id', 'date', 'check_type', 'performed_by', 'result', 'notes'], 'default', 'value' => null],
            [['farm_id'], 'integer'],
            [['date'], 'safe'],
            [['notes'], 'string'],
            [['check_type', 'performed_by', 'result'], 'string', 'max' => 50],
            [['farm_id'], 'exist', 'skipOnError' => true, 'targetClass' => Farms::class, 'targetAttribute' => ['farm_id' => 'farm_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'biosecurity_id' => 'Biosecurity ID',
            'farm_id' => 'Farm ID',
            'date' => 'Date',
            'check_type' => 'Check Type',
            'performed_by' => 'Performed By',
            'result' => 'Result',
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

}
