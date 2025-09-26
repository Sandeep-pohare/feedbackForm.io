<?php
include 'config.php';

$result = $conn->query("SELECT * FROM feedback ORDER BY submitted_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Feedback Responses</title>
  
    <link href="./style.css" rel="stylesheet" />
</head>
<body>
    <h2 style="text-align:center;">All Feedback</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Lecture</th>
            <th>Rating</th>
            <th>Suggestion</th>
            <th>Submitted At</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
            $serial = 1;
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['student_name'] ?></td>
            <td><?= $row['lecture_topic'] ?></td>
            <td><?= $row['rating'] ?></td>
            <td><?= $row['suggestion'] ?></td>
            <td><?= $row['submitted_at'] ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
