<?php

namespace app\controllers;

use app\models\Species;
use app\models\SpeciesSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * SpeciesController implements the CRUD actions for Species model.
 */
class SpeciesController extends Controller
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
     * Lists all Species models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new SpeciesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Species model.
     * @param int $species_id Species ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($species_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($species_id),
        ]);
    }

    /**
     * Creates a new Species model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Species();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'species_id' => $model->species_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Species model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $species_id Species ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($species_id)
    {
        $model = $this->findModel($species_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'species_id' => $model->species_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Species model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $species_id Species ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($species_id)
    {
        $this->findModel($species_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Species model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $species_id Species ID
     * @return Species the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($species_id)
    {
        if (($model = Species::findOne(['species_id' => $species_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
