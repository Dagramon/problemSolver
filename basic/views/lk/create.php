<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;


/** @var yii\web\View $this */
/** @var app\models\Problem $model */

$this->title = 'Создать проблему';
$this->params['breadcrumbs'][] = ['label' => 'Проблемы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="problem-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="problem-form">

        <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

        <?= $form->field($model,'name_problem')->textInput(['maxLength' => true]) ?>
        <?= $form->field($model,'description_problem')->textarea(['rows' => 6]) ?>
        <?= $form->field($model,'id_category')->dropDownList($categories) ?>
        <?= $form->field($model,'photo_before')->fileInput() ?>
        <div class="form-group">
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
        </div>
        <?php ActiveForm::end();    ?>

</div>
