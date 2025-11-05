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
    // Xu ly khi user click button Add tren modal "Add Employee"
    if (isset($_POST['addUser'])) {
        $name = $_POST['name'];
        $department = $_POST['department'];
        $email = $_POST['email'];
        $password = md5($_POST['password']);

        $excuteQuery = mysqli_query($conn, "INSERT INTO users(name, email, department, password) VALUE('$name', '$email', '$department', '$password')");
        if ($excuteQuery) {
            echo "
                <script>
                    alert('Employee saved.');
                    window.open('adashboard.php', '_self');
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Employee not save. Failed!!!');
                </script>
            ";
        }
    }
?>

    <body>
        <!-- Start navigation application name -->
        <nav class="navbar navbar-toggleable-sm navbar-inverse bg-inverse p-0">
            <a class="navbar-brand" style="padding-left: 5px; font-size: 1.5rem;" href="aindex.php">Simple Online Leave Management</a>   
            <a class="navbar-brand ulogged" href="#">Logged in as <?php echo $_SESSION['email']?></a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ml-auto" style="padding-right: 20px;">
                    <li class="nav-item">
                        <a class="nav-link" style="color: #FFC107;" href="alogout.php"><i class="fa fa-power-off"></i>&nbsp;Logout</a>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- End navigation application name -->

        <!-- Start header for user login -->
        <header class="mb-2 bg-danger text-white">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 offset-md-3">
                        <h1 style="font-size: 2.0rem; text-align: center;"><i class="fa fa-tachometer"></i>&nbsp;Admin Panel</h1>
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
                    <div class="col-md-2">
                        <a href="#" class="btn btn-warning btn-block" style="width: 105%;" data-toggle="modal" data-target="#pendingLeaveModal"><i class="fa fa-spinner"></i>&nbsp;Pending Leaves</a>
                    </div>
                    <div class="col-md-2">
                        <a href="#" class="btn btn-success btn-block" style="width: 105%;" data-toggle="modal" data-target="#approvedLeaveModal"><i class="fa fa-check"></i>&nbsp;Approved Leaves</a>
                    </div>
                    <div class="col-md-2">
                        <a href="#" class="btn btn-primary btn-block" style="width: 105%;" data-toggle="modal" data-target="#totalLeaveModal"><i class="fa fa-th"></i>&nbsp;Total Leaves</a>
                    </div>
                    <div class="col-md-2">
                        <a href="#" class="btn btn-danger btn-block" style="width: 105%;" data-toggle="modal" data-target="#addEmployeeModal"><i class="fa fa-users"></i>&nbsp;Add Employees</a>
                    </div>
                    <div class="col-md-2">
                        <a href="#" class="btn btn-info btn-block" style="width: 105%;" data-toggle="modal" data-target="#viewEmployeeModal"><i class="fa fa-eye"></i>&nbsp;View Employees</a>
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
                                $query = "SELECT * FROM leaves";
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
        <footer class="footer" style="color:white;">
            <p class="text-center" style="padding-top: 10px;">&copy; <?php echo date("Y"); ?> - Simple Leave Application - Developed By CMTIEN</p>
        </footer>
        <!-- End footer -->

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
                                    <th>Date</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </thead>
                                <tbody>
                                    <?php 
                                        global $rowData;
                                        $query = "SELECT * FROM leaves WHERE status = 0 ORDER BY id ASC";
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
                                                        <?php if ($rowData['status'] == 0) { echo "Pending"; } ?>
                                                    </td>
                                                    <td>
                                                        <a href="aapproval.php?id=<?php echo $rowData['id'] ?>" class="btn btn-success btn-block">Approve</a>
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
                                    <th>Date</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                </thead>
                                <tbody>
                                    <?php 
                                        global $rowData;
                                        $query = "SELECT * FROM leaves WHERE status = 1 ORDER BY id ASC";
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

        <!-- Start Total Leaves Model -->
        <div class="modal fade" id="totalLeaveModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Start Header -->
                    <div class="modal-header bg-primary text-white">
                        <div class="modal-title">
                            <h5>Total Leaves</h5>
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
                                    <th>Date</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                </thead>
                                <tbody>
                                    <?php 
                                        global $rowData;
                                        $query = "SELECT * FROM leaves ORDER BY status ASC";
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
                                                            } else {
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
        <!-- End Total Leaves Model -->
        
        <!-- Start Add Employee Model -->
        <div class="modal fade" id="addEmployeeModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Start Header -->
                    <div class="modal-header bg-info text-white">
                        <div class="modal-title">
                            <h5>Add Employee</h5>
                        </div>
                        <button class="close" data-dismiss="modal"><span>&times;</span></button>                    
                    </div>
                    <!-- End header -->

                    <!-- Start Body -->
                    <form action="" method="post">
                        <div class="modal-body">                        
                            <div class="form-group">
                                <label class="form-control-label">Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Please enter name" required/>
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
                                <label class="form-control-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Please enter email" required/>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Please enter password" required/>
                            </div>
                        </div>
                        <!-- End Body -->

                        <!-- Start footer -->
                        <div class="modal-footer">
                            <input type="submit" class="btn btn-info" name="addUser" value="Add">
                            <button class="btn btn-danger" data-dismiss="modal">Close</button>
                        </div>
                        <!-- End footer -->
                    </form>
                </div>                           
            </div>            
        </div>
        <!-- End Add Employee Model -->
         
        <!-- Start View Employee Model -->
        <div class="modal fade" id="viewEmployeeModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Start Header -->
                    <div class="modal-header bg-info text-white">
                        <div class="modal-title">
                            <h5>Employee List</h5>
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
                                    <th>Email</th>
                                    <th>Action</th>
                                </thead>
                                <tbody>
                                    <?php 
                                        global $rowData;
                                        $query = "SELECT * FROM users ORDER BY id ASC";
                                        $excutes = mysqli_query($conn, $query);
                                        if ($excutes) {
                                            $allLeave = mysqli_num_rows($excutes);
                                            $countRow = 1;
                                            while ($rowData = mysqli_fetch_array($excutes)) {
                                    ?>
                                                <tr>
                                                    <td><?php echo $countRow; ?></td>
                                                    <td><?php echo $rowData['name']; ?></td>
                                                    <td><?php echo $rowData['department']; ?></td>
                                                    <td><?php echo $rowData['email']; ?></td>
                                                    <td><a href="adelEmployee.php?id=<?php echo $rowData['id'] ?>" class="btn btn-danger btn-block">Delete</a></td>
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
        <!-- End View Employee Model -->
    </body>
</html>