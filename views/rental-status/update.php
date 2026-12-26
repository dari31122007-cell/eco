<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\RentalStatus $model */

$this->title = 'Редактировать: ' . $model->status;
$this->params['breadcrumbs'][] = ['label' => 'Статусы аренды', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->status, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="rental-status-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>