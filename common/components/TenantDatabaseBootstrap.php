<?php

namespace common\components;

use Yii;
use yii\base\BootstrapInterface;
use yii\base\Application;
use yii\db\Connection;
use common\models\Tenant;

/**
 * TenantDatabaseBootstrap component switches the database connection
 * to the tenant's database when a logged-in non-admin user belongs to a tenant.
 * 
 * This component should be added to the bootstrap array in the application configuration.
 * It uses the EVENT_BEFORE_ACTION event to ensure the user session is initialized.
 * 
 * @package common\components
 */
class TenantDatabaseBootstrap implements BootstrapInterface
{
    /**
     * {@inheritdoc}
     */
    public function bootstrap($app)
    {
        // Only run for web applications (not console)
        if ($app instanceof \yii\web\Application) {
            // Attach event handler to run after user session is initialized
            $app->on(Application::EVENT_BEFORE_ACTION, [$this, 'switchToTenantDatabase']);
        }
    }

    /**
     * Switches the database connection to the tenant's database if conditions are met.
     * 
     * @param \yii\base\Event $event
     */
    public function switchToTenantDatabase($event)
    {
        $action = $event->action;
        $actionId = $action->id;
        $controllerId = $action->controller->id;

        $exclude = [
            'site' => ['login', 'logout', 'error'],
        ];

        if (isset($exclude[$controllerId]) && in_array($actionId, $exclude[$controllerId])) {
            return;
        }


        // Check if user is logged in
        if (Yii::$app->user->isGuest) {
            return;
        }

        $user = Yii::$app->user->identity;

        // Check if user is not an admin
        if (isset($user->role) && $user->role === 'admin' && empty($user->tenant_id)) {
            return;
        }

        // Load tenant information
        // Note: We need to use the main database connection to load tenant info
        // since we haven't switched yet
        $tenant = Tenant::findOne($user->tenant_id);
        if (!$tenant) {
            return;
        }

        // Get the main database connection configuration to extract host/port
        $mainDb = Yii::$app->db;
        $mainDsn = $mainDb->dsn;
        preg_match('/host=([^:;]+)/', $mainDsn, $hostMatches);
        preg_match('/port=(\d+)/', $mainDsn, $portMatches);
        
        $host = $hostMatches[1] ?? 'localhost';
        $port = $portMatches[1] ?? 3306;

        // Build DSN for tenant database
        $tenantDsn = "mysql:host={$host}:{$port};dbname={$tenant->db_name}";

        // Create tenant database connection
        $tenantDb = new Connection([
            'dsn' => $tenantDsn,
            'username' => $tenant->db_username,
            'password' => $tenant->db_password,
            'charset' => $mainDb->charset ?? 'utf8',
        ]);

        // Replace the default database connection with tenant database
        Yii::$app->set('db', $tenantDb);
    }
}
