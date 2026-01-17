<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Field in Table</title>
    <style>
        .password-field {
            -webkit-text-security: disc;
        }
    </style>
</head>
<body>
<table border="1">
    <tr>
        <th>Username</th>
        <th>Password</th>
    </tr>
    <tr>
        <td>user1</td>
        <td class="password-field">secret123</td> <!-- This will be masked -->
    </tr>
    <tr>
        <td>user2</td>
        <td class="password-field">anotherpass</td> <!-- This will be masked -->
    </tr>
</table>
</body>
</html>
