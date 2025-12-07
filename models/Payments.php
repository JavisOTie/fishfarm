<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "payments".
 *
 * @property int $payment_id
 * @property int|null $invoice_id
 * @property string|null $payment_date
 * @property float|null $amount
 * @property string|null $method
 * @property string|null $reference_number
 *
 * @property Invoices $invoice
 */
class Payments extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'payments';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['invoice_id', 'payment_date', 'amount', 'method', 'reference_number'], 'default', 'value' => null],
            [['invoice_id'], 'integer'],
            [['payment_date'], 'safe'],
            [['amount'], 'number'],
            [['method', 'reference_number'], 'string', 'max' => 50],
            [['invoice_id'], 'exist', 'skipOnError' => true, 'targetClass' => Invoices::class, 'targetAttribute' => ['invoice_id' => 'invoice_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'payment_id' => 'Payment ID',
            'invoice_id' => 'Invoice ID',
            'payment_date' => 'Payment Date',
            'amount' => 'Amount',
            'method' => 'Method',
            'reference_number' => 'Reference Number',
        ];
    }

    /**
     * Gets query for [[Invoice]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInvoice()
    {
        return $this->hasOne(Invoices::class, ['invoice_id' => 'invoice_id']);
    }

}
