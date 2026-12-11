<?php

require __DIR__ . '/vendor/autoload.php';

use Aws\DynamoDb\DynamoDbClient;
use Aws\DynamoDb\Marshaler;
use Aws\S3\S3Client;

// AWS Configuration
$region = 'ap-south-1';
$tableName = 'StudentDetails';

// S3 Configuration
$s3 = new S3Client([
    'region'  => $region,
    'version' => 'latest'
]);

// DynamoDB Connection
$dynamodb = new DynamoDbClient([
    'region'  => $region,
    'version' => 'latest'
]);

$marshaler = new Marshaler();

$students = [];
$documentUrls = [];

try {

    // Retrieve all student records from DynamoDB
    $lastKey = null;

    do {

        $params = [
            'TableName' => $tableName
        ];

        if ($lastKey !== null) {
            $params['ExclusiveStartKey'] = $lastKey;
        }

        $result = $dynamodb->scan($params);

        foreach ($result['Items'] as $item) {
            $students[] = $marshaler->unmarshalItem($item);
        }

        $lastKey = $result['LastEvaluatedKey'] ?? null;

    } while ($lastKey !== null);

    // Sort students by registration date (newest first)
    usort($students, function ($a, $b) {
        return strcmp(
            $b['RegisteredAt'] ?? '',
            $a['RegisteredAt'] ?? ''
        );
    });

    // Generate temporary S3 document URLs
    foreach ($students as $student) {

        $studentID = $student['StudentID'] ?? '';
        $bucket = $student['DocumentBucket'] ?? '';
        $key = $student['DocumentKey'] ?? '';

        if ($studentID === '' || $bucket === '' || $key === '') {
            continue;
        }

        try {

            $command = $s3->getCommand('GetObject', [
                'Bucket' => $bucket,
                'Key' => $key
            ]);

            // URL valid for 15 minutes
            $request = $s3->createPresignedRequest(
                $command,
                '+15 minutes'
            );

            $documentUrls[$studentID] = (string) $request->getUri();

        } catch (Exception $e) {

            error_log(
                'S3 document error: ' . $e->getMessage()
            );

        }
    }

} catch (Exception $e) {

    error_log($e->getMessage());

    http_response_code(500);

    if (isset($_GET['format']) && $_GET['format'] === 'json') {

        header('Content-Type: application/json');

        echo json_encode([
            'error' => 'Unable to retrieve student records.'
        ]);

        exit;
    }

    exit('Unable to retrieve student records. Please check server logs.');

}

// Return JSON when the Admin Dashboard requests student records.
// The normal page request continues to render the HTML table below.
if (isset($_GET['format']) && $_GET['format'] === 'json') {
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode(
        ['items' => $students],
        JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ABC College | Registered Students</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 1400px;
            margin: auto;
        }

        .header {
            background: #172554;
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            font-size: 26px;
        }

        .header p {
            margin-bottom: 0;
            color: #cbd5e1;
            font-size: 14px;
        }

        .summary {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .summary h3 {
            margin: 0;
            color: #172554;
        }

        .table-container {
            background: white;
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #172554;
            color: white;
            font-weight: 600;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        tr:hover {
            background: #eff6ff;
        }

        .document-image {
            width: 75px;
            height: 75px;
            object-fit: cover;
            border-radius: 7px;
            border: 1px solid #cbd5e1;
            cursor: pointer;
        }

        .pdf-button {
            display: inline-block;
            padding: 9px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .pdf-button:hover {
            background: #1d4ed8;
        }

        .no-document {
            color: #94a3b8;
            font-size: 12px;
        }

        .back-button {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            background: #172554;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-weight: 600;
        }

        .back-button:hover {
            background: #1e40af;
        }

        .empty-message {
            padding: 30px;
            text-align: center;
            color: #64748b;
        }

        footer {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            margin-top: 30px;
        }

        @media (max-width: 600px) {

            body {
                padding: 15px;
            }

            .header h1 {
                font-size: 21px;
            }

        }

    </style>

</head>

<body>

<div class="container">

    <!-- Header -->
    <div class="header">

        <h1>ABC College</h1>

        <p>Registered Students Management Portal</p>

    </div>


    <!-- Student Summary -->
    <div class="summary">

        <h3>
            Total Registered Students:
            <?= count($students) ?>
        </h3>

    </div>


    <!-- Students Table -->
    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>Student ID</th>

                    <th>Name</th>

                    <th>Email</th>

                    <th>Phone</th>

                    <th>Course</th>

                    <th>Registration Date</th>

                    <th>Uploaded Document</th>

                </tr>

            </thead>

            <tbody>

                <?php if (count($students) > 0): ?>

                    <?php foreach ($students as $student): ?>

                        <?php

                        $studentID = $student['StudentID'] ?? '';

                        $documentType = $student['DocumentType'] ?? '';

                        $documentUrl = $documentUrls[$studentID] ?? '';

                        ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($studentID) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($student['Name'] ?? '') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($student['Email'] ?? '') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($student['Phone'] ?? '') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($student['Course'] ?? '') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($student['RegisteredAt'] ?? '') ?>
                            </td>

                            <td>

                                <?php if ($documentUrl !== ''): ?>

                                    <?php if (in_array($documentType, [
                                        'image/jpeg',
                                        'image/png'
                                    ], true)): ?>

                                        <a
                                            href="<?= htmlspecialchars($documentUrl) ?>"
                                            target="_blank"
                                            rel="noopener noreferrer">

                                            <img
                                                src="<?= htmlspecialchars($documentUrl) ?>"
                                                class="document-image"
                                                alt="Student Document">

                                        </a>

                                    <?php elseif ($documentType === 'application/pdf'): ?>

                                        <a
                                            href="<?= htmlspecialchars($documentUrl) ?>"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="pdf-button">

                                            View PDF

                                        </a>

                                    <?php else: ?>

                                        <span class="no-document">
                                            Unsupported document
                                        </span>

                                    <?php endif; ?>

                                <?php else: ?>

                                    <span class="no-document">
                                        No document available
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="7" class="empty-message">

                            No registered students found.

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>


    <!-- Navigation -->
    <a href="index.html" class="back-button">

        + Register New Student

    </a>


    <!-- Footer -->
    <footer>

        © 2026 ABC College. All Rights Reserved.

    </footer>

</div>

</body>

</html>
