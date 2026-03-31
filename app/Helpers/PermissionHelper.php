<?php

function hasPermission($module, $action)
{
    $permissions = session('permissions');

    return isset($permissions[$module][$action]) &&
           $permissions[$module][$action] == 1;
}
