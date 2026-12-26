<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Rental $model */
/** @var array $bikes */
/** @var array $statuses */
/** @var array $users */

$this->title = 'Редактировать заявку #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Заявки', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => '#' . $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Редактирование';
?>
<div class="rental-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'bikes' => $bikes,
        'statuses' => $statuses,
        'users' => $users,
    ]) ?>

</div>