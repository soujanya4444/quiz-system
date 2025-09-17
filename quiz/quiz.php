<?php
session_start();
include "db.php";
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM questions";
$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/style.css">
    <title>Quiz</title>
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo $_SESSION["username"]; ?></h2>
    <form action="result.php" method="post">
        <?php while ($q = $res->fetch_assoc()) { ?>
            <p><b><?php echo $q["question"]; ?></b></p>
            <?php for ($i = 1; $i <= 4; $i++) { ?>
                <label>
                    <input type="radio" name="question_<?php echo $q["id"]; ?>" value="<?php echo $i; ?>" required>
                    <?php echo $q["option$i"]; ?>
                </label><br>
            <?php } ?>
            <br>
        <?php } ?>
        <button type="submit">Submit Quiz</button>
    </form>
</div>
</body>
</html>
