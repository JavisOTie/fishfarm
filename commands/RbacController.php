<?php
namespace app\commands;

use Yii;
use yii\console\Controller;

class RbacController extends Controller
{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();

        $roles = [
            'systemAdmin',
            'financialManager',
            'veterinaryOfficer',
            'farmManager',
            'aquacultureManager',
            'inventoryOfficer',
            'farmTechnician',
            'dataAnalyst',
            'investmentPartner'
        ];

        foreach ($roles as $roleName) {
            $role = $auth->createRole($roleName);
            $auth->add($role);
        }

        echo "RBAC roles created.\n";
    }

   public function actionAssign()
{
    $auth = Yii::$app->authManager;

    $auth->assign($auth->getRole('financialManager'), 'FS15');
    $auth->assign($auth->getRole('veterinaryOfficer'), 'FS13');
    $auth->assign($auth->getRole('systemAdmin'), 'FS16');
    $auth->assign($auth->getRole('farmManager'), 'FS3');
    $auth->assign($auth->getRole('aquacultureManager'), 'FS4');
    $auth->assign($auth->getRole('inventoryOfficer'), 'FS12');
    $auth->assign($auth->getRole('farmTechnician'), 'FS6');
    $auth->assign($auth->getRole('dataAnalyst'), 'FS14');
    $auth->assign($auth->getRole('investmentPartner'), 'FS8');

    echo "Roles assigned successfully.\n";
}


}
