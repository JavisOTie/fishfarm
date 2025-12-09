<?php

namespace app\controllers;

use yii\web\Controller;
use yii\filters\VerbFilter;
use app\models\PurchaseOrders;
use yii\web\NotFoundHttpException;
use app\models\PurchaseOrdersSearch;

/**
 * PurchaseOrdersController implements the CRUD actions for PurchaseOrders model.
 */
class PurchaseOrdersController extends Controller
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
                    [
                        'allow' => true,
                        'roles' => ['systemAdmin', 'financialManager'],
                    ],
                ],
                'denyCallback' => function () {
                    throw new \yii\web\ForbiddenHttpException('You are not allowed to access this page.');
                }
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
     * Lists all PurchaseOrders models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PurchaseOrdersSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single PurchaseOrders model.
     * @param int $po_id Po ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($po_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($po_id),
        ]);
    }

    /**
     * Creates a new PurchaseOrders model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new PurchaseOrders();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'po_id' => $model->po_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing PurchaseOrders model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $po_id Po ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($po_id)
    {
        $model = $this->findModel($po_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'po_id' => $model->po_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing PurchaseOrders model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $po_id Po ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($po_id)
    {
        $this->findModel($po_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the PurchaseOrders model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $po_id Po ID
     * @return PurchaseOrders the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($po_id)
    {
        if (($model = PurchaseOrders::findOne(['po_id' => $po_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
