<?php

namespace app\controllers;

use app\models\User;
use app\models\RegForm;
use app\models\UserSearch;
use yii\web\Controller;
use app\models\Problem;
use app\models\ProblemSearch;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Category;
use app\models\ProblemCreateForm;
use yii\helpers\ArrayHelper;
use Yii;
use yii\web\UploadedFile;

/**
 * UserController implements the CRUD actions for User model.
 */
class LkController extends Controller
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
     * Lists all User models.
     *
     * @return string
     */

    public function beforeAction($action)
    {
        if (Yii::$app->user->isGuest) {
            $this->redirect('/site/login');
            return false;
        }
        if (!parent::beforeAction($action)) {
            return false;
        }
        return true;
    }

    public function actionIndex()
    {
        $searchModel = new ProblemSearch();
        $dataProvider = $searchModel->searchForUser($this->request->queryParams, Yii::$app->user->identity->id_user);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single User model.
     * @param int $id_user Id User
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
     * Creates a new User model.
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
                $model ->photo_before->saveAs('@app/web/uploads/' . $newFileName . '.' . $model->photo_before->extension);
                $model->photo_before = $newFileName . '.' . $model->photo_before->extension;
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

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_user Id User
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

    /**
     * Deletes an existing User model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_user Id User
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_problem)
    {
        if ($this->findModel($id_problem)->status_problem == 'Новая') {
            $this->findModel($id_problem)->delete();
            Yii::$app->session->setFlash('success', 'Заявка удалена');
        } else {
            Yii::$app->session->setFlash('danger', 'Заявка не может быть удалена, так как её статус был изменён администратором');
        }

        return $this->redirect(['index']);
    }

    /**
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_user Id User
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_problem)
    {
        if (($model = Problem::findOne(['id_problem' => $id_problem])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Страница не существует.');
    }
}
