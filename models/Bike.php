<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "bike".
 *
 * @property int $id
 * @property string|null $name
 * @property int|null $type_id
 * @property int|null $status_id
 * @property string|null $image
 *
 * @property Rental[] $rentals
 * @property BikeStatus $status
 * @property BikeType $type
 */
class Bike extends \yii\db\ActiveRecord
{
    // Виртуальное поле для загрузки файла (не сохраняется в БД)
    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bike';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
{
    return [
        [['name'], 'required'],
        [['type_id', 'status_id'], 'integer'],
        [['name', 'image'], 'string', 'max' => 255],
        // ИЗМЕНЕНО: skipOnEmpty => true
        [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, webp'],
    ];
}

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'type_id' => 'Тип',
            'status_id' => 'Статус',
            'image' => 'Изображение',
            'imageFile' => 'Фотография велосипеда',
        ];
    }

    /**
     * Gets query for [[Rentals]].
     */
    public function getRentals()
    {
        return $this->hasMany(Rental::className(), ['bike_id' => 'id']);
    }

    /**
     * Gets query for [[Status]].
     */
    public function getStatus()
    {
        return $this->hasOne(BikeStatus::className(), ['id' => 'status_id']);
    }

    /**
     * Gets query for [[Type]].
     */
    public function getType()
    {
        return $this->hasOne(BikeType::className(), ['id' => 'type_id']);
    }
}