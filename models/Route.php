<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Route extends ActiveRecord
{
    public $imageFile;

    public static function tableName()
    {
        return 'route';
    }

    public function rules()
    {
        return [
            [['name', 'distance', 'duration', 'difficulty'], 'required'],
            [['description'], 'string'],
            [['distance', 'duration'], 'number'],
            [['difficulty'], 'in', 'range' => ['Лёгкий', 'Средний', 'Сложный']],
            [['name'], 'string', 'max' => 200],
            [['image'], 'string', 'max' => 255],
            [['imageFile'], 'file', 'extensions' => 'png, jpg, jpeg, webp', 'maxSize' => 1024 * 1024 * 5],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'description' => 'Описание',
            'distance' => 'Расстояние (км)',
            'duration' => 'Длительность (часов)',
            'difficulty' => 'Сложность',
            'image' => 'Изображение',
            'imageFile' => 'Фото маршрута',
        ];
    }

    public function upload()
    {
        if ($this->validate()) {
            $fileName = uniqid('route_') . '.' . $this->imageFile->extension;
            $uploadPath = Yii::getAlias('@webroot/images/');
            
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            
            if ($this->imageFile->saveAs($uploadPath . $fileName)) {
                $this->image = '/images/' . $fileName;
                return true;
            }
        }
        return false;
    }
}