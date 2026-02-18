<?php if (!isset($_COOKIE["user_id"])): ?>
    <?php
        header("Location: /");
        exit(); 
    ?>
<?php else: ?>
    <?php
        require_once "Database.php";
        require_once "Validator.php";
        require_once "Logger.php";
        
        $connection = getDatabase();

        function sendUpdateRequest($connection, $query, $fieldValue) {
            $stmt = $connection->prepare($query);
            $stmt->bind_param("si", $fieldValue, $_COOKIE['user_id']);

            try {
                return $stmt->execute();
            }
            catch (Exception $e) {
                return false;
            }
        }

        function showForms() {
            global $connection;

            $query =  "SELECT *
                    FROM Users 
                    WHERE id = ?
                    LIMIT 1";

            $stmt = $connection->prepare($query);
            $stmt->bind_param("i", $_COOKIE['user_id']);
            $stmt->execute();
                    
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            foreach ($row as $key => $value) {
                if ($key == 'id')
                    continue;

                $fieldName = $key . "_field";

                echo    "<div><form method=\"POST\" class=\"form\">
                            <label for=\"$fieldName\">Change $key</label>
                            <input type=\"tel\" name=\"$fieldName\" required>
                            <input type=\"submit\" name=\"$key\" value=\"Change\">
                        </form></div>";
            }
        }

        function trySendUpdateRequest($field, $fieldName) {
            if (isset($_POST[$field]))
                return;

            if (!validate($field, $_POST[$fieldName])) {
                alertError("Incorrect $field value");

                return;
            }

            global $connection;

            $query =  "UPDATE Users
                       SET $field = ? 
                       WHERE id = ?";
            
            if (!sendUpdateRequest($connection, $query, $_POST[$fieldName])) {
                alertError("Unable to update data");
            }
            else {
                alertInfo("Successfully updated");
            }
        }

        trySendUpdateRequest("phone_number", "phone_number_field");
        trySendUpdateRequest("email", "email_field");
        trySendUpdateRequest("user_name", "user_name_field");
        trySendUpdateRequest("password", "password_field");
    ?>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Profile</title>
</head>
<body>
    <?php
        require "HeadMenu.php";
    ?>

    <?php
        showForms();
    ?>
</body>
</html>