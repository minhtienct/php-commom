<?php
    require_once("DBConnection.php");

    $taskId = $_GET['id'];
    $taskData = mysqli_query($conn, "UPDATE tbl_tasks SET del_flg=1 WHERE task_id='".$taskId."'");
    if ($taskData) {
        //echo "Remove task success!";
        // Display message box and redirect index page
        echo '<script>alert("Remove task Successfull."); window.location.href = "index.php";</script>';
        //header("Location: index.php");
    } else {
        echo "Query Error: " . "UPDATE tbl_tasks SET del_flg=1 WHERE task_id='".$taskID."'" . "<br>" . mysqli_error($conn);
    }
?>
