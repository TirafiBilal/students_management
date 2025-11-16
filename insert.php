<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = "root";
    $password = "";
    try {
        $db = new PDO("mysql:host=127.0.0.1;dbname=bilal;", $username, $password);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        exit;
    }


    $code = htmlspecialchars($_POST['code']);
    $nom = filter_var($_POST['nom'], FILTER_SANITIZE_EMAIL);
    $prenom = htmlspecialchars($_POST['prenom']);
    $filiere = htmlspecialchars($_POST['filiere']);
    $note = htmlspecialchars($_POST['note']);


    try {
        $sql = "INSERT INTO students (code, nom, prenom, filiere, note) VALUES (:code, :nom, :prenom, :filiere, :note)";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':code', $code);
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':prenom', $prenom);
        $stmt->bindParam(':filiere', $filiere);
        $stmt->bindParam(':note', $note);
        $stmt->execute();

        echo "Registration successful!";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Invalid request method.";
}
header("Location:liste.php")
?>

