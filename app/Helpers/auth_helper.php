<?php

if (!function_exists('current_user')) {
    
    function current_user()
    {
        $session = session();

        if ($session->has('user_name')) {
            return $session->get('user_name');
        }

        return null;
    }
}
