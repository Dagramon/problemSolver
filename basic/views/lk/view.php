<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Problem $model */

$this->title = $model->id_problem;
$this->params['breadcrumbs'][] = ['label' => 'Проблемы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="problem-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Обновить', ['update', 'id_problem' => $model->id_problem], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id_problem' => $model->id_problem], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Уверены что хотите удалить?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id_problem',
            'name_problem',
            'description_problem:ntext',
            'timestamp_problem',
            'id_user',
            'id_category',
            'status_problem',
            'photo_before',
            'photo_after',
        ],
    ]) ?>

</div>
