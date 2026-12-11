<?php
declare(strict_types=1);
require __DIR__ . '/vendor/autoload.php';

use Aws\DynamoDb\DynamoDbClient;
use Aws\DynamoDb\Marshaler;

$region = 'ap-south-1';
$tableName = 'StudentDetails';

function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

try {
    $studentID = trim((string)($_GET['StudentID'] ?? ''));
    if ($studentID === '') {
        http_response_code(400);
        exit('Missing StudentID.');
    }

    $db = new DynamoDbClient(['region' => $region, 'version' => 'latest']);
    $marshaler = new Marshaler();

    $result = $db->getItem([
        'TableName' => $tableName,
        'Key' => ['StudentID' => ['S' => $studentID]],
        'ConsistentRead' => true
    ]);

    if (empty($result['Item'])) {
        http_response_code(404);
        exit('Student record not found. <a href="dashboard.html">Return to dashboard</a>');
    }

    $student = $marshaler->unmarshalItem($result['Item']);
} catch (Throwable $e) {
    error_log('Edit student error: ' . $e->getMessage());
    http_response_code(500);
    exit('Unable to load student record. Check the PHP/Apache error log.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Student</title>
<style>
*{box-sizing:border-box}body{font-family:Arial,sans-serif;background:#f1f5f9;color:#334155;margin:0;padding:25px}
.card{max-width:620px;margin:25px auto;background:#fff;padding:28px;border-radius:12px;box-shadow:0 5px 20px #0f172a12}
h1{color:#172554;font-size:23px;margin-bottom:8px}.sub{color:#64748b;font-size:13px;margin-bottom:22px}
label{display:block;font-size:13px;font-weight:600;margin:15px 0 7px}
input,select{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:6px;font-size:14px}
input[readonly]{background:#f8fafc;color:#64748b}.actions{display:flex;gap:10px;justify-content:flex-end;margin-top:24px}
button,a{padding:11px 16px;border:0;border-radius:6px;text-decoration:none;font-size:14px;cursor:pointer}
button{background:#1689e8;color:white}a{background:#64748b;color:white}
</style>
</head>
<body>
<div class="card">
<h1>Edit Student Details</h1><p class="sub">Update the student's information and save your changes.</p>
<form method="POST" action="update.php">
<label for="StudentID">Student ID</label>
<input id="StudentID" name="StudentID" value="<?=h($student['StudentID'] ?? $studentID)?>" readonly>
<label for="Name">Student Name</label>
<input id="Name" name="Name" maxlength="100" required value="<?=h($student['Name'] ?? '')?>">
<label for="Email">Email Address</label>
<input id="Email" name="Email" type="email" maxlength="254" required value="<?=h($student['Email'] ?? '')?>">
<label for="Phone">Mobile Number</label>
<input id="Phone" name="Phone" type="tel" pattern="[0-9]{10}" maxlength="10" required value="<?=h($student['Phone'] ?? '')?>">
<label for="Course">Course</label>
<select id="Course" name="Course" required>
<?php foreach (['AWS Cloud Computing','Python','Java','DevOps'] as $course): ?>
<option value="<?=h($course)?>" <?=((string)($student['Course'] ?? '') === $course) ? 'selected' : ''?>><?=h($course)?></option>
<?php endforeach; ?>
<?php if (!in_array((string)($student['Course'] ?? ''), ['AWS Cloud Computing','Python','Java','DevOps'], true)): ?>
<option selected value="<?=h($student['Course'] ?? '')?>"><?=h($student['Course'] ?? '')?></option>
<?php endif; ?>
</select>
<div class="actions"><a href="dashboard.html">Cancel</a><button type="submit">Save Changes</button></div>
</form>
</div>
</body>
</html>

