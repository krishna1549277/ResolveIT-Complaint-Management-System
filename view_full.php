<?php
include "db_connect.php";

$id = $_GET['id'];
$sql = "SELECT * FROM complaints WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Complaint Details</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="details-page">

<div class="details-card">

    <h2>Complaint Details</h2>

    <div class="detail-row">
        <span>ID:</span> <?php echo $row['id']; ?>
    </div>

    <div class="detail-row">
        <span>Category:</span> <?php echo $row['category']; ?>
    </div>

    <div class="detail-row">
        <span>Status:</span> <?php echo $row['status']; ?>
    </div>

    <div class="detail-row">
        <span>Complaint:</span>
        <div class="complaint-box">
            <?php echo $row['complaint']; ?>
        </div>
    </div>

    <div class="detail-row">
        <span>Proof:</span><br>

        <?php
        if (!empty($row['proof'])) {
            echo "<img src='{$row['proof']}' class='proof-img'>";
        } else {
            echo "No proof uploaded";
        }
        ?>
    </div>

    <a href="view_my_complaint.php" class="back-btn">← Back</a>

</div>

</body>
</html>