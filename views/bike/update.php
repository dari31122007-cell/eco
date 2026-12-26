<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Bike $model */
/** @var array $types */
/** @var array $statuses */

$this->title = 'Редактирование: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Велосипеды', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="bike-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'types' => $types,      // ← ДОБАВИТЬ
        'statuses' => $statuses // ← ДОБАВИТЬ
    ]) ?>

</div>