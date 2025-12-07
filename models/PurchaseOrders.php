<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "purchase_orders".
 *
 * @property int $po_id
 * @property int|null $supplier_id
 * @property string|null $order_date
 * @property float|null $total_amount
 * @property string|null $status
 * @property string|null $expected_delivery
 * @property string|null $notes
 *
 * @property Suppliers $supplier
 */
class PurchaseOrders extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'purchase_orders';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['supplier_id', 'order_date', 'total_amount', 'status', 'expected_delivery', 'notes'], 'default', 'value' => null],
            [['supplier_id'], 'integer'],
            [['order_date', 'expected_delivery'], 'safe'],
            [['total_amount'], 'number'],
            [['notes'], 'string'],
            [['status'], 'string', 'max' => 20],
            [['supplier_id'], 'exist', 'skipOnError' => true, 'targetClass' => Suppliers::class, 'targetAttribute' => ['supplier_id' => 'supplier_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'po_id' => 'Po ID',
            'supplier_id' => 'Supplier ID',
            'order_date' => 'Order Date',
            'total_amount' => 'Total Amount',
            'status' => 'Status',
            'expected_delivery' => 'Expected Delivery',
            'notes' => 'Notes',
        ];
    }

    /**
     * Gets query for [[Supplier]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSupplier()
    {
        return $this->hasOne(Suppliers::class, ['supplier_id' => 'supplier_id']);
    }

}
