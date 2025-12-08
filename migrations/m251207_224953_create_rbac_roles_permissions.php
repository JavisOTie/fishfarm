<?php

use yii\db\Migration;

/**
 * Class m251208_001000_assign_roles_to_users
 * Pre-assign RBAC roles to existing users
 */
class m251208_001000_assign_roles_to_users extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        // Role => User mapping
        $assignments = [
            'FS2' => 'FS2', // System Administrator -> Sam
            'FS3' => 'FS3', // Farm Manager -> Dorine
            'FS4' => 'FS4', // Aquaculture Manager -> Yutiko
            'FS1' => 'FS1', // Financial Manager -> Otieno_javis
            'FS5' => 'FS5', // Inventory & Procurement Officer -> Hillary
            'FS6' => 'FS6', // Farm Technician -> Valary
            'FS7' => 'FS7', // Data Analyst -> Elisha
            'FS8' => 'FS8', // Investment Partner -> Richard
            'FS10' => 'FS10', // Veterinary -> Andason
        ];

        foreach ($assignments as $roleId => $userId) {
            $role = $auth->getRole($roleId);
            if ($role !== null) {
                try {
                    $auth->assign($role, $userId);
                } catch (\Exception $e) {
                    echo "Failed to assign role {$roleId} to user {$userId}: " . $e->getMessage() . "\n";
                }
            } else {
                echo "Role {$roleId} does not exist.\n";
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $auth = Yii::$app->authManager;

        $roles = ['FS2','FS3','FS4','FS1','FS5','FS6','FS7','FS8','FS10'];
        $users = ['FS2','FS3','FS4','FS1','FS5','FS6','FS7','FS8','FS10'];

        foreach ($roles as $roleId) {
            $role = $auth->getRole($roleId);
            if ($role) {
                foreach ($users as $userId) {
                    try {
                        $auth->revoke($role, $userId);
                    } catch (\Exception $e) {
                        echo "Failed to revoke role {$roleId} from user {$userId}: " . $e->getMessage() . "\n";
                    }
                }
            }
        }
    }
}
