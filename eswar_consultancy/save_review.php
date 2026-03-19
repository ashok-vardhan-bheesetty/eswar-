<?php
// 1. Database Connection
// Localhost badulu InfinityFree details pettu
// Localhost lo testing kosam idhi pettu
$conn = mysqli_connect("localhost", "root", "", "eswar_sai_db");

// Live lo upload chesetappudu mathram nuvvu rasi InfinityFree details pettu


// Example (ila untundi):
// $conn = mysqli_connect("sql202.infinityfree.com", "if0_41425939", "NeePassword", "if0_41425939_eswar_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $source = $_POST['source'];
    $rating = $_POST['rating'];
    $review_text = mysqli_real_escape_string($conn, $_POST['review_text']);

    // 2. Image Handling Logic
    $target_dir = "assets/img/testimonials/";
    
    // File name ki time() add chesthunnam, so same name unna photos overwrite avvavu
    $file_name = time() . "_" . basename($_FILES["profile_img"]["name"]);
    $target_file = $target_dir . $file_name;

    // Folder lekapothe create chesthadu
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // 3. Move File & Update Database
    if (move_uploaded_file($_FILES["profile_img"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO reviews (name, source, rating, review_text, profile_img) 
                VALUES ('$name', '$source', '$rating', '$review_text', '$target_file')";
        
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Success! Nee review live aipoyindi.'); window.location.href='index.php';</script>";
        } else {
            echo "Database Error: " . mysqli_error($conn);
        }
    } else {
        echo "Error: Photo upload avvaledu. Check folder permissions.";
    }
}
mysqli_close($conn);
?>