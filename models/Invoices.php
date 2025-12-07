<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "invoices".
 *
 * @property int $invoice_id
 * @property int|null $sale_id
 * @property string|null $invoice_number
 * @property string|null $issue_date
 * @property string|null $due_date
 * @property float|null $amount
 * @property string|null $status
 *
 * @property Payments[] $payments
 * @property Sales $sale
 */
class Invoices extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'invoices';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['sale_id', 'invoice_number', 'issue_date', 'due_date', 'amount', 'status'], 'default', 'value' => null],
            [['sale_id'], 'integer'],
            [['issue_date', 'due_date'], 'safe'],
            [['amount'], 'number'],
            [['invoice_number'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 20],
            [['sale_id'], 'exist', 'skipOnError' => true, 'targetClass' => Sales::class, 'targetAttribute' => ['sale_id' => 'sale_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'invoice_id' => 'Invoice ID',
            'sale_id' => 'Sale ID',
            'invoice_number' => 'Invoice Number',
            'issue_date' => 'Issue Date',
            'due_date' => 'Due Date',
            'amount' => 'Amount',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[Payments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayments()
    {
        return $this->hasMany(Payments::class, ['invoice_id' => 'invoice_id']);
    }

    /**
     * Gets query for [[Sale]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSale()
    {
        return $this->hasOne(Sales::class, ['sale_id' => 'sale_id']);
    }

}
