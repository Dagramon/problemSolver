<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Problem $model */

$this->title = 'Обновить проблему: ' . $model->id_problem;
$this->params['breadcrumbs'][] = ['label' => 'Проблемы', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_problem, 'url' => ['view', 'id_problem' => $model->id_problem]];
$this->params['breadcrumbs'][] = 'Обновить';
?>
<div class="problem-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('view', [
        'model' => $model,
    ]) ?>

</div>
