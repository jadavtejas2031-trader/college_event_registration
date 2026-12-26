<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
</head>
<body>
    <div>
    <h2>Registration Form</h2>
    <form action="validation.php" method="post">
        <label>Student Name</label>
        <input type="text" name="student_name" placeholder="Full Name">

        <label>Email</label>
        <input type="email" name="email" placeholder="E-mail">

        <label>Phone</label>
        <input type="tel" name="phone" placeholder="Phone Number">

        <input type="submit" value="Register">
    </form>

    <hr>
    <h2>Student Search</h2>
        <form method="get" action="validation.php">
            <label>Student Name</label>
            <input type="text" name="student_name" placeholder="Full Name">
            <input type="submit" value="Search Student">
        </form>
    </div>
</body>
</html>