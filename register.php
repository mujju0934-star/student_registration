<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$fullName = trim($_POST['fullName'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$dob      = trim($_POST['dob'] ?? '');
$gender   = trim($_POST['gender'] ?? '');
$course   = trim($_POST['course'] ?? '');
$address  = trim($_POST['address'] ?? '');

$errors = [];
if ($fullName === '') {
    $errors[] = 'Full Name is required.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid Email Address is required.';
}
if ($phone === '') {
    $errors[] = 'Phone Number is required.';
}
if ($dob === '') {
    $errors[] = 'Date of Birth is required.';
}
if ($gender === '') {
    $errors[] = 'Gender is required.';
}
if ($course === '') {
    $errors[] = 'Course / Department is required.';
}

$regId = 'STU-' . date('Y') . '-' . random_int(1000, 9999);
$submittedAt = date('Y-m-d H:i:s');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registration Details</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <main class="container">
    <section class="card">
      <?php if (!empty($errors)): ?>
        <header class="card-header">
          <div class="badge badge-error">Submission Error</div>
          <h1>Please Fix the Following</h1>
          <p>Some required details were missing or invalid.</p>
        </header>

        <ul class="error-list">
          <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
          <?php endforeach; ?>
        </ul>

        <div class="actions">
          <a href="index.html" class="btn btn-primary btn-link">Back to Form</a>
        </div>
      <?php else: ?>
        <header class="card-header">
          <div class="badge">Registration Submitted</div>
          <h1>Student Details</h1>
          <p>Your registration has been recorded with the details below.</p>
        </header>

        <dl class="details-list">
          <div class="detail-row">
            <dt>Registration ID</dt>
            <dd><?= e($regId) ?></dd>
          </div>
          <div class="detail-row">
            <dt>Full Name</dt>
            <dd><?= e($fullName) ?></dd>
          </div>
          <div class="detail-row">
            <dt>Email Address</dt>
            <dd><?= e($email) ?></dd>
          </div>
          <div class="detail-row">
            <dt>Phone Number</dt>
            <dd><?= e($phone) ?></dd>
          </div>
          <div class="detail-row">
            <dt>Date of Birth</dt>
            <dd><?= e($dob) ?></dd>
          </div>
          <div class="detail-row">
            <dt>Gender</dt>
            <dd><?= e($gender) ?></dd>
          </div>
          <div class="detail-row">
            <dt>Course / Department</dt>
            <dd><?= e($course) ?></dd>
          </div>
          <div class="detail-row">
            <dt>Address</dt>
            <dd><?= $address !== '' ? nl2br(e($address)) : 'Not provided' ?></dd>
          </div>
          <div class="detail-row">
            <dt>Submitted At</dt>
            <dd><?= e($submittedAt) ?></dd>
          </div>
        </dl>

        <div class="actions">
          <a href="index.html" class="btn btn-primary btn-link">Submit Another Form</a>
        </div>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>