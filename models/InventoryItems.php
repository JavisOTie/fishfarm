<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "inventory_items".
 *
 * @property int $item_id
 * @property string|null $name
 * @property string|null $category
 * @property string|null $unit
 * @property int|null $reorder_level
 * @property int|null $current_stock
 * @property string|null $last_updated
 *
 * @property InventoryStockLogs[] $inventoryStockLogs
 */
class InventoryItems extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'inventory_items';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'category', 'unit', 'reorder_level', 'current_stock', 'last_updated'], 'default', 'value' => null],
            [['reorder_level', 'current_stock'], 'integer'],
            [['last_updated'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['category'], 'string', 'max' => 50],
            [['unit'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'item_id' => 'Item ID',
            'name' => 'Name',
            'category' => 'Category',
            'unit' => 'Unit',
            'reorder_level' => 'Reorder Level',
            'current_stock' => 'Current Stock',
            'last_updated' => 'Last Updated',
        ];
    }

    /**
     * Gets query for [[InventoryStockLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInventoryStockLogs()
    {
        return $this->hasMany(InventoryStockLogs::class, ['item_id' => 'item_id']);
    }

}
