<?php

namespace app\controllers;

use app\models\Recommendations;
use app\models\RecommendationsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * RecommendationsController implements the CRUD actions for Recommendations model.
 */
class RecommendationsController extends Controller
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
     * Lists all Recommendations models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new RecommendationsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Recommendations model.
     * @param int $recommendation_id Recommendation ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($recommendation_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($recommendation_id),
        ]);
    }

    /**
     * Creates a new Recommendations model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Recommendations();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'recommendation_id' => $model->recommendation_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Recommendations model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $recommendation_id Recommendation ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($recommendation_id)
    {
        $model = $this->findModel($recommendation_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'recommendation_id' => $model->recommendation_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Recommendations model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $recommendation_id Recommendation ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($recommendation_id)
    {
        $this->findModel($recommendation_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Recommendations model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $recommendation_id Recommendation ID
     * @return Recommendations the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($recommendation_id)
    {
        if (($model = Recommendations::findOne(['recommendation_id' => $recommendation_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
