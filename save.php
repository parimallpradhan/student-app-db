
<?php

require __DIR__ . '/vendor/autoload.php';

use Aws\DynamoDb\DynamoDbClient;
use Aws\DynamoDb\Marshaler;
use Aws\S3\S3Client;
use Aws\Exception\AwsException;

// --------------------------------------------------
// 1. AWS CONFIGURATION
// --------------------------------------------------

$region = 'ap-south-1';
$bucketName = 'abc-college-student-documents';
$tableName = 'StudentDetails';

// If your DynamoDB table has ONLY StudentID as its
// partition key, keep these values as null.
//
// If your table has a sort key, enter its EXACT name
// and a value below. Example:
// $sortKeyName = 'RegistrationID';
// $sortKeyValue = 'REG-' . bin2hex(random_bytes(4));

$sortKeyName = null;
$sortKeyValue = null;


// --------------------------------------------------
// 2. GET STUDENT FORM DATA
// --------------------------------------------------

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$course = trim($_POST['course'] ?? '');


// --------------------------------------------------
// 3. VALIDATE STUDENT DETAILS
// --------------------------------------------------

if (
    $name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $phone === '' ||
    $course === ''
) {
    http_response_code(400);
    exit("Please enter valid student details.");
}


// --------------------------------------------------
// 4. VALIDATE DOCUMENT UPLOAD
// --------------------------------------------------

if (!isset($_FILES['document'])) {
    http_response_code(400);
    exit("Document field is missing. Please select a document.");
}

$file = $_FILES['document'];

// Check PHP upload errors
if ($file['error'] !== UPLOAD_ERR_OK) {

    $uploadErrors = [
        UPLOAD_ERR_INI_SIZE =>
            "File exceeds the server's upload_max_filesize limit.",

        UPLOAD_ERR_FORM_SIZE =>
            "File exceeds the form's maximum upload size.",

        UPLOAD_ERR_PARTIAL =>
            "Document was only partially uploaded. Please try again.",

        UPLOAD_ERR_NO_FILE =>
            "Please select a student document.",

        UPLOAD_ERR_NO_TMP_DIR =>
            "Server temporary upload directory is missing.",

        UPLOAD_ERR_CANT_WRITE =>
            "Server could not write the uploaded document.",

        UPLOAD_ERR_EXTENSION =>
            "A PHP extension stopped the file upload."
    ];

    $message = $uploadErrors[$file['error']]
        ?? "Unknown document upload error.";

    error_log("Student document upload error: " . $message);

    http_response_code(400);
    exit($message);
}


// Check uploaded file
if (
    empty($file['tmp_name']) ||
    !is_uploaded_file($file['tmp_name'])
) {
    http_response_code(400);
    exit("Invalid document upload.");
}


// Maximum file size: 5 MB
$maxFileSize = 5 * 1024 * 1024;

if ($file['size'] <= 0 || $file['size'] > $maxFileSize) {
    http_response_code(400);
    exit("Document must be greater than 0 bytes and must not exceed 5 MB.");
}


// --------------------------------------------------
// 5. VALIDATE ACTUAL DOCUMENT TYPE
// --------------------------------------------------

if (!class_exists('finfo')) {
    http_response_code(500);
    exit("PHP Fileinfo extension is not installed.");
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($file['tmp_name']);

$allowedTypes = [
    'application/pdf' => 'pdf',
    'image/jpeg'      => 'jpg',
    'image/png'       => 'png'
];

if (!isset($allowedTypes[$mimeType])) {
    http_response_code(400);
    exit("Only PDF, JPG and PNG documents are allowed.");
}


// --------------------------------------------------
// 6. GENERATE STUDENT ID AND S3 FILE KEY
// --------------------------------------------------

$studentID = 'STU-' . bin2hex(random_bytes(4));

$extension = $allowedTypes[$mimeType];

$s3Key = 'students/' .
         $studentID . '/' .
         bin2hex(random_bytes(8)) . '.' .
         $extension;


// Track successful S3 upload
$s3Uploaded = false;


// --------------------------------------------------
// 7. CONNECT TO AWS AND PROCESS REGISTRATION
// --------------------------------------------------

try {

    // Connect to Amazon S3
    $s3 = new S3Client([
        'region'  => $region,
        'version' => 'latest'
    ]);

    // Connect to Amazon DynamoDB
    $dynamodb = new DynamoDbClient([
        'region'  => $region,
        'version' => 'latest'
    ]);


    // --------------------------------------------------
    // 8. UPLOAD DOCUMENT TO AMAZON S3
    // --------------------------------------------------

    $s3->putObject([
        'Bucket' => $bucketName,
        'Key' => $s3Key,
        'SourceFile' => $file['tmp_name'],
        'ContentType' => $mimeType,
        'ServerSideEncryption' => 'AES256'
    ]);

    $s3Uploaded = true;


    // --------------------------------------------------
    // 9. PREPARE DYNAMODB ITEM
    // --------------------------------------------------

    $item = [
        'StudentID' => $studentID,
        'Name' => $name,
        'Email' => $email,
        'Phone' => $phone,
        'Course' => $course,

        // S3 document information
        'DocumentBucket' => $bucketName,
        'DocumentKey' => $s3Key,
        'DocumentType' => $mimeType,
        'DocumentName' => basename($file['name']),

        // Registration date and time
        'RegisteredAt' => date('Y-m-d H:i:s')
    ];


    // Add sort key if your DynamoDB table has one
    if ($sortKeyName !== null && $sortKeyName !== '') {

        if ($sortKeyValue === null || $sortKeyValue === '') {
            throw new Exception("Sort key value is not configured.");
        }

        $item[$sortKeyName] = $sortKeyValue;
    }


    // --------------------------------------------------
    // 10. SAVE STUDENT DETAILS IN DYNAMODB
    // --------------------------------------------------

    $marshaler = new Marshaler();

    $dynamodb->putItem([
        'TableName' => $tableName,
        'Item' => $marshaler->marshalItem($item)
    ]);


    // --------------------------------------------------
    // 11. REGISTRATION SUCCESSFUL
    // --------------------------------------------------

    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Registration Successful</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f1f5f9;
                padding: 30px;
            }

            .success-box {
                max-width: 550px;
                margin: 40px auto;
                background: white;
                padding: 30px;
                border-radius: 12px;
                box-shadow: 0 3px 15px rgba(0,0,0,0.08);
            }

            h2 { color: #16a36a; }

            p { line-height: 1.7; }

            a {
                display: inline-block;
                margin: 10px 8px 0 0;
                padding: 11px 16px;
                background: #1689e8;
                color: white;
                text-decoration: none;
                border-radius: 6px;
            }
        </style>
    </head>
    <body>

    <div class="success-box">

        <h2>Registration Successful!</h2>

        <p>Student details saved successfully in DynamoDB.</p>

        <p><strong>Student ID:</strong> ' .
            htmlspecialchars($studentID, ENT_QUOTES, 'UTF-8') .
        '</p>

        <p><strong>Student Name:</strong> ' .
            htmlspecialchars($name, ENT_QUOTES, 'UTF-8') .
        '</p>

        <p><strong>Course:</strong> ' .
            htmlspecialchars($course, ENT_QUOTES, 'UTF-8') .
        '</p>

        <p>Student document uploaded successfully to Amazon S3.</p>

        <a href="index.html">Register Another Student</a>

        <a href="students.php">View Students</a>

    </div>

    </body>
    </html>';


} catch (Throwable $e) {


    // --------------------------------------------------
    // 12. CLEAN UP S3 IF DYNAMODB SAVE FAILS
    // --------------------------------------------------

    if ($s3Uploaded) {

        try {

            $s3->deleteObject([
                'Bucket' => $bucketName,
                'Key' => $s3Key
            ]);

        } catch (Throwable $cleanupError) {

            error_log(
                "S3 cleanup failed: " .
                $cleanupError->getMessage()
            );
        }
    }


    // Log detailed error for administrator
    error_log(
        "Student registration failed: " .
        $e->getMessage()
    );

    http_response_code(500);

    echo "Something went wrong while processing registration. ";
    echo "Please check the Apache error log.";

}

?>

