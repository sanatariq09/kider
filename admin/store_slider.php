<?php
include __DIR__ . '/config/dbc.php'; // ✅ corrected path

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title      = $_POST['title'] ?? '';
    $subtitle   = $_POST['subtitle'] ?? '';
    $btn_text1  = $_POST['btn_text1'] ?? '';
    $btn_link1  = $_POST['btn_link1'] ?? '';
    $btn_text2  = $_POST['btn_text2'] ?? '';
    $btn_link2  = $_POST['btn_link2'] ?? '';

    // Image upload
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $imageName = time() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $image = $imageName;
        } else {
            echo "<script>alert('Image upload failed!'); window.history.back();</script>";
            exit;
        }
    } else {
        echo "<script>alert('Please select an image!'); window.history.back();</script>";
        exit;
    }

    // Save to DB
    $stmt = $conn->prepare("INSERT INTO sliders 
        (title, subtitle, image, btn_text1, btn_link1, btn_text2, btn_link2)
        VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $title, $subtitle, $image, $btn_text1, $btn_link1, $btn_text2, $btn_link2);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Slider added successfully!'); window.location='slider.php';</script>";
    } else {
        echo "<script>alert('❌ Error: " . $stmt->error . "'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
