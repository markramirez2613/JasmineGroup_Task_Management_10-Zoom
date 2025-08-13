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
		if(projectStatus == 0){
			projectStatus = 'Pending';
		}else if(projectStatus == 3){
			projectStatus = 'On-Hold';
		}else if(projectStatus == 5){
			projectStatus = 'Done';
		}else{
			alert('undefined');
		}
        // Gather form data
        var subject = 'Project Name: ' + projectName;
        var body = 'Start Date: ' + projectStartTime + ' - Due Date: ' + projectEndTime + '\nStatus: ' + projectStatus + '\nProject Description: ' + projectText;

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
    });
});

</script>