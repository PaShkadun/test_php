<?php
    require_once "Logger.php";

    function validate($fieldName, $value) {
        switch ($fieldName) {
            case 'phone_number':
                if (!isset($value) || !ctype_digit($value) || mb_strlen($value) < 7 || mb_strlen($value) > 15) {
                    return false;
                }
                break;

            case 'password':
                if (!isset($value) || mb_strlen($value) < 5 || mb_strlen($value) > 255) {
                    return false;
                }
                break;
                
            case 'user_name':
                if (!isset($value) || mb_strlen($value) < 5 || mb_strlen($value) > 15) {
                    return false;
                }
                break;
                
            case 'email':
                if (!isset($value) || mb_strlen($value) < 5 || mb_strlen($value) > 15) {
                    return false;
                }
                break;

            default:
                logError("Undefiend fieldName: {$fieldName}");
                exit();
        }

        return true;
    }
?>