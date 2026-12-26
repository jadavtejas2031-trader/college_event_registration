
<?php
// Start the session
// Check if the form is submitted
// If submitted, store the username in the session

session_start();
// Set the default theme to light if the cookie is not set
// ?? means if the cookie is not set, use 'light' as the default value
$theme = $_COOKIE['theme'] ?? 'light';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['username'];

    if ($name != "") {
        $_SESSION['username'] = $name;
    }
}
?>

<html>
<head>
    <title>Session and Cookie</title>
</head>

<!--Set the background and text color based on the theme cookie-->
<!-- If the theme is dark, set background to black and text to white, otherwise set background to white and text to black -->
 <!-- Set the text color based on the theme cookie -->
<body>

<?php
    if ($theme == "dark") {
        $bgcolor = "black";
        $textcolor = "white";
    }
     else {
        $bgcolor = "white";
        $textcolor = "black";
    }
?>

<body bgcolor="<?php echo $bgcolor; ?>"
      text="<?php echo $textcolor; ?>">

<header>
<h1>Event Registration</h1>
</header>
<hr>


<a href="session_cookie.php">Home</a><br>
<a href="theme.php">Theme</a><br>

<hr>

<h2>Session Example</h2>

<form method="POST">
    Enter Your Name:
    <input type="text" name="username" required>
    <input type="submit" value="Submit">
</form>

<?php
if (isset($_SESSION['username'])) {
    echo "<h3>Welcome " .
    htmlspecialchars($_SESSION['username']) . "</h3>";
}
?>

<h2>Cookie Example</h2>

<form action="theme.php" method="POST">
    <select name="theme">
        <option value="light">Light Theme</option>
        <option value="dark">Dark Theme</option>
    </select>

    <input type="submit" value="Change Theme">
</form>

<footer>
<hr>
<h3>Thank You for Visiting!</h3>
<p>Copyright 2026 Event Registration Portal</p>
</footer>
</body>
</html>
