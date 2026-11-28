<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';

$name = '';
$email = '';
$message = '';

$errors = [
    'name' => '',
    'email' => '',
    'message' => '',
];

$hasError = false; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = isset($_POST['name']) ? (string)$_POST['name'] : '';
  $email = isset($_POST['email']) ? (string)$_POST['email'] : '';
  $message = isset($_POST['message']) ? (string)$_POST['message'] : '';

  if (!validate_required($name)) {
    $errors['name'] = 'Name is required.';
    $hasError = true;
  }

  elseif (!validate_length($name, 2, 60)){
    $errors['name'] = 'Invalid name: must be between 2 and 60 characters.';
    $hasError = true;
  }

  if (!validate_email($email)) {
    $errors['email'] = 'Invalid email address.';
    $hasError = true;
  }

  if (!validate_required($message)) {
    $errors['message'] = 'Message is required.';
    $hasError = true;
  }

  elseif (!validate_length($message, 10, 1000)) {
    $errors['message'] = 'Invalid message: must be between 10 and 1000 characters.'; 
    $hasError = true;
  }

  if (!$hasError) {
    header('Location: success.php', true, 303);
    exit;
  }

  http_response_code(200);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  
  <form method="post" action="index.php">
    <label>Name <input type="text" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"></label>
    <?php if ($errors['name'] !== ''): ?>
      <span><?php echo htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8'); ?></span>
    <?php endif; ?>
    <br>

    <label>Email <input type="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"></label>
    <?php if ($errors['email'] !== ''): ?>
      <span><?php echo htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8'); ?></span>
    <?php endif; ?>
    <br>

    <label>Message <textarea name="message"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea></label>
    <?php if ($errors['message'] !== ''): ?>
      <span><?php echo htmlspecialchars($errors['message'], ENT_QUOTES, 'UTF-8'); ?></span>
    <?php endif; ?>
    <br>

    <button type="submit">Send</button>
  </form>

</body>
</html>
