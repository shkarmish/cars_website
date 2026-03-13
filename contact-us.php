<?php include 'header.php'; ?>

<?php
// Initialize variables
$name = $email = $message = '';
$error = '';
$success = '';

// Form submit check
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    // --- VALIDATIONS ---

    // Name: required, letters & spaces only
    if(empty($name) || !preg_match("/^[A-Za-z\s]+$/", $name)){
        $error = "Invalid Name: Only letters and spaces allowed.";
    }
    // Email: required, valid format
    elseif(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Invalid Email Address.";
    }
    // Message: required, max 500 chars
    elseif(empty($message) || strlen($message) > 500){
        $error = "Message is required and cannot exceed 500 characters.";
    }

    // --- DATABASE CHECK ---
    if($error == ''){
        include 'includes/db.php';

        // Check duplicate
        $stmt = $conn->prepare("SELECT id FROM contacts WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows > 0){
            $error = "This Email already exists!";
        } else {
            // Insert new message
            $stmt_insert = $conn->prepare("INSERT INTO contacts(name,email,message) VALUES(?,?,?)");
            $stmt_insert->bind_param("sss", $name, $email, $message);
            if($stmt_insert->execute()){
                $success = "Your message has been sent successfully!";
                // Clear form
                $name = $email = $message = '';
            } else {
                $error = "Error submitting message. Try again.";
            }
            $stmt_insert->close();
        }
        $stmt->close();
        $conn->close();
    }
}
?>

<div class="container form">

<h1>Contact Us</h1>

<!-- Alerts -->
<?php if($error != ''): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<?php if($success != ''): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<form id="contactForm" method="POST" action="">
    <input type="text" name="name" id="name" placeholder="Name" value="<?php echo htmlspecialchars($name); ?>" required maxlength="50">
    <input type="email" name="email" id="email" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>" required maxlength="100">
    <textarea name="message" id="message" placeholder="Message" required maxlength="500"><?php echo htmlspecialchars($message); ?></textarea>
    <button type="submit">Send</button>
</form>

</div>

<?php include 'footer.php'; ?>