<?php 
    // Import file databaseconnection
    require_once('inc/dbconnection.php');
    // Import file header.php for header html page
    include('inc/header.php');

    // Check session exit sau khi login, case not exist redirect user login page
    session_start();
    if (!isset($_SESSION['email'])) {
        header("Location: uindex.php");
    }
?>

<?php
    // Xu ly khi user click button Apply tren modal "Apply Leave"
    if (isset($_POST['apply'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $department = $_POST['department'];
        $leaveDate = $_POST['leavedate'];
        $editor1 = $_POST['editor1'];
        $status = $_POST['status'];

        $excuteQuery = mysqli_query($conn, "INSERT INTO leaves(name, email, department, leavedate, leavereason, status) VALUE('$name', '$email', '$department', '$leaveDate', '$editor1', '$status')");
        if ($excuteQuery) {
            echo "
                <script>
                    alert('Leave request saved, please wait for approval.');
                    window.open('udashboard.php', '_self');
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Leave request not save.');
                </script>
            ";
        }
    }
?>

    <body>
        <!-- Start navigation application name -->
        <nav class="navbar navbar-toggleable-sm navbar-inverse bg-inverse p-0">
            <a class="navbar-brand" style="padding-left: 5px; font-size: 1.5rem;" href="uindex.php">Simple Online Leave Management</a>   
            <a class="navbar-brand ulogged" href="#">Logged in as <?php echo $_SESSION['email']?></a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ml-auto" style="padding-right: 20px;">
                    <li class="nav-item">
                        <a class="nav-link" style="color: #FFC107;" href="ulogout.php"><i class="fa fa-power-off"></i>&nbsp;Logout</a>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- End navigation application name -->

        <!-- Start header for user login -->
        <header class="mb-2 bg-primary text-white">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 offset-md-3">
                        <h1 style="font-size: 2.0rem; text-align: center;"><i class="fa fa-tachometer"></i>&nbsp;Dashboard</h1>
                    </div>
                </div>
            </div>
        </header>
        <!-- End header for user login -->
        
        <!-- Start design status -->      
        <section id="sections" class="py-4 mb-4 bg-faded">
            <div class="container">
                <div class="row">
                    <div class="col-md"></div>
                    <div class="col-md-3">
                        <a href="#" class="btn btn-primary btn-block" data-toggle="modal" data-target="#applyLeaveModal"><i class="fa fa-plus"></i>&nbsp;Apply Leave</a>
                    </div>
                    <div class="col-md-3">
                        <a href="#" class="btn btn-warning btn-block" data-toggle="modal" data-target="#pendingLeaveModal"><i class="fa fa-spinner"></i>&nbsp;Pending Leaves</a>
                    </div>
                    <div class="col-md-3">
                        <a href="#" class="btn btn-success btn-block" data-toggle="modal" data-target="#approvedLeaveModal"><i class="fa fa-check"></i>&nbsp;Approved Leaves</a>
                    </div>
                    <div class="col-md"></div>
                </div>
            </div>	
	    </section>
        <!-- End design status -->

        <!-- Start design all leave manage -->
        <section id="post">
            <div class="container">
                <div class="row">
                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <th>#</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Leave Date</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </thead>
                        <tbody>
                            <?php 
                                global $rowData;
                                $query = "SELECT * FROM leaves WHERE email='".$_SESSION['email']."'";
                                $excutes = mysqli_query($conn, $query);
                                if ($excutes) {
                                    $allLeave = mysqli_num_rows($excutes);
                                    $countRow = 1;
                                    while ($rowData = mysqli_fetch_array($excutes)) {
                                        $leaveDate = new DateTime($rowData['leavedate']);
                            ?>
                                        <tr>
                                            <td><?php echo $countRow; ?></td>
                                            <td><?php echo $rowData['name']; ?></td>
                                            <td><?php echo $rowData['department']; ?></td>
                                            <td><?php echo $leaveDate->format('d/m/Y'); ?></td>
                                            <td><?php echo $rowData['leavereason']; ?></td>
                                            <td> 
                                                <?php
                                                    if ($rowData['status'] == 0) {
                                                        echo "<span class='badge badge-warning'>Pending</span>";
                                                    } else {
                                                        echo "<span class='badge badge-success'>Approved</span>";
                                                    }
                                                ?>
                                            </td>
                                        </tr>
                                        <?php 
                                        $countRow ++;
                                    }
                                } ?>                            
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        <!-- End design all leave manage -->

        <!-- Start footer -->
        <footer class="footer" style="color:white; position: fixed;">
            <p class="text-center" style="padding-top: 10px;">&copy; <?php echo date("Y"); ?> - Simple Leave Application - Developed By CMTIEN</p>
        </footer>
        <!-- End footer -->

        <!-- Start Apply Leave Model -->
        <div class="modal fade" id="applyLeaveModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Start modal Header -->
                    <div class="modal-header bg-primary text-white">
                        <div class="modal-title">
                            <h5>Apply Leave</h5>
                        </div>
                        <button class="close" data-dismiss="modal"><span>&times;</span></button>                    
                    </div>
                    <!-- End modal header -->

                    <form action="" method="post">
                        <!-- Start modal Body -->
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-control-label">Name</label>
                                <input type="text" name="name" class="form-control" value="<?php echo $_SESSION['name']; ?>" required/>
                                <input type="hidden" name="email" value="<?php echo $_SESSION['email']; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-control-label">Department</label>
                                <select name="department" class="form-control" >
                                    <option value="HR">HR</option>
                                    <option value="Marketing">Marketing</option>
                                    <option value="Development">Development</option>
                                    <option value="UX">UX</option>
                                    <option value="Test Team">Test Team</option>
                                    <option value="Finance">Finance</option>
                                    <option value="Customer Support">Customer Support</option>
                                </select>
                            </div>
                                <div class="form-group">
                                    <label class="form-control-label">Leave Date</label>
                                    <input type="date" name="leavedate" class="form-control" required/>
                                </div>
                                <div class="form-group">
                                    <label class="form-control-label">Reason For Leave</label>
                                    <textarea name="editor1" id="editor1" class="form-control" required></textarea>
                                </div>
                        </div>
                        <!-- End modal Body -->
                        <!-- Start modal footer -->
                        <div class="modal-footer">
                            <input type="hidden" name="status" value="0">
                            <input type="submit" class="btn btn-primary" name="apply" value="Apply">
                            <button class="btn btn-danger" data-dismiss="modal">Close</button>
                        </div>
                        <!-- End modal footer -->
                    </form>
                </div>                            
            </div>            
        </div>
        <!-- Call out edit off CKEDITOR plugin -->
        <script>CKEDITOR.replace('editor1');</script>
        <!-- End Apply Leave Model -->

        <!-- Start Pendings Leave Model -->
        <div class="modal fade" id="pendingLeaveModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Start Header -->
                    <div class="modal-header bg-warning text-white">
                        <div class="modal-title">
                            <h5>Pending Leaves</h5>
                        </div>
                        <button class="close" data-dismiss="modal"><span>&times;</span></button>                    
                    </div>
                    <!-- End header -->

                    <!-- Start Body -->
                    <div class="modal-body">
                        <table class="table table-bordered table-hover table-striped">
                                <thead>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Department</th>
                                    <th>Leave Date</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                </thead>
                                <tbody>
                                    <?php 
                                        global $rowData;
                                        $query = "SELECT * FROM leaves WHERE status = 0 && email='".$_SESSION['email']."'";
                                        $excutes = mysqli_query($conn, $query);
                                        if ($excutes) {
                                            $allLeave = mysqli_num_rows($excutes);
                                            $countRow = 1;
                                            while ($rowData = mysqli_fetch_array($excutes)) {
                                                $leaveDate = new DateTime($rowData['leavedate']);
                                    ?>
                                                <tr>
                                                    <td><?php echo $countRow; ?></td>
                                                    <td><?php echo $rowData['name']; ?></td>
                                                    <td><?php echo $rowData['department']; ?></td>
                                                    <td><?php echo $leaveDate->format('d/m/Y'); ?></td>
                                                    <td><?php echo $rowData['leavereason']; ?></td>
                                                    <td> 
                                                        <?php
                                                            if ($rowData['status'] == 0) {
                                                                echo "<span class='badge badge-warning'>Pending</span>";
                                                            }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <?php 
                                                $countRow ++;
                                            }
                                        } ?>  
                                </tbody>
                        </table>                                
				    </div>
                    <!-- End Body -->

                    <!-- Start footer -->
                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                    <!-- End footer -->
                </div> 
            </div>              
        </div>
        <!-- End Pendings Leave Model -->

        <!-- Start Approved Leaves Model -->
        <div class="modal fade" id="approvedLeaveModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Start Header -->
                    <div class="modal-header bg-success text-white">
                        <div class="modal-title">
                            <h5>Approved Leaves</h5>
                        </div>
                        <button class="close" data-dismiss="modal"><span>&times;</span></button>                    
                    </div>
                    <!-- End header -->

                    <!-- Start Body -->
                    <div class="modal-body">
                        <table class="table table-bordered table-hover table-striped">
                                <thead>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Department</th>
                                    <th>Leave Date</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                </thead>
                                <tbody>
                                    <?php 
                                        global $rowData;
                                        $query = "SELECT * FROM leaves WHERE status = 1 && email='".$_SESSION['email']."'";
                                        $excutes = mysqli_query($conn, $query);
                                        if ($excutes) {
                                            $allLeave = mysqli_num_rows($excutes);
                                            $countRow = 1;
                                            while ($rowData = mysqli_fetch_array($excutes)) {
                                                $leaveDate = new DateTime($rowData['leavedate']);
                                    ?>
                                                <tr>
                                                    <td><?php echo $countRow; ?></td>
                                                    <td><?php echo $rowData['name']; ?></td>
                                                    <td><?php echo $rowData['department']; ?></td>
                                                    <td><?php echo $leaveDate->format('d/m/Y'); ?></td>
                                                    <td><?php echo $rowData['leavereason']; ?></td>
                                                    <td> 
                                                        <?php
                                                            if ($rowData['status'] == 1) {
                                                                echo "<span class='badge badge-success'>Approved</span>";
                                                            }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <?php 
                                                $countRow ++;
                                            }
                                        } ?>  
                                </tbody>
                        </table>     
				    </div>
                    <!-- End Body -->

                    <!-- Start footer -->
                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                    <!-- End footer -->
                </div> 
            </div> 
        </div>
        <!-- End Approved Leaves Model -->
    </body>
</html>