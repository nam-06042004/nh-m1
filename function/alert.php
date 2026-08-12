<?php
    function jsAlert($message, $script = '') {
        $message = addslashes($message);
        echo "<script>
                alert('$message');
                $script
            </script>";
    }

    function alertAndBack($message) {
        jsAlert($message, 'history.back();');
    }

    function alertAndRedirect($message, $url) {
        jsAlert($message, "window.location.href = '$url';");
    }
?>
