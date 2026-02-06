<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "problem".
 *
 * @property int $id_problem
 * @property string $name_problem
 * @property string $description_problem
 * @property string $timestamp_problem
 * @property int $id_user
 * @property int $id_category
 * @property string $status_problem
 * @property string|null $photo_before
 * @property string|null $photo_after
 *
 * @property Category $category
 * @property User $user
 */
class ProblemSolveForm extends Problem
{

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['photo_after'], 'required'],
            [['photo_after'], 'file', 'extensions' => 'png, jpg, jpeg, bmp', 'maxSize' => 10*1024*1024],
        ];
    }

}
