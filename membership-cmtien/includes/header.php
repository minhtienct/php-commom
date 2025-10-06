<?php
    $fetchSystemNameQuery = "SELECT system_name FROM settings WHERE id = 1";
    $fetchSystemNameResult = $conn->query($fetchSystemNameQuery);

    $systemName = ($fetchSystemNameResult->num_rows > 0) ? $fetchSystemNameResult->fetfetch_assoc()['system_name'] : 'Membership System';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- System name -->
    <title><?php echo $systemName; ?></title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

</head>
