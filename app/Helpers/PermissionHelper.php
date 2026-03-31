<?php

if (!function_exists('hasPermission')) {
    function hasPermission($module, $action = 'view')
    {
        $permissions = session('permissions', []);
       
        return isset($permissions[$module][$action]) 
            && (int)$permissions[$module][$action] === 1;
    }
}
