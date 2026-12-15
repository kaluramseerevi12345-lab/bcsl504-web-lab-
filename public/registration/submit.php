<?php
function field($key) {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}
function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$name = field('name');
$email = field('email');
$phone = field('phone');
$course = field('course');
$city = field('city');
$courses = ['Web Development', 'Python Programming', 'Data Science'];
$valid = $_SERVER['REQUEST_METHOD'] === 'POST' && $name !== '' &&
    strlen($name) <= 80 && filter_var($email, FILTER_VALIDATE_EMAIL) &&
    strlen($email) <= 120 && preg_match('/^[0-9]{10}$/D', $phone) &&
    in_array($course, $courses, true) && $city !== '' && strlen($city) <= 80;
if (!$valid) {
    http_response_code(400);
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Application Result</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <nav>
            <strong>Student Registration Portal</strong>
        </nav>
        <main>
            <?php if ($valid): ?>
                <h1>Application Details</h1>
                <p class="success">Registration successful! Your details are displayed below.</p>
                <table>
                    <?php foreach (['Name'=>$name, 'Email'=>$email, 'Mobile'=>$phone,
                        'Course'=>$course, 'City'=>$city] as $label => $value): ?>
                        <tr>
                            <th><?= safe($label) ?></th>
                            <td><?= safe($value) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <button type="button" onclick="window.print()">Print application</button>
            <?php else: ?>
                <h1>Invalid application</h1>
                <p class="error">Please enter valid values in all the required fields.</p>
            <?php endif; ?>
            <a class="btn" href="index.html">Back to registration</a>
        </main>
    </body>
</html>
