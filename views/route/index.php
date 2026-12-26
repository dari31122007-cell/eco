<?php

use yii\helpers\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\RouteSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Маршруты';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="route-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()): ?>
    <p>
        <?= Html::a('Добавить маршрут', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
            'name',
            'distance',
            'duration',
            'difficulty',
            [
                'attribute' => 'image',
                'format' => 'raw',
                'value' => function($model) {
                    return $model->image 
                        ? Html::img(Yii::$app->request->baseUrl . $model->image, ['style' => 'width: 100px; border-radius: 8px;']) 
                        : '—';
                },
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()) 
                    ? '{view} {update} {delete}' 
                    : '{view}',
            ],
        ],
    ]); ?>

</div>