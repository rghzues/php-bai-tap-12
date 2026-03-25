<?php
$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    

    if (strlen($fullname) < 6) {
        $errors[] = "Full Name must be at least 6 characters.";
    }
    

    if (!preg_match("/^(09|08|03|07)\d{8}$/", $phone)) {
        $errors[] = "Invalid Vietnamese phone format (10 digits, starts with 09, 08, 03, or 07).";
    }
    

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $file = $_FILES['profile_pic'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];
        
        if (!in_array($ext, $allowed)) {
            $errors[] = "Only JPG, JPEG, and PNG files are allowed.";
        }
        if ($file['size'] > 3 * 1024 * 1024) {
            $errors[] = "File size must be 3MB or less.";
        }
        
        
        if (empty($errors)) {
            if (!is_dir('profiles')) mkdir('profiles');
            $new_filename = time() . "_" . preg_replace("/[^a-zA-Z0-0]/", "", $fullname) . "." . $ext;
            move_uploaded_file($file['tmp_name'], "profiles/" . $new_filename);
            $success = $new_filename;
        }
    } else {
        $errors[] = "Please upload a profile picture.";
    }
}
?>

<?php foreach($errors as $err) echo "<p style='color:red'>$err</p>"; ?>

<?php if ($success): ?>
    <div style="color: green; border: 1px solid green; padding: 10px;">
        Profile submitted successfully!<br>
        Full Name: <?= htmlspecialchars($fullname) ?><br>
        Phone: <?= htmlspecialchars($phone) ?><br>
        File: <?= $success ?><br>
        <img src="profiles/<?= $success ?>" width="200">
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    Full Name: <input type="text" name="fullname" value="<?= $fullname ?? '' ?>"><br>
    Phone Number: <input type="text" name="phone" value="<?= $phone ?? '' ?>"><br>
    Profile Picture: <input type="file" name="profile_pic"><br>
    <button type="submit">Submit Profile</button>
</form>