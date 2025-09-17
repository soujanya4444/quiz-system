<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$score = 0;
$total = 0;

$sql = "SELECT * FROM questions";
$res = $conn->query($sql);

while ($row = $res->fetch_assoc()) {
    $qid = $row['id'];
    $correct = $row['correct_option'];
    if (isset($_POST["question_$qid"])) {
        $selected = $_POST["question_$qid"];
        if ($selected == $correct) $score++;
        $total++;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
    <title>Result</title>
</head>
<body>
<div class="container">
    <h2>Quiz Result</h2>
    <h3 id="scoreResult" data-score="<?php echo $score; ?>" data-total="<?php echo $total; ?>"></h3>
    <a href="logout.php"><button>Logout</button></a>
</div>
</body>
</html>
