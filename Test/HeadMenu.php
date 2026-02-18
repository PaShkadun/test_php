<?php if (!isset($_COOKIE["user_id"])): ?>
    <div class="header">
        <li>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
         </li>
    </div>
<?php else: ?>
    <div class="header">
        <li>
            <a href="Logout.php">Logout</a>
            <a href="Profile.php">Profile</a>
        </li>
    </div>
<?php endif; ?>