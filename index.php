<?php

// Open JSON file for reading
$file = fopen("script.json", "r");

$json = "";

// Read file content
while (!feof($file)) {

    $json .= fgets($file);

}

// Close file
fclose($file);


// Convert JSON to PHP array
$logs = json_decode($json, true);


if ($logs === null) {

    // Handle JSON decoding error
    die("Invalid JSON format");

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Security Logs</title>


<style>

body {

    font-family: Arial, sans-serif;

    margin: 20px;

}


h2 {

    color:#333;

}


table {

    border-collapse:collapse;

    width:80%;

}


th,td {

    border:1px solid black;

    padding:10px;

    text-align:left;

}


th {

    background:#eee;

}


</style>


</head>


<body>


<h2>Critical Logs</h2>


<table>


<tr>

<th>ID</th>

<th>Level</th>

<th>Message</th>

<th>Time</th>

</tr>


<?php


foreach ($logs as $log) {


    if ($log['level'] == "CRITICAL") {


        ?>


<tr>


<td>

<?= htmlspecialchars($log['id']); ?>

</td>


<td>

<?= htmlspecialchars($log['level']); ?>

</td>


<td>

<?= htmlspecialchars($log['message']); ?>

</td>


<td>

<?= htmlspecialchars($log['time']); ?>

</td>


</tr>


<?php


    }

}


?>


</table>


</body>


</html>