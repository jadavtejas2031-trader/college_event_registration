
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $theme = $_POST['theme'] ?? 'light';
// Validate the theme value to ensure it's either 'light' or 'dark'
    if ($theme == 'light' || $theme == 'dark') {

        setcookie("theme", $theme, time() + 3600, "/");
    }
}
// Redirect back to the session_cookie.php page after setting the cookie
header("Location: session_cookie.php");
// Exit to ensure no further code is executed after the redirect
exit;

?>
