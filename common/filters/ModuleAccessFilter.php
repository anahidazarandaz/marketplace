<?php

namespace common\filters;

use Yii;
use yii\base\ActionFilter;
use yii\web\ForbiddenHttpException;
use common\models\TenantModule;

/**
 * ModuleAccessFilter restricts user access to modules based on the tenant_module table.
 * 
 * This filter checks if the current user has access to the module they're trying to access.
 * Admins (role='admin') bypass this check.
 * 
 * @package common\filters
 */
class ModuleAccessFilter extends ActionFilter
{
    /**
     * List of routes that should be excluded from module access checking.
     * These routes are always accessible regardless of module permissions.
     * 
     * @var array
     */
    public $except = [
        'site/login',
        'site/logout',
        'site/error',
    ];

    /**
     * Whether to allow access if user is an admin.
     * 
     * @var bool
     */
    public $allowAdmins = true;

    /**
     * {@inheritdoc}
     */
    public function beforeAction($action)
    {

//        $module = Yii::$app->controller->module;
//        if ($module && $module->id === 'api') {
//            return parent::beforeAction($action);
//        }

        // Get the current route
        $route = $action->getUniqueId();
        
        // Check if this route should be excluded
        foreach ($this->except as $pattern) {
            if (fnmatch($pattern, $route)) {
                return parent::beforeAction($action);
            }
        }

        // Get the current module ID from the route
        $moduleId = $this->getModuleIdFromRoute($route);
        
        // If no module is being accessed, allow the request
        if ($moduleId === null) {
            return parent::beforeAction($action);
        }

        // Check if user is logged in
        if (Yii::$app->user->isGuest) {
            Yii::$app->user->loginRequired();
            return false;
        }

        $user = Yii::$app->user->identity;

        // Allow admins to bypass module access check
        if ($this->allowAdmins && isset($user->role) && $user->role === 'admin') {
            return parent::beforeAction($action);
        }

        // Check if user has access to this module
        if (!$this->hasModuleAccess($user->id, $moduleId)) {
            throw new ForbiddenHttpException('You do not have permission to access this module.');
        }

        return parent::beforeAction($action);
    }

    /**
     * Extracts the module ID from the route.
     * 
     * In Yii2, module routes are typically in the format: module-id/controller/action
     * This method extracts the module ID from the current controller's module.
     * 
     * @param string $route The current route (e.g., 'module-id/controller/action')
     * @return string|null The module ID or null if no module is detected
     */
    protected function getModuleIdFromRoute($route)
    {
        // First, try to get module from the controller's module property
        // This is the most reliable way in Yii2
        try {
            if (Yii::$app->controller && Yii::$app->controller->module) {
                $module = Yii::$app->controller->module;
                // If the module ID is different from the application ID, it's a sub-module
                if ($module && $module->id !== Yii::$app->id) {
                    return $module->id;
                }
            }
        } catch (\Exception $e) {
            // If controller is not available, fall through to route-based detection
        }

        // Fallback: Check if the first part of the route matches a registered module
        $parts = explode('/', $route);
        if (!empty($parts)) {
            $firstPart = $parts[0];
            $modules = Yii::$app->modules;
            if (isset($modules[$firstPart])) {
                return $firstPart;
            }
        }

        return null;
    }

    /**
     * Checks if a user has access to a specific module.
     * The access is determined by the user's tenant having access to the module.
     * 
     * @param int $userId The user ID
     * @param string $moduleId The module ID
     * @return bool True if user's tenant has access, false otherwise
     */
    protected function hasModuleAccess($userId, $moduleId)
    {
        $user = \common\models\User::findOne($userId);
        if (!$user || !$user->tenant_id) {
            return false;
        }
        
        return TenantModule::find()
            ->where(['tenant_id' => $user->tenant_id, 'module_id' => $moduleId])
            ->exists();
    }
}
