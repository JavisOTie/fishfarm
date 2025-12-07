<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "ponds_or_cages".
 *
 * @property int $pond_cage_id
 * @property int|null $unit_id
 * @property string|null $name
 * @property string|null $type
 * @property float|null $size_m2
 * @property float|null $depth_m
 * @property string|null $created_at
 * @property string|null $status
 *
 * @property PondCycles[] $pondCycles
 * @property FarmUnits $unit
 * @property WaterQualityLogs[] $waterQualityLogs
 */
class PondsOrCages extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ponds_or_cages';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['unit_id', 'name', 'type', 'size_m2', 'depth_m', 'created_at', 'status'], 'default', 'value' => null],
            [['unit_id'], 'integer'],
            [['size_m2', 'depth_m'], 'number'],
            [['created_at'], 'safe'],
            [['name'], 'string', 'max' => 50],
            [['type', 'status'], 'string', 'max' => 20],
            [['unit_id'], 'exist', 'skipOnError' => true, 'targetClass' => FarmUnits::class, 'targetAttribute' => ['unit_id' => 'unit_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'pond_cage_id' => 'Pond Cage ID',
            'unit_id' => 'Unit ID',
            'name' => 'Name',
            'type' => 'Type',
            'size_m2' => 'Size M2',
            'depth_m' => 'Depth M',
            'created_at' => 'Created At',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[PondCycles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPondCycles()
    {
        return $this->hasMany(PondCycles::class, ['pond_cage_id' => 'pond_cage_id']);
    }

    /**
     * Gets query for [[Unit]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUnit()
    {
        return $this->hasOne(FarmUnits::class, ['unit_id' => 'unit_id']);
    }

    /**
     * Gets query for [[WaterQualityLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWaterQualityLogs()
    {
        return $this->hasMany(WaterQualityLogs::class, ['pond_cage_id' => 'pond_cage_id']);
    }

}
