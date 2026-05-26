<?php
// simulate delay (safe for cloud)
sleep(2);

// simulate small processing
$users = rand(1000, 5000);
$load = $users * 0.75;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Heavy Load Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Heavy Load Simulation</h1>

<p>Simulated Users: <?php echo $users; ?></p>
<p>Server Load: <?php echo $load; ?> requests</p>

<p>Time: <?php echo date("H:i:s"); ?></p>

<a href="index.php">Back</a>

</body>
</html>