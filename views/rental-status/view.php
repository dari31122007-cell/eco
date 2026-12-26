<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\RentalStatus $model */

$this->title = $model->status;
$this->params['breadcrumbs'][] = ['label' => 'Статусы аренды', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-status-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('← Назад к списку', ['index'], ['class' => 'btn btn-secondary']) ?>
        <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()): ?>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить этот статус?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'status',
        ],
    ]) ?>

</div>