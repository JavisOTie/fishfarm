<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "kpi_values".
 *
 * @property int $kpi_value_id
 * @property int|null $kpi_id
 * @property int|null $farm_id
 * @property string|null $date
 * @property float|null $actual_value
 * @property string|null $recorded_by
 *
 * @property Farms $farm
 * @property KpiMetrics $kpi
 */
class KpiValues extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'kpi_values';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['kpi_id', 'farm_id', 'date', 'actual_value', 'recorded_by'], 'default', 'value' => null],
            [['kpi_id', 'farm_id'], 'integer'],
            [['date'], 'safe'],
            [['actual_value'], 'number'],
            [['recorded_by'], 'string', 'max' => 50],
            [['farm_id'], 'exist', 'skipOnError' => true, 'targetClass' => Farms::class, 'targetAttribute' => ['farm_id' => 'farm_id']],
            [['kpi_id'], 'exist', 'skipOnError' => true, 'targetClass' => KpiMetrics::class, 'targetAttribute' => ['kpi_id' => 'kpi_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'kpi_value_id' => 'Kpi Value ID',
            'kpi_id' => 'Kpi ID',
            'farm_id' => 'Farm ID',
            'date' => 'Date',
            'actual_value' => 'Actual Value',
            'recorded_by' => 'Recorded By',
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
     * Gets query for [[Kpi]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKpi()
    {
        return $this->hasOne(KpiMetrics::class, ['kpi_id' => 'kpi_id']);
    }

}
