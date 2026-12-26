<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\RentalStatus $model */

$this->title = 'Создать статус аренды';
$this->params['breadcrumbs'][] = ['label' => 'Статусы аренды', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-status-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>