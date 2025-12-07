<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "expense_categories".
 *
 * @property int $category_id
 * @property string|null $category_name
 * @property string|null $description
 * @property string|null $created_at
 *
 * @property Expenses[] $expenses
 */
class ExpenseCategories extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'expense_categories';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['category_name', 'description', 'created_at'], 'default', 'value' => null],
            [['description'], 'string'],
            [['created_at'], 'safe'],
            [['category_name'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'category_id' => 'Category ID',
            'category_name' => 'Category Name',
            'description' => 'Description',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Expenses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenses()
    {
        return $this->hasMany(Expenses::class, ['category_id' => 'category_id']);
    }

}
