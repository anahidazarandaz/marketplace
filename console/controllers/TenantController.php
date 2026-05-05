<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use common\models\Tenant;
use yii\console\controllers\MigrateController;
use yii\db\Connection;

/**
 * Tenant management console controller.
 */
class TenantController extends Controller
{
    /**
     * @var string|null The path to migration files (can be set via --migrationPath option)
     */
    public $migrationPath;

    /**
     * {@inheritdoc}
     */
    public function options($actionID)
    {
        $options = parent::options($actionID);
        if (in_array($actionID, ['migrate', 'migrate-down', 'migrate-fresh'])) {
            $options[] = 'migrationPath';
        }
        return $options;
    }
    /**
     * Creates a database and user for a tenant.
     * 
     * Usage: php yii tenant/create-db <tenant_id>
     * 
     * @param int $tenantId The ID of the tenant
     * @return int Exit code
     */
    public function actionCreateDb($tenantId)
    {
        // Find the tenant
        $tenant = Tenant::findOne($tenantId);
        
        if (!$tenant) {
            $this->stderr("Error: Tenant with ID {$tenantId} not found.\n", \yii\helpers\Console::FG_RED);
            return ExitCode::DATAERR;
        }

        $dbName = $tenant->db_name;
        $dbUsername = $tenant->db_username;
        $dbPassword = $tenant->db_password;

        $this->stdout("Creating database and user for tenant: {$tenant->name} (ID: {$tenantId})\n");
        $this->stdout("Database name: {$dbName}\n");
        $this->stdout("Database username: {$dbUsername}\n");

        // Get the main database connection configuration
        $db = Yii::$app->db;
        $dsn = $db->dsn;
        preg_match('/host=([^:;]+)/', $dsn, $hostMatches);
        preg_match('/port=(\d+)/', $dsn, $portMatches);
        
        $host = $hostMatches[1] ?? 'localhost';
        $port = $portMatches[1] ?? 3306;
        $rootUsername = $db->username;
        $rootPassword = $db->password;

        try {
            // Connect to MySQL without selecting a database
            $pdo = new \PDO(
                "mysql:host={$host}:{$port}",
                $rootUsername,
                $rootPassword,
                [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
            );

            // Create the database
            $this->stdout("Creating database '{$dbName}'...\n");
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $this->stdout("Database '{$dbName}' created successfully.\n", \yii\helpers\Console::FG_GREEN);

            // Create the user (drop if exists first to avoid errors)
            // MySQL requires separate users for 'localhost' and remote connections
            // We'll create for both 'localhost' and the specific host if different
            $this->stdout("Creating user '{$dbUsername}'...\n");
            
            // Drop existing users if they exist
            $pdo->exec("DROP USER IF EXISTS '{$dbUsername}'@'localhost'");
            if ($host !== 'localhost' && $host !== '127.0.0.1') {
                $pdo->exec("DROP USER IF EXISTS '{$dbUsername}'@'{$host}'");
            }
            
            // Create user for localhost
            $pdo->exec("CREATE USER '{$dbUsername}'@'localhost' IDENTIFIED BY '{$dbPassword}'");
            
            // Create user for the specific host if it's not localhost
            if ($host !== 'localhost' && $host !== '127.0.0.1') {
                $pdo->exec("CREATE USER '{$dbUsername}'@'{$host}' IDENTIFIED BY '{$dbPassword}'");
            }
            
            $this->stdout("User '{$dbUsername}' created successfully.\n", \yii\helpers\Console::FG_GREEN);

            // Grant privileges on the database
            $this->stdout("Granting privileges...\n");
            $pdo->exec("GRANT ALL PRIVILEGES ON `{$dbName}`.* TO '{$dbUsername}'@'localhost'");
            if ($host !== 'localhost' && $host !== '127.0.0.1') {
                $pdo->exec("GRANT ALL PRIVILEGES ON `{$dbName}`.* TO '{$dbUsername}'@'{$host}'");
            }
            $pdo->exec("FLUSH PRIVILEGES");
            $this->stdout("Privileges granted successfully.\n", \yii\helpers\Console::FG_GREEN);

            $this->stdout("\nDatabase and user created successfully!\n", \yii\helpers\Console::FG_GREEN);
            return ExitCode::OK;

        } catch (\PDOException $e) {
            $this->stderr("Error: " . $e->getMessage() . "\n", \yii\helpers\Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        } catch (\Exception $e) {
            $this->stderr("Error: " . $e->getMessage() . "\n", \yii\helpers\Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }

    /**
     * Runs migrations on the database specified for a tenant.
     * 
     * Usage: php yii tenant/migrate <tenant_id> [--migrationPath=@console/migrations]
     * 
     * @param int $tenantId The ID of the tenant
     * @return int Exit code
     */
    public function actionMigrate($tenantId)
    {
        // Find the tenant
        $tenant = Tenant::findOne($tenantId);
        
        if (!$tenant) {
            $this->stderr("Error: Tenant with ID {$tenantId} not found.\n", \yii\helpers\Console::FG_RED);
            return ExitCode::DATAERR;
        }

        $this->stdout("Running migrations for tenant: {$tenant->name} (ID: {$tenantId})\n");
        $this->stdout("Database: {$tenant->db_name}\n");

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

        try {
            // Test the connection
            $tenantDb->open();
            $this->stdout("Connected to tenant database successfully.\n", \yii\helpers\Console::FG_GREEN);
        } catch (\Exception $e) {
            $this->stderr("Error: Failed to connect to tenant database: " . $e->getMessage() . "\n", \yii\helpers\Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }

        // Get migration path from option or config
        $migrationPath = $this->migrationPath;
        
        if ($migrationPath === null) {
            // Try to get from MigrateController config in controllerMap
            $controllerMap = Yii::$app->controllerMap;
            if (isset($controllerMap['migrate']) && isset($controllerMap['migrate']['migrationPath'])) {
                $migrationPath = $controllerMap['migrate']['migrationPath'];
            } else {
                // Use default
                $migrationPath = '@console/migrations';
            }
        }

        // Resolve alias if needed
        $migrationPath = Yii::getAlias($migrationPath);
        
        if (!is_dir($migrationPath)) {
            $this->stderr("Error: Migration path does not exist: {$migrationPath}\n", \yii\helpers\Console::FG_RED);
            return ExitCode::DATAERR;
        }

        $this->stdout("Migration path: {$migrationPath}\n");

        // Save the original database connection
        $originalDb = Yii::$app->db;
        
        try {
            // Temporarily replace the database connection
            Yii::$app->set('db', $tenantDb);
            
            // Create and configure MigrateController
            $migrateController = new MigrateController('migrate', Yii::$app);
            $migrateController->migrationPath = $migrationPath;
            $migrateController->interactive = false;
            
            // Run migrations
            $this->stdout("\nRunning migrations...\n");
            $exitCode = $migrateController->actionUp();
            
            if ($exitCode === ExitCode::OK) {
                $this->stdout("\nMigrations completed successfully!\n", \yii\helpers\Console::FG_GREEN);
            } else {
                $this->stderr("\nMigrations failed.\n", \yii\helpers\Console::FG_RED);
            }
            
            return $exitCode;
            
        } catch (\Exception $e) {
            $this->stderr("Error: " . $e->getMessage() . "\n", \yii\helpers\Console::FG_RED);
            if (YII_DEBUG) {
                $this->stderr($e->getTraceAsString() . "\n", \yii\helpers\Console::FG_RED);
            }
            return ExitCode::UNSPECIFIED_ERROR;
        } finally {
            // Restore the original database connection
            Yii::$app->set('db', $originalDb);
        }
    }

    /**
     * Rolls back migrations on the database specified for a tenant.
     * 
     * Usage: php yii tenant/migrate-down <tenant_id> [limit] [--migrationPath=@console/migrations]
     * 
     * @param int $tenantId The ID of the tenant
     * @param int $limit The number of migrations to rollback (default: 1)
     * @return int Exit code
     */
    public function actionMigrateDown($tenantId, $limit = 1)
    {
        // Find the tenant
        $tenant = Tenant::findOne($tenantId);
        
        if (!$tenant) {
            $this->stderr("Error: Tenant with ID {$tenantId} not found.\n", \yii\helpers\Console::FG_RED);
            return ExitCode::DATAERR;
        }

        $this->stdout("Rolling back migrations for tenant: {$tenant->name} (ID: {$tenantId})\n");
        $this->stdout("Database: {$tenant->db_name}\n");
        $this->stdout("Limit: {$limit}\n");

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

        try {
            // Test the connection
            $tenantDb->open();
            $this->stdout("Connected to tenant database successfully.\n", \yii\helpers\Console::FG_GREEN);
        } catch (\Exception $e) {
            $this->stderr("Error: Failed to connect to tenant database: " . $e->getMessage() . "\n", \yii\helpers\Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }

        // Get migration path from option or config
        $migrationPath = $this->migrationPath;
        
        if ($migrationPath === null) {
            // Try to get from MigrateController config in controllerMap
            $controllerMap = Yii::$app->controllerMap;
            if (isset($controllerMap['migrate']) && isset($controllerMap['migrate']['migrationPath'])) {
                $migrationPath = $controllerMap['migrate']['migrationPath'];
            } else {
                // Use default
                $migrationPath = '@console/migrations';
            }
        }

        // Resolve alias if needed
        $migrationPath = Yii::getAlias($migrationPath);
        
        if (!is_dir($migrationPath)) {
            $this->stderr("Error: Migration path does not exist: {$migrationPath}\n", \yii\helpers\Console::FG_RED);
            return ExitCode::DATAERR;
        }

        $this->stdout("Migration path: {$migrationPath}\n");

        // Save the original database connection
        $originalDb = Yii::$app->db;
        
        try {
            // Temporarily replace the database connection
            Yii::$app->set('db', $tenantDb);
            
            // Create and configure MigrateController
            $migrateController = new MigrateController('migrate', Yii::$app);
            $migrateController->migrationPath = $migrationPath;
            $migrateController->interactive = false;
            
            // Rollback migrations
            $this->stdout("\nRolling back migrations...\n");
            $exitCode = $migrateController->actionDown($limit);
            
            if ($exitCode === ExitCode::OK) {
                $this->stdout("\nMigrations rolled back successfully!\n", \yii\helpers\Console::FG_GREEN);
            } else {
                $this->stderr("\nMigration rollback failed.\n", \yii\helpers\Console::FG_RED);
            }
            
            return $exitCode;
            
        } catch (\Exception $e) {
            $this->stderr("Error: " . $e->getMessage() . "\n", \yii\helpers\Console::FG_RED);
            if (YII_DEBUG) {
                $this->stderr($e->getTraceAsString() . "\n", \yii\helpers\Console::FG_RED);
            }
            return ExitCode::UNSPECIFIED_ERROR;
        } finally {
            // Restore the original database connection
            Yii::$app->set('db', $originalDb);
        }
    }

    /**
     * Drops all tables and re-runs migrations on the database specified for a tenant.
     * 
     * Usage: php yii tenant/migrate-fresh <tenant_id> [--migrationPath=@console/migrations]
     * 
     * @param int $tenantId The ID of the tenant
     * @return int Exit code
     */
    public function actionMigrateFresh($tenantId)
    {
        // Find the tenant
        $tenant = Tenant::findOne($tenantId);
        
        if (!$tenant) {
            $this->stderr("Error: Tenant with ID {$tenantId} not found.\n", \yii\helpers\Console::FG_RED);
            return ExitCode::DATAERR;
        }

        $this->stdout("Running fresh migrations for tenant: {$tenant->name} (ID: {$tenantId})\n");
        $this->stdout("Database: {$tenant->db_name}\n");
        $this->stdout("WARNING: This will drop all tables and re-run migrations!\n", \yii\helpers\Console::FG_YELLOW);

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

        try {
            // Test the connection
            $tenantDb->open();
            $this->stdout("Connected to tenant database successfully.\n", \yii\helpers\Console::FG_GREEN);
        } catch (\Exception $e) {
            $this->stderr("Error: Failed to connect to tenant database: " . $e->getMessage() . "\n", \yii\helpers\Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }

        // Get migration path from option or config
        $migrationPath = $this->migrationPath;
        
        if ($migrationPath === null) {
            // Try to get from MigrateController config in controllerMap
            $controllerMap = Yii::$app->controllerMap;
            if (isset($controllerMap['migrate']) && isset($controllerMap['migrate']['migrationPath'])) {
                $migrationPath = $controllerMap['migrate']['migrationPath'];
            } else {
                // Use default
                $migrationPath = '@console/migrations';
            }
        }

        // Resolve alias if needed
        $migrationPath = Yii::getAlias($migrationPath);
        
        if (!is_dir($migrationPath)) {
            $this->stderr("Error: Migration path does not exist: {$migrationPath}\n", \yii\helpers\Console::FG_RED);
            return ExitCode::DATAERR;
        }

        $this->stdout("Migration path: {$migrationPath}\n");

        // Save the original database connection
        $originalDb = Yii::$app->db;
        
        try {
            // Temporarily replace the database connection
            Yii::$app->set('db', $tenantDb);
            
            // Create and configure MigrateController
            $migrateController = new MigrateController('migrate', Yii::$app);
            $migrateController->migrationPath = $migrationPath;
            $migrateController->interactive = false;
            
            // Run fresh migrations (drops all tables and re-runs migrations)
            $this->stdout("\nRunning fresh migrations...\n");
            $exitCode = $migrateController->actionFresh();
            
            if ($exitCode === ExitCode::OK) {
                $this->stdout("\nFresh migrations completed successfully!\n", \yii\helpers\Console::FG_GREEN);
            } else {
                $this->stderr("\nFresh migrations failed.\n", \yii\helpers\Console::FG_RED);
            }
            
            return $exitCode;
            
        } catch (\Exception $e) {
            $this->stderr("Error: " . $e->getMessage() . "\n", \yii\helpers\Console::FG_RED);
            if (YII_DEBUG) {
                $this->stderr($e->getTraceAsString() . "\n", \yii\helpers\Console::FG_RED);
            }
            return ExitCode::UNSPECIFIED_ERROR;
        } finally {
            // Restore the original database connection
            Yii::$app->set('db', $originalDb);
        }
    }

    public function actionPassword(){
        $pass=Yii::$app->security->generatePasswordHash(1234);
        echo $pass;
    }
}
