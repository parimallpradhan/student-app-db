<?php
declare(strict_types=1);
require __DIR__ . '/vendor/autoload.php';

use Aws\DynamoDb\DynamoDbClient;

$region = 'ap-south-1';
$tableName = 'StudentDetails';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

$studentID = trim((string)($_POST['StudentID'] ?? ''));
if ($studentID === '') {
    http_response_code(400);
    exit('Missing StudentID.');
}

try {
    $db = new DynamoDbClient(['region' => $region, 'version' => 'latest']);
    $db->deleteItem([
        'TableName' => $tableName,
        'Key' => ['StudentID' => ['S' => $studentID]],
        'ConditionExpression' => 'attribute_exists(StudentID)'
    ]);

    // This deletes the DynamoDB record only. It deliberately does not delete
    // the related S3 object because the object key/bucket policy needs review.
    header('Location: dashboard.html?status=deleted', true, 303);
    exit;
} catch (Throwable $e) {
    error_log('Delete student error: ' . $e->getMessage());
    http_response_code(500);
    exit('Unable to delete student. Check the PHP/Apache error log and IAM permissions.');
}

