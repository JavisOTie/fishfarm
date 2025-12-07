<?php

namespace app\controllers;

use app\models\PondsOrCages;
use app\models\PondsOrCagesSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PondsOrCagesController implements the CRUD actions for PondsOrCages model.
 */
class PondsOrCagesController extends Controller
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
     * Lists all PondsOrCages models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PondsOrCagesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single PondsOrCages model.
     * @param int $pond_cage_id Pond Cage ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($pond_cage_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($pond_cage_id),
        ]);
    }

    /**
     * Creates a new PondsOrCages model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new PondsOrCages();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'pond_cage_id' => $model->pond_cage_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing PondsOrCages model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $pond_cage_id Pond Cage ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($pond_cage_id)
    {
        $model = $this->findModel($pond_cage_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'pond_cage_id' => $model->pond_cage_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing PondsOrCages model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $pond_cage_id Pond Cage ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($pond_cage_id)
    {
        $this->findModel($pond_cage_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the PondsOrCages model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $pond_cage_id Pond Cage ID
     * @return PondsOrCages the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($pond_cage_id)
    {
        if (($model = PondsOrCages::findOne(['pond_cage_id' => $pond_cage_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
