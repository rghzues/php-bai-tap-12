<?php
$errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') { 
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    

    if (empty($fullname) || strlen($fullname) < 5) {
        $errors[] = "Full Name must not be empty and at least 5 characters.";
    }
   
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    
 
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $file = $_FILES['profile_pic'];
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        
        if (!in_array(strtolower($ext), $allowed)) {
            $errors[] = "Only JPG, JPEG, PNG allowed.";
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = "File size must be ≤ 2MB.";
        }
        
        if (empty($errors)) { 
            if (!is_dir('uploads')) mkdir('uploads');
            $new_name = time() . "_" . basename($file['name']); 
            move_uploaded_file($file['tmp_name'], "uploads/" . $new_name);
            echo "Success! File uploaded: " . $new_name; 
        }
    } else {
        $errors[] = "Profile picture must be uploaded.";
    }
}
?>

<?php foreach($errors as $err) echo "<p style='color:red'>$err</p>"; ?>

<form method="POST" enctype="multipart/form-data">
    Full Name: <input type="text" name="fullname"><br> Email: <input type="email" name="email"><br> Profile Picture: <input type="file" name="profile_pic"><br> <button type="submit">Upload Profile</button> </form>