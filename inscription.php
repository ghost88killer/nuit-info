<?php
// --- SIGN UP LOGIC ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. CONNECT TO DATABASE
    $conn = new mysqli("localhost", "root", "", "testdb");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // 2. GET FORM DATA
    $username = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $prenom= trim($_POST['prenom']);

    // 3. VALIDATION
    if (empty($username) || empty($email) || empty($password) || empty($prenom)) {
        $error = "tous les champs sont obligatoires.";
    } else {
        // 4. HASH PASSWORD
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 5. INSERT USER INTO DATABASE
        $stmt = $conn->prepare("INSERT INTO users (username, email,password,prenom) VALUES (?, ?, ?,?)");
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        if ($stmt->execute()) {
            $success = "Account created successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }

        $stmt->close();
    }

    $conn->close();
}