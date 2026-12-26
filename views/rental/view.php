<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Rental $model */

$this->title = 'Заявка #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Заявки', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('← Назад к списку', ['index'], ['class' => 'btn btn-secondary']) ?>
        <?php if (!Yii::$app->user->isGuest): ?>
            <?php if (Yii::$app->user->identity->isAdmin() || $model->user_id == Yii::$app->user->id): ?>
                <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Вы уверены, что хотите удалить эту заявку?',
                        'method' => 'post',
                    ],
                ]) ?>
            <?php endif; ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'user_id',
                'value' => $model->user ? $model->user->email : '—',
            ],
            [
                'attribute' => 'bike_id',
                'value' => $model->bike ? $model->bike->name : '—',
            ],
            [
                'attribute' => 'status_id',
                'value' => $model->status ? $model->status->status : '—',
            ],
            'start_time:datetime',
            'end_time:datetime',
        ],
    ]) ?>

</div>