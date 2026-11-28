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

// TODO: implement the form handling here.
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function post_value(string $key): string
{
    return (isset($_POST[$key]) && is_string($_POST[$key])) ? trim($_POST[$key]) : '';
}

$name = '';
$email = '';
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = post_value('name');
    $email = post_value('email');
    $message = post_value('message');

    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }
    if (empty($errors)) {
        header('Location: success.php', true, 303);
        exit();
    }
}

$success = isset($_GET['success']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <!-- TODO: render the form, inline errors, and repopulated values -->
  <?php if ($success) { ?>
    <p>Thank you! Your message has been sent.</p>
  <?php } ?>
  <form method="post" action="index.php">
    <label>Name <input type="text" name="name" value="<?php echo e($name); ?>"></label>

    <?php if (isset($errors['name'])) { ?>
      <div class="error"><?php echo e($errors['name']); ?></div>
    <?php } ?>

    <br>

    <label>Email <input type="email" name="email" value="<?php echo e($email); ?>"></label>

    <?php if (isset($errors['email'])) { ?>
      <div class="error"><?php echo e($errors['email']); ?></div>
    <?php } ?>
    
    <br>
    <label>Message <textarea name="message"><?php echo e($message); ?></textarea></label>

    <?php if (isset($errors['message'])) { ?>
      <div class="error"><?php echo e($errors['message']); ?></div>
    <?php } ?>

    <br>

    <button type="submit">Send</button>
  </form>
</body>
</html>
