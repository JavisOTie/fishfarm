<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "expenses".
 *
 * @property int $expense_id
 * @property int|null $farm_id
 * @property int|null $category_id
 * @property float|null $amount
 * @property string|null $expense_date
 * @property string|null $description
 * @property string|null $staff_id
 *
 * @property ExpenseCategories $category
 * @property Farms $farm
 * @property FarmStaff $staff
 */
class Expenses extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'expenses';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['farm_id', 'category_id', 'amount', 'expense_date', 'description', 'staff_id'], 'default', 'value' => null],
            [['farm_id', 'category_id'], 'integer'],
            [['amount'], 'number'],
            [['expense_date'], 'safe'],
            [['description'], 'string'],
            [['staff_id'], 'string', 'max' => 50],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => ExpenseCategories::class, 'targetAttribute' => ['category_id' => 'category_id']],
            [['farm_id'], 'exist', 'skipOnError' => true, 'targetClass' => Farms::class, 'targetAttribute' => ['farm_id' => 'farm_id']],
            [['staff_id'], 'exist', 'skipOnError' => true, 'targetClass' => FarmStaff::class, 'targetAttribute' => ['staff_id' => 'staff_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'expense_id' => 'Expense ID',
            'farm_id' => 'Farm ID',
            'category_id' => 'Category ID',
            'amount' => 'Amount',
            'expense_date' => 'Expense Date',
            'description' => 'Description',
            'staff_id' => 'Staff ID',
        ];
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(ExpenseCategories::class, ['category_id' => 'category_id']);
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
     * Gets query for [[Staff]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStaff()
    {
        return $this->hasOne(FarmStaff::class, ['staff_id' => 'staff_id']);
    }

}
