<?php
    // Import file dbconnection
    include_once('dbconnection.php');

    // Xu ly khi user click nut Apply
    if (isset($_POST['apply'])) {
        // Timezone Việt Nam => date_default_timezone_set('time_zone')
        date_default_timezone_set('Asia/Ho_Chi_Minh');

        $name = $_POST['name'];
        $email = $_POST['email'];
        $subject = $_POST['subject'];
        $editor1 = $_POST['editor1'];
        // Generate id unique kieu text
        $feedbackId = uniqid();
        // Get now date
        $date = date("Y-m-d");
        // Get now time
        $time = date("h:i:s");

        $excuteQuety = mysqli_query($conn, "INSERT INTO feedback(id, name, email, subject, feedback, date, time) VALUE('$feedbackId', '$name', '$email', '$subject', '$editor1', '$date', '$time')");
        if ($excuteQuety) {
            echo "
                <script>
                    alert('Your feedback saved. Thank you!!!');
                    window.open('index.php', '_self');
                </script>
            ";
        } else {
            echo "<script>alert('ERROR: Feedback Failed!!!');</script>";            
        }
    }
?>

<!-- Start Apply Leave Model -->
<div class="modal fade" id="feedbackModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Start modal Header -->
            <div class="modal-header bg-warning text-white">
                <div class="modal-title">
                    <h5><i class="fa fa-comments-o"></i>&nbsp;Feedback/Report Problem</h5>
                </div>
                <button class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <!-- End modal header -->
            
            <form action="" method="post">
                <!-- Start modal Body -->
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-control-label">Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Please enter name" required />
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Please enter email" required>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Subject</label>
                        <input type="text" name="subject" class="form-control" placeholder="Please enter subject" required />
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Feedback/Report Description</label>
                        <textarea name="editor1" id="editor1" class="form-control" placeholder="Please enter description"></textarea>
                    </div>
                </div>
                <!-- End modal Body -->

                <!-- Start modal footer -->
                <div class="modal-footer">
                    <input type="submit" class="btn btn-warning" name="apply" value="Apply">
                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
                <!-- End modal footer -->
            </form>
        </div>
    </div>
</div>

<!-- Call out edit off CKEDITOR plugin -->
<script>CKEDITOR.replace('editor1');</script>
<!-- End Apply Leave Model -->