<?php if (isset($_COOKIE["user_id"])): ?>
    <?php
        header("Location: /");
        exit(); 
    ?>
<?php else: ?>
    <?php
        require_once "Captcha.php";

        function isUniqUser($connection, $phoneNumber, $userName, $email) {
            $query =  "SELECT id 
                    FROM Users 
                    WHERE phone_number = ? OR user_name = ? OR email = ?
                    LIMIT 1";
            
            $stmt = $connection->prepare($query);
            $stmt->bind_param("sss", $phoneNumber, $userName, $email);
            $stmt->execute();
            $result = $stmt->get_result();

            return $result->num_rows == 0;
        }

        if (isset($_POST['register']) && checkCaptcha()) {
            require_once "Database.php";
            require_once "Validator.php";
            require_once "Logger.php";

            $connection = getDatabase();

            $isValidData = true;

            $message = "Something went wrong:\n";

            if (!isUniqUser($connection, $_POST['phone_number'], $_POST['user_name'], $_POST['email'])) {
                $isValidData = false;
                $message = $message . "Email or phone or username has already exist\n";
            }

            if (!isset($_POST['password']) || $_POST['password'] != $_POST['repeat_password']) {
                $isValidData = false;
                $message = $message . "Passwords are not equal\n";
            }

            if (!validate('password', $_POST['password'])) {
                $isValidData = false;
                $message = $message . "Passwords' length is not valid\n";
            }

            if (!validate('phone_number', $_POST['phone_number'])) {
                $isValidData = false;
                $message = $message . "Incorrect phone number\n";
            }

            if (!validate('user_name', $_POST['user_name'])) {
                $isValidData = false;
                $message = $message . "Not valid username length.\n";
            }

            if (!validate('email', $_POST['email'])) {
                $isValidData = false;
                $message = $message . "Not valid email length.\n";
            }

            if (!$isValidData) {
                alertError($message);
            }
            else {
                $query = "INSERT INTO Users (phone_number, user_name, email, password)
                          VALUES (?, ?, ?, ?)";
                                                    
                $stmt = $connection->prepare($query);
                $stmt->bind_param("ssss", $_POST['phone_number'], $_POST['user_name'], $_POST['email'], $_POST['password']);
                
                if ($stmt->execute()) {
                    alertInfo("Successfully. You can login");
                } 
                else {
                    alertError("Database error");
                }
            }
        }
    ?>


<div>
    <form method="POST" class="form">
        <label for="phone_number">Phone number</label>
        <input type="phone_number" name="phone_number" required value=<?php echo htmlspecialchars($_POST['phone_number'] ?? '', ENT_QUOTES); ?>>
        <label for="email">Email</label>
        <input type="email" name="email" required value=<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES); ?>>
        <label for="user_name">Username</label>
        <input type="text" name="user_name" required value=<?php echo htmlspecialchars($_POST['user_name'] ?? '', ENT_QUOTES); ?>>
        <label for="password">Password</label>
        <input type="password" name="password">
        <label for="repeat_password">Repeat password</label>
        <input type="password" name="repeat_password">
        <div class="g-recaptcha" data-sitekey="6LdzsmssAAAAAAbRPRpGmIs7OQlDCGBw6-dA2eAm"></div>
        <input type="submit" name="register" value="Register">
    </form>
</div>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php endif; ?>