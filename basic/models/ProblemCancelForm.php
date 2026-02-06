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
class ProblemCancelForm extends Problem
{


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
           // [['photo_before', 'photo_after'], 'default', 'value' => null],
           // [['status_problem'], 'default', 'value' => 'Новая'],
            //[['name_problem', 'description_problem', 'id_user', 'id_category'], 'required'],
            //[['photo_before'], 'file', 'extensions' => ['png', 'jpg', 'jpeg', 'bmp'], 'maxSize' => 10*1024*1024],
            [['reason_problem'], 'required'],
            //[['description_problem', 'status_problem'], 'string'],
            //[['timestamp_problem'], 'safe'],
            //[['id_user', 'id_category'], 'integer'],
            //[['name_problem', 'photo_before', 'photo_after'], 'string', 'max' => 255],
            //[['id_category'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['id_category' => 'id_category']],
            //[['id_user'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_user' => 'id_user']],
        ];
    }

}
