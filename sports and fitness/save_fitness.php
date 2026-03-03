<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "reshop_db");


// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Retrieve form data
$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$product_name = $_POST['product_name'];
$year_bought = $_POST['year_bought'];
$description = $_POST['description'];
$price = $_POST['price'];


// File upload directory
$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}


// Handle image upload


if (!isset($_FILES['image']) || $_FILES['image']['error'] != 0) {
    die("Image upload is required.");
}








$image_path = "";
if (!empty($_FILES['image']['name'])) {
    $image_path = $target_dir . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
}




// Handle video upload (optional)
$video_path = NULL;
if (!empty($_FILES['video']['name'])) {
    $video_path = $target_dir . basename($_FILES['video']['name']);
    move_uploaded_file($_FILES['video']['tmp_name'], $video_path);
}


// Insert data into MySQL
$sql = "INSERT INTO fitness_sports (name, phone, email, product_name, year_bought, description, image_path, video_path, price)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";


$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssd", $name, $phone, $email, $product_name, $year_bought, $description, $image_path, $video_path, $price);


if ($stmt->execute()) {
    echo "<script>alert('Product listed successfully!'); window.location.href='fitness_sports.html';</script>";
} else {
    echo "Error: " . $stmt->error;
}


// Close connection
$stmt->close();
$conn->close();
?>

















New version


<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "reshop_db");




// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}




// Retrieve and sanitize form data
$name = htmlspecialchars($_POST['name'] ?? '');
$phone = htmlspecialchars($_POST['phone'] ?? '');
$email = htmlspecialchars($_POST['email'] ?? '');
$product_name = htmlspecialchars($_POST['product_name'] ?? '');
$year_bought = htmlspecialchars($_POST['year_bought'] ?? '');
$description = trim(htmlspecialchars($_POST['description'] ?? ''));
$price = htmlspecialchars($_POST['price'] ?? '');






// Validate year bought
if (!is_numeric($year_bought) || $year_bought > date('Y')) {
    die("Error: Year bought cannot be in the future.");
}


// Validate phone number
//$phone = $_POST['phone'];
if (!preg_match("/^[6-9][0-9]{9}$/", $phone)) {
    die("Invalid phone number! Please enter a 10-digit Indian phone number.");
}




// Validate phone number
//$description = trim($_POST['description']);
$wordCount = str_word_count($description);
if ($wordCount > 150) {
    die("Description too long! Limit it to 150 words.");
}


// Validate email format
$email = $_POST['email'];
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format! Please enter a valid email address.");
}






// Validate price (should be between ₹1 and ₹1 crore)
if ($price < 1 || $price > 10000000) {
    die("Invalid price! Price must be between ₹1 and ₹1 crore.");
}


// File upload directory
$target_dir = __DIR__ . "/uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}


// File size limits
$min_size = 10 * 1024; // 10KB
$max_image_size = 15 * 1024 * 1024; // 15MB
$max_video_size = 100 * 1024 * 1024; // 100MB


$image_path = "";
$video_path = NULL;


// Handle image upload
if (!empty($_FILES['image']['name'])) {
    $image_tmp = $_FILES['image']['tmp_name'];
    $image_name = basename($_FILES['image']['name']);
    $image_path = realpath($target_dir) . '/' . $image_name;
   
    $image_size = $_FILES['image']['size'];
    if ($image_size < $min_size || $image_size > $max_image_size) {
        die("Error: Image size must be between 10KB and 15MB.");
    }
   
    if (!move_uploaded_file($image_tmp, $image_path)) {
        die("Error uploading image.");
    }
}


// Handle video upload (optional)
if (!empty($_FILES['video']['name'])) {
    $video_tmp = $_FILES['video']['tmp_name'];
    $video_name = basename($_FILES['video']['name']);
    $video_path = realpath($target_dir) . '/' . $video_name;
   
    $video_size = $_FILES['video']['size'];
    if ($video_size < $min_size || $video_size > $max_video_size) {
        die("Error: Video size must be between 10KB and 100MB.");
    }
   
    if (!move_uploaded_file($video_tmp, $video_path)) {
        die("Error uploading video.");
    }
}


// Insert data into MySQL
$sql = "INSERT INTO fitness_sports (name, phone, email, product_name, year_bought, description, image_path, video_path, price)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";




$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssd", $name, $phone, $email, $product_name, $year_bought, $description, $image_path, $video_path, $price);




if ($stmt->execute()) {
    echo "<script>alert('Product listed successfully!'); window.location.href='fitness_sports.html';</script>";
} else {
    echo "Error: " . $stmt->error;
}




// Close connection
$stmt->close();
$conn->close();
?>

