<?php
$pageTitle = "A2: PHP variables";
include __DIR__ . "/header.php";

$name = "Wanjiku";
$registrationNumber = "CSC/2024/001";
$yearOfStudy = 2;
$feeBalance = 15500;
?>
<h2>Student details</h2>
<p><?php echo "$name, registration number $registrationNumber, is in year $yearOfStudy and has a fee balance of KSh $feeBalance."; ?></p>
<p><?php echo $name . ", registration number " . $registrationNumber . ", is in year " . $yearOfStudy . " and has a fee balance of KSh " . $feeBalance . "."; ?></p>
<p><?php echo '$name, registration number $registrationNumber, is in year $yearOfStudy and has a fee balance of KSh $feeBalance.'; ?></p>
<?php include __DIR__ . "/footer.php"; ?>
