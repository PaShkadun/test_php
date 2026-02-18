<?php
    function logError($message) {
        echo "<script type='text/javascript'>console.error(`$message`);</script>";
    }

    function alertError($message) {
        logError($message);

        echo "<script type='text/javascript'>alert(`$message`);</script>";
    }

    function logInfo($message) {
        echo "<script type='text/javascript'>console.log(`$message`);</script>";
    }

    function alertInfo($message) {
        logInfo($message);

        echo "<script type='text/javascript'>alert(`$message`);</script>";
    }
?>