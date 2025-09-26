<!DOCTYPE html>
<html>

<head>
    <title>Lecture Feedback</title>
    <link href="./style.css" rel="stylesheet" />
</head>

<body>
    <nav>
        <a href="view_feedback.php" style="text-decoration: none;" class="custom">
            <button type="button">View Feedback</button></a>
    </nav>
    <div class="container">
        <h2>Lecture Feedback</h2>
        <form action="submit_feedback.php" method="POST">
            <label> Your Name:</label>
            <input type="text" name="student_name" required>

            <label> Lecture Topic:</label>
            <input type="text" name="lecture_topic" required>

            <label> Rating {1-5}</label>
            <select name="rating" required>
                <option value="">Select</option>
                <option>1</option>
                <option>2</option>
                <option>3</option>
                <option>4</option>
                <option>5</option>
            </select>

            <label>Suggestions:</label>
            <textarea name="suggestion"></textarea>

            <button type="submit">Submit Feedback</button>


        </form>
    </div>
</body>

</html>