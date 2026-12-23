<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['biodata_validate'])) {
    exit('Invalid access.');
}

if (!isset($_SESSION['biodata']) || !is_array($_SESSION['biodata'])) {
    exit('No biodata found in the session. Please submit the form again.');
}

$data = $_SESSION['biodata'];

$servername = "lrgs.ftsm.ukm.my";
$username = "a210467";
$password = "hugeblueturtle";
$dbname = "a210467";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     
    $stmt = $conn->prepare("INSERT INTO biodata (matricnum,name, age, gender, address, email, dob, height, phone, color, fbtwig, photo, university) VALUES (:matricnum, :name, :age, :gender, :address, :email, :dob, :height, :phone, :color, :fbtwig, :photo, :university)");
     
    $stmt->bindParam(':matricnum', $matricnum, PDO::PARAM_STR);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':age', $age, PDO::PARAM_INT);
    $stmt->bindParam(':gender', $gender, PDO::PARAM_STR);
    $stmt->bindParam(':address', $address, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->bindParam(':dob', $dob, PDO::PARAM_STR);
    $stmt->bindParam(':height', $height, PDO::PARAM_STR);
    $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
    $stmt->bindParam(':color', $color, PDO::PARAM_STR);
    $stmt->bindParam(':fbtwig', $fbtwig, PDO::PARAM_STR);
    $stmt->bindParam(':photo', $pic, PDO::PARAM_STR);
    $stmt->bindParam(':university', $university, PDO::PARAM_STR);
     
    $matricnum = $data['matricnum'];
    $name = $data['name'];
    $age = (int) $data['age'];
    $gender = $data['gender'];
    $address = $data['address'];
    $email = $data['email'];
    $dob = $data['dob'];
    $height = (int) $data['height'];
    $phone = $data['phone'];
    $color = $data['color'];
    $fbtwig = $data['fbtwig'];
    $pic = $data['photo'];
    $university = $data['university'];

    $stmt->execute();
    unset($_SESSION['biodata']);
    echo 'Biodata saved successfully.';
}

catch(PDOException $e)
{
    echo "Error: " . $e->getMessage();
}

$conn = null;

?>