<?php
function checkCaptcha() {
    if (isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])) {
        // Your secret key
        $secret = '6LdzsmssAAAAAApZC1I2Rz8--CP4id_n8ChXconD';
        // Get user's response
        $response_key = $_POST['g-recaptcha-response'];
        // Get user's IP address (optional but recommended)
        $user_ip = $_SERVER['REMOTE_ADDR'];

        // Google reCAPTCHA verification URL
        $url = 'https://www.google.com/recaptcha/api/siteverify';

        // Build the verification request
        $post_data = http_build_query([
            'secret' => $secret,
            'response' => $response_key,
            'remoteip' => $user_ip
        ]);

        // Send the POST request to Google for verification
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
        $data = curl_exec($ch);
        curl_close($ch);

        // Decode the JSON response from Google
        $result = json_decode($data);

        if ($result->success) {
            $captchaPassed = true;
        } else {
            $captchaPassed = false;

            echo "<script>alert('Error: CAPTCHA verification failed. Please try again.');</script>";
        }

        return $captchaPassed;
    }
    else {
        $captchaPassed = false;

        echo "<script>alert('Error: CAPTCHA verification failed.');</script>";

        return $captchaPassed;
    }
}
?>