<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "recommendations".
 *
 * @property int $recommendation_id
 * @property int|null $cycle_id
 * @property string|null $recommendation_date
 * @property string|null $type
 * @property string|null $priority
 * @property string|null $description
 * @property string|null $status
 *
 * @property PondCycles $cycle
 */
class Recommendations extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'recommendations';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cycle_id', 'recommendation_date', 'type', 'priority', 'description', 'status'], 'default', 'value' => null],
            [['cycle_id'], 'integer'],
            [['recommendation_date'], 'safe'],
            [['description'], 'string'],
            [['type'], 'string', 'max' => 50],
            [['priority', 'status'], 'string', 'max' => 20],
            [['cycle_id'], 'exist', 'skipOnError' => true, 'targetClass' => PondCycles::class, 'targetAttribute' => ['cycle_id' => 'cycle_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'recommendation_id' => 'Recommendation ID',
            'cycle_id' => 'Cycle ID',
            'recommendation_date' => 'Recommendation Date',
            'type' => 'Type',
            'priority' => 'Priority',
            'description' => 'Description',
            'status' => 'Status',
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
