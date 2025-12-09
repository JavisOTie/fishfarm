<?php

namespace app\controllers;

use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\HealthIncidents;
use yii\web\NotFoundHttpException;
use app\models\HealthIncidentsSearch;

/**
 * HealthIncidentsController implements the CRUD actions for HealthIncidents model.
 */
class HealthIncidentsController extends Controller
{
    /**
     * @inheritDoc
     */
 public function behaviors()
{
    return array_merge(
        parent::behaviors(),
        [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    // Rule for index: accessible to everyone with any RBAC role
                    [
                        'actions' => ['index'],
                        'allow' => true,
                        'roles' => ['systemAdmin', 'veterinaryOfficer'],
                    ],

                    // Rule for systemAdmin: full access
                    [   
                         'actions' => ['index'],
                        'allow' => true,
                        'roles' => ['systemAdmin'],
                    ],

                    // Rule for veterinaryOfficer: limited access
                    [
                        'actions' => ['view', 'update', 'delete', 'create'],
                        'allow' => true,
                        'roles' => ['veterinaryOfficer'],
                    ],
                ],
                'denyCallback' => function () {
                    throw new \yii\web\ForbiddenHttpException('You are not allowed to access this page.');
                },
            ],

            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ]
    );
}



    /**
     * Lists all HealthIncidents models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new HealthIncidentsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single HealthIncidents model.
     * @param int $incident_id Incident ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($incident_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($incident_id),
        ]);
    }

    /**
     * Creates a new HealthIncidents model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new HealthIncidents();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'incident_id' => $model->incident_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing HealthIncidents model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $incident_id Incident ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($incident_id)
    {
        $model = $this->findModel($incident_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'incident_id' => $model->incident_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing HealthIncidents model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $incident_id Incident ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($incident_id)
    {
        $this->findModel($incident_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the HealthIncidents model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $incident_id Incident ID
     * @return HealthIncidents the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($incident_id)
    {
        if (($model = HealthIncidents::findOne(['incident_id' => $incident_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
