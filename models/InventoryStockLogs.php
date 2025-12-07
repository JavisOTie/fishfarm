<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "inventory_stock_logs".
 *
 * @property int $log_id
 * @property int|null $item_id
 * @property string|null $change_type
 * @property int|null $quantity
 * @property int|null $reference_id
 * @property string|null $log_date
 * @property string|null $notes
 *
 * @property InventoryItems $item
 */
class InventoryStockLogs extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'inventory_stock_logs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['item_id', 'change_type', 'quantity', 'reference_id', 'log_date', 'notes'], 'default', 'value' => null],
            [['item_id', 'quantity', 'reference_id'], 'integer'],
            [['log_date'], 'safe'],
            [['notes'], 'string'],
            [['change_type'], 'string', 'max' => 20],
            [['item_id'], 'exist', 'skipOnError' => true, 'targetClass' => InventoryItems::class, 'targetAttribute' => ['item_id' => 'item_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'log_id' => 'Log ID',
            'item_id' => 'Item ID',
            'change_type' => 'Change Type',
            'quantity' => 'Quantity',
            'reference_id' => 'Reference ID',
            'log_date' => 'Log Date',
            'notes' => 'Notes',
        ];
    }

    /**
     * Gets query for [[Item]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getItem()
    {
        return $this->hasOne(InventoryItems::class, ['item_id' => 'item_id']);
    }

}
