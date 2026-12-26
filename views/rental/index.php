<?php

use yii\helpers\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\RentalSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Заявки на аренду';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
    <p>
        <?= Html::a('Создать заявку', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
            [
                'attribute' => 'user_id',
                'label' => 'Пользователь',
                'value' => function($model) {
                    return $model->user ? $model->user->email : '—';
                },
            ],
            [
                'attribute' => 'bike_id',
                'label' => 'Велосипед',
                'value' => function($model) {
                    return $model->bike ? $model->bike->name : '—';
                },
            ],
            [
                'attribute' => 'status_id',
                'label' => 'Статус',
                'value' => function($model) {
                    return $model->status ? $model->status->status : '—';
                },
            ],
            'start_time:datetime',
            'end_time:datetime',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()) 
                    ? '{view} {update} {delete}' 
                    : '{view}',
            ],
        ],
    ]); ?>

</div>