<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $name = $_POST['student_name'];

    $topic = $_POST['lecture_topic'];
    $rating = $_POST['rating'];
    $suggestion = $_POST['suggestion'];

    $sql = "INSERT INTO feedback (student_name, lecture_topic, rating, suggestion) VALUES ('$name', '$topic', '$rating', '$suggestion')";

    if ($conn->query($sql) === TRUE) {
        echo ("<script>alert('Thank you for your feedback');</script>");
        echo "<script>window.location.href = 'feedback_form.php';</script>";
    } else {
        echo "Error:".$conn->error;
    }
}
?>
