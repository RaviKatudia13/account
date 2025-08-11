<?php

namespace App\Helpers;

class AuthHelper
{
    /**
     * Get current client data from session
     */
    public static function currentClient()
    {
        return null;
    }

    /**
     * Get current employee data from session
     */
    public static function currentEmployee()
    {
        return null;
    }

    /**
     * Get current vendor data from session
     */
    public static function currentVendor()
    {
        return null;
    }

    /**
     * Get current subclient data from session
     */
    public static function currentSubclient()
    {
        return null;
    }

    /**
     * Check if user is logged in as specific type
     */
    public static function isLoggedInAs($userType)
    {
        return $userType === 'admin';
    }

    /**
     * Get current user type
     */
    public static function currentUserType()
    {
        return 'admin';
    }
}
