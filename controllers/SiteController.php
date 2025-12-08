<?php

namespace app\controllers;

use Yii;
use yii\web\Response;
use yii\web\Controller;
use app\models\LoginForm;
use app\models\ContactForm;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;


class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    // public function actionIndex()
    // {
    //     return $this->render('index');
    // }
public function actionIndex()
{
    // ======== PIE CHART DATA (Fish Stock Distribution) ========
    $fish = Yii::$app->db->createCommand("
        SELECT s.common_name, SUM(p.current_stock) as total_stock
        FROM pond_cycles p
        JOIN species s ON p.species_id = s.species_id
        GROUP BY p.species_id
    ")->queryAll();

    $fishData = [["Species", "Stock"]];
    foreach ($fish as $f) {
        $fishData[] = [$f["common_name"], (int)$f["total_stock"]];
    }


    // ======== BAR CHART DATA (Monthly Harvest) ========
    $harvest = Yii::$app->db->createCommand("
        SELECT DATE_FORMAT(harvest_date, '%b') AS month, SUM(quantity_kg) AS qty
        FROM harvest_records
        GROUP BY MONTH(harvest_date)
    ")->queryAll();

    $harvestData = [["Month", "Quantity"]];
    foreach ($harvest as $h) {
        $harvestData[] = [$h["month"], (float)$h["qty"]];
    }


    // ======== LINE CHART DATA (Mortality Trends) ========
    $mortality = Yii::$app->db->createCommand("
        SELECT date, SUM(quantity) AS qty
        FROM mortality_logs
        GROUP BY date
    ")->queryAll();

    $mortalityData = [["Date", "Deaths"]];
    foreach ($mortality as $m) {
        $mortalityData[] = [$m["date"], (int)$m["qty"]];
    }


    // ======== DONUT CHART DATA (Expenses by Category) ========
    $expenses = Yii::$app->db->createCommand("
        SELECT c.category_name, SUM(e.amount) AS total
        FROM expenses e
        JOIN expense_categories c ON e.category_id = c.category_id
        GROUP BY e.category_id
    ")->queryAll();

    $expenseData = [["Category", "Amount"]];
    foreach ($expenses as $e) {
        $expenseData[] = [$e["category_name"], (float)$e["total"]];
    }


    // ======== KPI CARDS ========
    $totalStock = Yii::$app->db->createCommand("
        SELECT SUM(current_stock) FROM pond_cycles
    ")->queryScalar();

    $totalFarms = Yii::$app->db->createCommand("
        SELECT COUNT(*) FROM farms
    ")->queryScalar();

    $totalSales = Yii::$app->db->createCommand("
        SELECT SUM(total_amount) FROM sales
    ")->queryScalar();

    $totalStaff = Yii::$app->db->createCommand("
        SELECT COUNT(*) FROM farm_staff
    ")->queryScalar();


    return $this->render('index', [
        'fishData' => json_encode($fishData),
        'harvestData' => json_encode($harvestData),
        'mortalityData' => json_encode($mortalityData),
        'expenseData' => json_encode($expenseData),
        'totalStock' => $totalStock,
        'totalFarms' => $totalFarms,
        'totalSales' => $totalSales,
        'totalStaff' => $totalStaff,
    ]);
}

        
    /**
     * Login action.
     *
     * @return Response|string
     */
   public function actionLogin()
{
    if (!Yii::$app->user->isGuest) {
        return $this->redirect(['site/index']);
    }

    $model = new LoginForm();

    if ($model->load(Yii::$app->request->post()) && $model->login()) {
        return $this->redirect(['site/index']);
    }

    $model->password = '';

    // Use the standalone login layout
    $this->layout = 'login';
    return $this->render('login', [
        'model' => $model,
    ]);
}



    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }
}
