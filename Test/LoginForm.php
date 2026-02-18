<?php if (isset($_COOKIE["user_id"])): ?>
    <?php
        header("Location: /");
        exit(); 
    ?>
<?php else: ?>
    <?php
        require_once "Captcha.php";

        if (isset($_POST['enter']) && checkCaptcha()) {
            require_once "Database.php";
            require_once "Logger.php";

            $connection = getDatabase();

            $query =  "SELECT id 
                    FROM Users 
                    WHERE (phone_number = ? OR email = ?) 
                        AND password = ?
                    LIMIT 1";
            
            $stmt = $connection->prepare($query);

            $stmt->bind_param("sss", $_POST['login'], $_POST['login'], $_POST['password']);
            $stmt->execute();
            
            $result = $stmt->get_result();
            
            if ($result->num_rows == 0) {
                alertError("Incorrect login or password");
            }
            else {
                $row = $result->fetch_assoc();

                $expiration_time = time() + (86400 * 365);

                setcookie("user_id", $row['id'], $expiration_time, "/");

                header("Location: /");
            }
        }
    ?>
<div>
    <form method="POST" class="form">
        <label for="tel">Phone or email</label>
        <input type="text" name="login" required value=<?php echo htmlspecialchars($_POST['login'] ?? '', ENT_QUOTES); ?>>
        <label for="password">password</label>
        <input type="password" name="password">
        <div class="g-recaptcha" data-sitekey="6LdzsmssAAAAAAbRPRpGmIs7OQlDCGBw6-dA2eAm"></div>
        <input type="submit" name="enter" value="login">
    </form>
</div>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php endif; ?>