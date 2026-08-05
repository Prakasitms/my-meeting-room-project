

 <!-------------------------------------------- Reminder -------------------------------------------->

<script>
    
    $(document).on('submit', '#saveReminder', function (e) {
        e.preventDefault();

        var formData = new FormData(this);
        formData.append("saveReminder", true);

        $.ajax({
            type: "POST",
            url: "crud_code.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                
                var res = jQuery.parseJSON(response);
                if(res.status == 422) {
                    $('#errorMessage').removeClass('d-none');
                    $('#errorMessage').text(res.message);

                }else if(res.status == 200){

                    $('#errorMessage').addClass('d-none');
                    $('#ReminderAddModal').modal('hide');
                    $('#saveReminder')[0].reset();
     
                    $('#reminder_result').load(location.href + " #reminder_result");
         
                    

                }else if(res.status == 500) {
                    alert(res.message);
                }
            }
            
        });

    });

    $(document).on('click', '.deleteReminderBtn', function (e) {
            e.preventDefault();


            Swal.fire({
    title: "คุณแน่ใจไหม ?",
    text: "ข้อมูลจะถูกลบอย่างถาวร!",
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'ใช่',
    cancelButtonText: 'ยกเลิก',
    showLoaderOnConfirm: true,
    
}).then((result) => {
  if (result.isConfirmed) {
    var reminder_id = $(this).val();
                $.ajax({
                    type: "POST",
                    url: "crud_code.php",
                    data: {
                        'delete_reminder': true,
                        'reminder_id': reminder_id
                    },
                    success: function (response) {

                        var res = jQuery.parseJSON(response);
                        if(res.status == 500) {

                            alert(res.message);
                        }else{
                           
                            $('#reminder_result').load(location.href + " #reminder_result");
                          
                        }
                    }
                });
    Swal.fire({
      title: "ลบข้อมูล",
      text: "ข้อมูลถูกลบเรียบร้อยแล้ว",
      icon: "success"
    });
  }
});
       
        });
        $(document).on('click', '.updateReminderBtn', function (e) {
            e.preventDefault();
    var reminder_id = $(this).val();
                $.ajax({
                    type: "POST",
                    url: "crud_code.php",
                    data: {
                        'update_reminder': true,
                        'reminder_id': reminder_id
                    },
                    success: function (response) {

                        var res = jQuery.parseJSON(response);
                        if(res.status == 500) {

                            alert(res.message);
                        }else{
                           
                            $('#reminder_result').load(location.href + " #reminder_result");
                          
                        }
                    }
                });     
            
        });
</script>
 <!-------------------------------------------- END Reminder -------------------------------------------->


 
