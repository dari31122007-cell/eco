<?php

use yii\helpers\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\BikeStatusSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Статусы велосипедов';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-status-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()): ?>
    <p>
        <?= Html::a('Создать статус', ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
            'status',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()) 
                    ? '{view} {update} {delete}' 
                    : '{view}',
            ],
        ],
    ]); ?>

</div>