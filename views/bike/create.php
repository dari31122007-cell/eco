<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Bike $model */
/** @var array $types */
/** @var array $statuses */

$this->title = 'Создание велосипеда';
$this->params['breadcrumbs'][] = ['label' => 'Велосипеды', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'types' => $types,      // ← ДОБАВИТЬ
        'statuses' => $statuses // ← ДОБАВИТЬ
    ]) ?>

</div>