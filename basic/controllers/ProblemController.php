<?php

namespace app\controllers;

use app\models\Problem;
use app\models\ProblemSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\VerbFilter;
use app\models\ProblemCancelForm;
use app\models\ProblemSolveForm;
use app\models\ProblemCreateForm;
use app\models\Category;
use yii\helpers\ArrayHelper;
use Yii;

/**
 * ProblemController implements the CRUD actions for Problem model.
 */
class ProblemController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Problem models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ProblemSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Problem model.
     * @param int $id_problem Id Problem
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_problem)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_problem),
        ]);
    }

    /**
     * Creates a new Problem model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */

    public function actionCreate()
    {
        $model = new ProblemCreateForm;
        $categories = Category::find()->all();
        $categories = ArrayHelper::map($categories, 'id_category', 'name_category');
        
        if ($this->request->isPost) {

            if ($model->load($this->request->post())) {
                $model->photo_before = UploadedFile::getInstance($model, 'photo_before');
                $newFileName = md5($model->photo_before->baseName . '.' . $model->photo_before->extension . time());
                $model->photo_before->saveAs('@app/web/uploads/' . $newFileName . '.' . $model->photo_before->extension);
                $model->photo_before = $newFileName;
                $model->id_user = Yii::$app->user->identity->id_user;
                $model->save();
                return $this->redirect(['/lk']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
            'categories' => $categories,
        ]);
    }

    public function actionSolve($id_problem)
    {
        $model = ProblemSolveForm::findOne($id_problem);
        
        if ($this->request->isPost) {

            if ($model->load($this->request->post())) {
                $model->photo_after = UploadedFile::getInstance($model, 'photo_after');
                $newFileName = md5($model->photo_after->baseName . '.' . $model->photo_after->extension . time());
                $model->photo_after->saveAs('@app/web/uploads/' . $newFileName . '.' . $model->photo_after->extension);
                $model->photo_after = $newFileName . '.' . $model->photo_after->extension;
                $model->id_user = Yii::$app->user->identity->id_user;
                $model->status_problem = 'Решена';
                $model->save();
                return $this->redirect(['/problem']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('solve', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Problem model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_problem Id Problem
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_problem)
    {
        $model = $this->findModel($id_problem);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_problem' => $model->id_problem]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }
     public function actionCancel($id_problem)
    {
        $model = ProblemCancelForm::findOne($id_problem);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            $model->status_problem = 'Отклонена';
            $model->save();
            return $this->redirect(['index']);
        }

        return $this->render('cancel', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Problem model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_problem Id Problem
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_problem)
    {
        $this->findModel($id_problem)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Problem model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_problem Id Problem
     * @return Problem the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_problem)
    {
        if (($model = Problem::findOne(['id_problem' => $id_problem])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Страница не существует');
    }
}
