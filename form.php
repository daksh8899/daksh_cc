<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $msg   = $_POST['message'];

    // Prepared statement for safety
    $stmt = $conn->prepare("INSERT INTO users (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $msg);

    if ($stmt->execute()) {
        echo "<script>
                alert('✅ Form submitted successfully!');
                window.location.href = 'index.html';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('❌ Error submitting form. Please try again.');
                window.history.back();
              </script>";
    }
    $stmt->close();
}

$conn->close();
?>
