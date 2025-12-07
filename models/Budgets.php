<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "budgets".
 *
 * @property int $budget_id
 * @property int|null $farm_id
 * @property string|null $budget_year
 * @property string|null $category
 * @property float|null $allocated_amount
 * @property float|null $spent_amount
 * @property string|null $status
 *
 * @property Farms $farm
 */
class Budgets extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'budgets';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['farm_id', 'budget_year', 'category', 'allocated_amount', 'spent_amount', 'status'], 'default', 'value' => null],
            [['farm_id'], 'integer'],
            [['budget_year'], 'safe'],
            [['allocated_amount', 'spent_amount'], 'number'],
            [['category'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 20],
            [['farm_id'], 'exist', 'skipOnError' => true, 'targetClass' => Farms::class, 'targetAttribute' => ['farm_id' => 'farm_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'budget_id' => 'Budget ID',
            'farm_id' => 'Farm ID',
            'budget_year' => 'Budget Year',
            'category' => 'Category',
            'allocated_amount' => 'Allocated Amount',
            'spent_amount' => 'Spent Amount',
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
