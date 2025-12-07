<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "feed_inventory".
 *
 * @property int $feed_id
 * @property string|null $name
 * @property int|null $supplier_id
 * @property float|null $quantity_kg
 * @property float|null $unit_cost
 * @property string|null $expiry_date
 * @property string|null $status
 */
class FeedInventory extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'feed_inventory';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'supplier_id', 'quantity_kg', 'unit_cost', 'expiry_date', 'status'], 'default', 'value' => null],
            [['supplier_id'], 'integer'],
            [['quantity_kg', 'unit_cost'], 'number'],
            [['expiry_date'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['status'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'feed_id' => 'Feed ID',
            'name' => 'Name',
            'supplier_id' => 'Supplier ID',
            'quantity_kg' => 'Quantity Kg',
            'unit_cost' => 'Unit Cost',
            'expiry_date' => 'Expiry Date',
            'status' => 'Status',
        ];
    }

}
