<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "sales".
 *
 * @property int $sale_id
 * @property int|null $farm_id
 * @property string|null $customer_name
 * @property string|null $sale_date
 * @property float|null $total_amount
 * @property string|null $payment_status
 * @property string|null $notes
 *
 * @property Farms $farm
 * @property Invoices[] $invoices
 */
class Sales extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sales';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['farm_id', 'customer_name', 'sale_date', 'total_amount', 'payment_status', 'notes'], 'default', 'value' => null],
            [['farm_id'], 'integer'],
            [['sale_date'], 'safe'],
            [['total_amount'], 'number'],
            [['notes'], 'string'],
            [['customer_name'], 'string', 'max' => 100],
            [['payment_status'], 'string', 'max' => 20],
            [['farm_id'], 'exist', 'skipOnError' => true, 'targetClass' => Farms::class, 'targetAttribute' => ['farm_id' => 'farm_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'sale_id' => 'Sale ID',
            'farm_id' => 'Farm ID',
            'customer_name' => 'Customer Name',
            'sale_date' => 'Sale Date',
            'total_amount' => 'Total Amount',
            'payment_status' => 'Payment Status',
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

    /**
     * Gets query for [[Invoices]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInvoices()
    {
        return $this->hasMany(Invoices::class, ['sale_id' => 'sale_id']);
    }

}
