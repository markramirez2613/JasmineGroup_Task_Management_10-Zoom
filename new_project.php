<?php

if (!isset($_SESSION['user_name'])) {
    header('location:index1.php');
    exit();
}    
 if (!isset($conn)) { include 'db_connect.php'; } ?>

<div class="col-lg-12">
    <div class="card card-outline card-primary">
        <div class="card-body">
            <form action="" id="manage-project" method="POST">

                <input type="hidden" name="id" value="<?php echo isset($id) ? $id : ''; ?>">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="" class="control-label">Name</label>
                            <input type="text" id="project_name" class="form-control form-control-sm" name="name" value="<?php echo isset($name) ? $name : ''; ?>">

                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Status</label>
                            <select name="status" id="status" class="custom-select custom-select-sm">
                                <option value="0" <?php echo isset($status) && $status == 0 ? 'selected' : ''; ?>>
                                    Pending</option>
                                <option value="3" <?php echo isset($status) && $status == 3 ? 'selected' : ''; ?>>
                                    On-Hold</option>
                                <option value="5" <?php echo isset($status) && $status == 5 ? 'selected' : ''; ?>>
                                    Done</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="" class="control-label">Start Date</label>
                            <input type="date" id="startTime" class="form-control form-control-sm" autocomplete="off"
                                name="start_date"
                                value="<?php echo isset($start_date) ? date("Y-m-d", strtotime($start_date)) : ''; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="" class="control-label">End Date</label>
                            <input type="date" id="startEnd" class="form-control form-control-sm" autocomplete="off"
                                name="end_date"
                                value="<?php echo isset($end_date) ? date("Y-m-d", strtotime($end_date)) : ''; ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-10" style="">
                        <div class="form-group">
                            <label for=""  class="control-label">Description</label>
                            <textarea name="description" id="project_text" cols="30" rows="10"
                                class="summernote form-control">
                                <?php echo isset($description) ? $description : ''; ?>
                            </textarea>
                        </div>
                    </div>
                </div>
                <!-- <button type="button" id="test-email" class="btn btn-primary">Test Email</button> -->
            </form>
        </div>
        <div class="card-footer border-top border-info">
            <div class="d-flex w-100 justify-content-center align-items-center">
                <button class="btn btn-flat bg-gradient-primary mx-2" id="test-email" form="manage-project">Save</button>
                <button class="btn btn-flat bg-gradient-secondary mx-2" type="button"
                    onclick="location.href='index.php?page=project_list'">Cancel</button>
            </div>
        </div>
    </div>
</div>



<script>
    $('#manage-project').submit(function (e) {
        e.preventDefault()
        start_load()
        $.ajax({
            url: 'ajax.php?action=save_project',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            type: 'POST',
            success: function (resp) {
                if (resp == 1) {
                    alert_toast('Data successfully saved', "success");
                    setTimeout(function () {
                        location.href = 'index.php?page=project_list'
                    }, 2000)
                }
            }
        })
    })
</script>

      
<script>
 $(document).ready(function() {
    $('#test-email').click(function() {
        var projectName = document.getElementById('project_name').value;
        var projectText = document.getElementById('project_text').value;
        var projectStartTime = document.getElementById('startTime').value;
        var projectEndTime = document.getElementById('startEnd').value;
        var projectStatus = document.getElementById('status').value;

        // Convert projectEndTime to JavaScript Date object for comparison
        var endDate = new Date(projectEndTime);
       var currentDate = new Date();
        var startDate = new Date(projectStartTime); // Convert start time to Date object

        // Check if project is due (end date is in the past)
        if (endDate <= currentDate) {
            if (projectStatus == 0) {
                projectStatus = 'Pending';
            } else if (projectStatus == 3) {
                projectStatus = 'On-Hold';
            } else if (projectStatus == 5) {
                projectStatus = 'Done';
            } else {
                alert('undefined');
                return; // Exit function if status is undefined
            }

            // Gather form data
            var subject = 'Reminder: ' + projectName + ' is Due Today';
            var body = 'Start Date: ' + projectStartTime + ' - Due Date: ' + projectEndTime + '\nStatus: ' + projectStatus + '\nProject Description: ' + projectText;

            // Send email via AJAX
            $.ajax({
                url: 'ajax.php?action=send_email', // Update the URL to your PHP script
                data: {
                    subject: subject,
                    body: body
                },
                method: 'POST',
                success: function(response) {
                    if (response == 1) {
                        alert_toast('Email sent successfully!', "success");
                    } else {
                        alert('Error sending email: ' + response);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    alert('Error: ' + xhr.responseText);
                }
            });
        } else if (startDate <= currentDate) { // Check if start date is reached and due date is not passed
            // Send reminder email
            var reminderSubject = 'Reminder: Task Starts today';
            var reminderBody = 'Project Name: ' + projectName + '\nStart Date: ' + projectStartTime + '\nProject Description: ' + projectText;

            // Send reminder email via AJAX
            $.ajax({
                url: 'ajax.php?action=send_email', // Update the URL to your PHP script
                data: {
                    subject: reminderSubject,
                    body: reminderBody
                },
                method: 'POST',
                success: function(response) {
                    if (response == 1) {
                        alert_toast('Reminder email sent successfully!', "success");
                    } else {
                        alert('Error sending reminder email: ' + response);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    alert('Error: ' + xhr.responseText);
                }
            });
        } else {
            alert('Project is not due yet and has not started.');
        }
    });
});
</script>

