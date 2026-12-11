<?php
declare(strict_types=1);
require __DIR__ . '/vendor/autoload.php';

use Aws\DynamoDb\DynamoDbClient;

$region = 'ap-south-1';
$tableName = 'StudentDetails';

function failRequest(string $message, int $status = 400): void {
    http_response_code($status);
    exit($message . ' <a href="javascript:history.back()">Go back</a>');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

$studentID = trim((string)($_POST['StudentID'] ?? ''));
$name = trim((string)($_POST['Name'] ?? ''));
$email = trim((string)($_POST['Email'] ?? ''));
$phone = trim((string)($_POST['Phone'] ?? ''));
$course = trim((string)($_POST['Course'] ?? ''));

if ($studentID === '' || $name === '' || $email === '' || $phone === '' || $course === '') {
    failRequest('All fields are required.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    failRequest('Please enter a valid email address.');
}
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    failRequest('Phone number must contain exactly 10 digits.');
}
if (strlen($name) > 100 || strlen($email) > 254) {
    failRequest('One or more fields are too long.');
}

try {
    $db = new DynamoDbClient(['region' => $region, 'version' => 'latest']);
    $db->updateItem([
        'TableName' => $tableName,
        'Key' => ['StudentID' => ['S' => $studentID]],
        'UpdateExpression' => 'SET #n = :name, #e = :email, #p = :phone, #c = :course',
        'ExpressionAttributeNames' => [
            '#n' => 'Name',
            '#e' => 'Email',
            '#p' => 'Phone',
            '#c' => 'Course'
        ],
        'ExpressionAttributeValues' => [
            ':name' => ['S' => $name],
            ':email' => ['S' => $email],
            ':phone' => ['S' => $phone],
            ':course' => ['S' => $course]
        ],
        'ConditionExpression' => 'attribute_exists(StudentID)'
    ]);

    header('Location: dashboard.html?status=updated', true, 303);
    exit;
} catch (Throwable $e) {
    error_log('Update student error: ' . $e->getMessage());
    http_response_code(500);
    exit('Unable to update student. Check the PHP/Apache error log and IAM permissions.');
}

