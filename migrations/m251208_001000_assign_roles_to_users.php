<?php

use yii\db\Migration;

class m251208_001000_assign_roles_to_users extends Migration
{
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        // Assign roles to users
        $roleAssignments = [
            'FS2' => 'system_admin',        // Sam -> System Administrator
            'FS3' => 'farm_manager',        // Dorine -> Farm Manager
            'FS4' => 'aquaculture_manager', // Yutiko -> Aquaculture Manager
            'FS1' => 'finance_manager',     // Otieno_javis -> Financial Manager
            'FS5' => 'inventory_procurement', // Hillary -> Inventory & Procurement Officer
            'FS6' => 'farm_technician',     // Valary -> Farm Technician
            'FS7' => 'data_analyst',        // Elisha -> Data Analyst
            'FS8' => 'investment_partner',  // Richard -> Investment Partner
            'FS10'=> 'veterinary',          // Andason -> Veterinary
        ];

        foreach ($roleAssignments as $userId => $roleName) {
            $role = $auth->getRole($roleName);
            if ($role) {
                $auth->assign($role, $userId);
            }
        }
    }

    public function safeDown()
    {
        $auth = Yii::$app->authManager;

        $roleAssignments = [
            'FS2' => 'system_admin',
            'FS3' => 'farm_manager',
            'FS4' => 'aquaculture_manager',
            'FS1' => 'finance_manager',
            'FS5' => 'inventory_procurement',
            'FS6' => 'farm_technician',
            'FS7' => 'data_analyst',
            'FS8' => 'investment_partner',
            'FS10'=> 'veterinary',
        ];

        foreach ($roleAssignments as $userId => $roleName) {
            $role = $auth->getRole($roleName);
            if ($role) {
                $auth->revoke($role, $userId);
            }
        }
    }
}
