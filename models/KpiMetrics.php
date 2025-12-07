<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "kpi_metrics".
 *
 * @property int $kpi_id
 * @property string|null $metric_name
 * @property string|null $unit
 * @property float|null $target_value
 * @property string|null $description
 * @property string|null $frequency
 * @property string|null $category
 *
 * @property KpiValues[] $kpiValues
 */
class KpiMetrics extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'kpi_metrics';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['metric_name', 'unit', 'target_value', 'description', 'frequency', 'category'], 'default', 'value' => null],
            [['target_value'], 'number'],
            [['description'], 'string'],
            [['metric_name'], 'string', 'max' => 100],
            [['unit', 'frequency'], 'string', 'max' => 20],
            [['category'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'kpi_id' => 'Kpi ID',
            'metric_name' => 'Metric Name',
            'unit' => 'Unit',
            'target_value' => 'Target Value',
            'description' => 'Description',
            'frequency' => 'Frequency',
            'category' => 'Category',
        ];
    }

    /**
     * Gets query for [[KpiValues]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKpiValues()
    {
        return $this->hasMany(KpiValues::class, ['kpi_id' => 'kpi_id']);
    }

}
