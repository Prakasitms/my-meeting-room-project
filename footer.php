
<script src="https://unpkg.com/@phosphor-icons/web"></script>
<script src="./jquery/jquery-3.7.1.min.js"></script>
<!-- <script src="./DataTables/DataTables-1.13.8/js/jquery.dataTables.min.js"></script> -->
<script src="./DataTables/DataTables-1.13.8/js/dataTables.bootstrap5.min.js"></script>



<script src="./bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js"></script>
<script src="./DataTables/datatables.min.js"></script>
<script src="./timepicker/js/jquery.timepicker.min.js"></script>
<script src="./sweetalert2/js/sweetalert2.all.min.js"></script>
<script src="./select2/dist/js/select2.min.js"></script>
<script src='./fullcalendar/dist/index.global.js'></script>
<script src="./js/index.js"></script>
<script src='./fullcalendar/packages/core/locales/th.global.min.js'></script>
    

</body>
</html>

<?php include ("crud_script.php"); ?>
<script>
    

$(document).ready(function(){
    $('#start_time').timepicker({
        timeFormat: 'h:mm p',
    interval: 30,
    minTime: '08',
    maxTime: '5:00pm',
    defaultTime: '08',
    startTime: '08:00',
    dynamic: false,
    dropdown: true,
    scrollbar: true


    });
});

$(document).ready(function(){
    $('#end_time').timepicker({
        timeFormat: 'h:mm p',
    interval: 30,
    minTime: '09',
    maxTime: '6:00pm',
    defaultTime: '09',
    startTime: '09:00',
    dynamic: false,
    dropdown: true,
    scrollbar: true


    });
});


$(document).ready(function(){
    $('#edit_start_time').timepicker({
        timeFormat: 'h:mm p',
    interval: 30,
    minTime: '08',
    maxTime: '5:00pm',
    startTime: '08:00',
    dynamic: false,
    dropdown: true,
    scrollbar: true


    });
});

$(document).ready(function(){
    $('#edit_end_time').timepicker({
        timeFormat: 'h:mm p',
    interval: 30,
    minTime: '09',
    maxTime: '6:00pm',
    startTime: '09:00',
    dynamic: false,
    dropdown: true,
    scrollbar: true


    });
});
</script>
<script>
$('#myTable').DataTable( {
 
    responsive: true,
    error: false,
    "info": false,
    
    language: {
        url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/th.json',
    },
    "aLengthMenu": [[5, 10, 25, -1], [5, 10, 25, "All"]],
        "iDisplayLength": 5,
    
} );

</script>

<script>
$(document).ready(function(){
 
 function load_unseen_notification(view = '')
 {
  $.ajax({
   url:"fetch.php",
   method:"POST",
   data:{view:view},
   dataType:"json",
   success:function(data)
   {
    $('.dropdown-menu').html(data.notification);
    if(data.unseen_notification > 0)
    {
     $('.count').html(data.unseen_notification);
     
    }
   }
  });
 }
 
 load_unseen_notification();
 
 $(document).on('click', '.dropdown', function(){
  $('.count').html('');
  load_unseen_notification('yes');
 });
 
 setInterval(function(){ 
  load_unseen_notification();; 
 }, 5000);
 
});
</script>

<script>
$( '#select2-options-single-field' ).select2( {
    theme: "bootstrap-5",
    width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
    placeholder: $( this ).data( 'placeholder' ),
} );


$( '#select2-options-multiple-field' ).select2( {
    theme: "bootstrap-5",
    width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
    placeholder: $( this ).data( 'placeholder' ),
    closeOnSelect: false,
    
    
} );


</script>

<script>
    let subMenu = document.getElementById("subMenu");
    
    function toggleMenu(){
        subMenu.classList.toggle("open-menu");
    }
</script>

<!-- Reserve Success -->
<?php 

if (isset($_SESSION['update_success'])){ ?>
<script>
const update_success = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (update_success) => {
    update_success.onmouseenter = Swal.stopTimer;
    update_success.onmouseleave = Swal.resumeTimer;
  }
});
update_success.fire({
  icon: "success",
  title: "อัพเดทห้องประชุมสำเร็จ"
});

   </script>
 <?php   unset($_SESSION['update_success']);} ?>

 <!-- Reserve Failed -->
 <?php 

if (isset($_SESSION['update_failed'])){ ?>
<script>
const update_failed = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (update_failed) => {
    update_failed.onmouseenter = Swal.stopTimer;
    update_failed.onmouseleave = Swal.resumeTimer;
  }
});
update_failed.fire({
  icon: "error",
  title: "อัพเดทห้องประชุมไม่สำเร็จ"
});

   </script>
 <?php   unset($_SESSION['update_failed']);} ?>


<!-- Reserve Success -->
<?php 

if (isset($_SESSION['reserve_success'])){ ?>
<script>
const Toast_success = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (Toast_success) => {
    Toast_success.onmouseenter = Swal.stopTimer;
    Toast_success.onmouseleave = Swal.resumeTimer;
  }
});
Toast_success.fire({
  icon: "success",
  title: "จองห้องประชุมสำเร็จ"
});

   </script>
 <?php   unset($_SESSION['reserve_success']);} ?>

 <!-- Reserve Failed -->
 <?php 

if (isset($_SESSION['reserve_failed'])){ ?>
<script>
const Toast_failed = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (Toast_failed) => {
    Toast_failed.onmouseenter = Swal.stopTimer;
    Toast_failed.onmouseleave = Swal.resumeTimer;
  }
});
Toast_failed.fire({
  icon: "error",
  title: "จองห้องประชุมไม่สำเร็จ"
});

   </script>
 <?php   unset($_SESSION['reserve_failed']);} ?>


<!-- Reserve Time -->

<?php 

if (isset($_SESSION['time'])){ ?>
<script>
const Toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (toast) => {
    Toast.onmouseenter = Swal.stopTimer;
    Toast.onmouseleave = Swal.resumeTimer;
  }
});
Toast.fire({
  icon: "error",
  title: "กรุณาระบุ ระยะเวลาให้ถูกต้อง"
});

   </script>
 <?php   unset($_SESSION['time']);} ?>
   

<script>
function logout(){
 Swal.fire({
    title: 'ออกจากระบบ',
    text: "คุณต้องการออกจากระบบใช่ไหม",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor : '#d33',
    confirmButtonText: 'ตกลง',
    cancelButtonText : 'ยกเลิก',
 }).then((result) => {
    if(result.isConfirmed){
        window.location.href = "logout";
        
  } 
 })
};

</script>

<script>
        let imgInput = document.getElementById('imgInput');
        let previewImg = document.getElementById('previewImg');

        imgInput.onchange = evt => {
            const [file] = imgInput.files;
                if (file) {
                    previewImg.src = URL.createObjectURL(file)
            }
        }

        $(".delete_member").click(function(e) {
            var member_id = $(this).data('id');
            e.preventDefault();
            deleteConfirm_member(member_id);
        })

        function deleteConfirm_member(member_id) {
            Swal.fire({
                title: 'คุณแน่ใจไหม ?',
                text: "ข้อมูลจะถูกลบอย่างถาวร!",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'ใช่',
                cancelButtonText: 'ยกเลิก',
                showLoaderOnConfirm: true,
                preConfirm: function() {
                    return new Promise(function(resolve) {
                        $.ajax({
                                url: 'program?page=member',
                                type: 'GET',
                                data: 'delete=' + member_id,
                            })
                            .done(function() {
                                Swal.fire({
                                    title: 'success',
                                    text: 'ลบข้อมูลเรียบร้อยแล้ว!',
                                    icon: 'success',
                                }).then(() => {
                                    document.location.href = 'program?page=member';
                                })
                            })
                            .fail(function() {
                                Swal.fire('อ๊ะ...', 'มีบางอย่างผิดปกติกับอาแจ็กซ์ !', 'ข้อผิดพลาด')
                                window.location.reload();
                            });
                    });
                },
            });
        }
</script>
<script>

        $(".delete_title").click(function(e) {
            var title_id = $(this).data('id');
            e.preventDefault();
            deleteConfirm_title(title_id);
        })
        
        function deleteConfirm_title(title_id) {
            Swal.fire({
                title: 'คุณแน่ใจไหม ?',
                text: "ข้อมูลจะถูกลบอย่างถาวร!",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'ใช่',
                cancelButtonText: 'ยกเลิก',
                showLoaderOnConfirm: true,
                preConfirm: function() {
                    return new Promise(function(resolve) {
                        $.ajax({
                                url: 'program?page=title',
                                type: 'GET',
                                data: 'delete=' + title_id,
                            })
                            .done(function() {
                                Swal.fire({
                                    title: 'success',
                                    text: 'ลบข้อมูลเรียบร้อยแล้ว!',
                                    icon: 'success',
                                }).then(() => {
                                    document.location.href = 'program?page=title';
                                })
                            })
                            .fail(function() {
                                Swal.fire('อ๊ะ...', 'มีบางอย่างผิดปกติกับอาแจ็กซ์ !', 'ข้อผิดพลาด')
                                window.location.reload();
                            });
                    });
                },
            });
        }


    </script>

<script>

$(".delete_position").click(function(e) {
    var p_id = $(this).data('id');
    e.preventDefault();
    deleteConfirm_position(p_id);
})

function deleteConfirm_position(p_id) {
    Swal.fire({
        title: 'คุณแน่ใจไหม ?',
        text: "ข้อมูลจะถูกลบอย่างถาวร!",
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ใช่',
        cancelButtonText: 'ยกเลิก',
        showLoaderOnConfirm: true,
        preConfirm: function() {
            return new Promise(function(resolve) {
                $.ajax({
                        url: 'program?page=position',
                        type: 'GET',
                        data: 'delete=' + p_id,
                    })
                    .done(function() {
                        Swal.fire({
                            title: 'success',
                            text: 'ลบข้อมูลเรียบร้อยแล้ว!',
                            icon: 'success',
                        }).then(() => {
                            document.location.href = 'program?page=position';
                        })
                    })
                    .fail(function() {
                        Swal.fire('อ๊ะ...', 'มีบางอย่างผิดปกติกับอาแจ็กซ์ !', 'ข้อผิดพลาด')
                        window.location.reload();
                    });
            });
        },
    });
}


</script>

<script>

$(".delete_status").click(function(e) {
    var status = $(this).data('id');
    e.preventDefault();
    deleteConfirm_status(status);
})

function deleteConfirm_status(status) {
    Swal.fire({
        title: 'คุณแน่ใจไหม ?',
        text: "ข้อมูลจะถูกลบอย่างถาวร!",
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ใช่',
        cancelButtonText: 'ยกเลิก',
        showLoaderOnConfirm: true,
        preConfirm: function() {
            return new Promise(function(resolve) {
                $.ajax({
                        url: 'program?page=status',
                        type: 'GET',
                        data: 'delete=' + status,
                    })
                    .done(function() {
                        Swal.fire({
                            title: 'success',
                            text: 'ลบข้อมูลเรียบร้อยแล้ว!',
                            icon: 'success',
                        }).then(() => {
                            document.location.href = 'program?page=status';
                        })
                    })
                    .fail(function() {
                        Swal.fire('อ๊ะ...', 'มีบางอย่างผิดปกติกับอาแจ็กซ์ !', 'ข้อผิดพลาด')
                        window.location.reload();
                    });
            });
        },
    });
}


</script>

<script>

$(".delete_requirement").click(function(e) {
    var require_id = $(this).data('id');
    e.preventDefault();
    deleteConfirm_requirement(require_id);
})

function deleteConfirm_requirement(require_id) {
    Swal.fire({
        title: 'คุณแน่ใจไหม ?',
        text: "ข้อมูลจะถูกลบอย่างถาวร!",
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ใช่',
        cancelButtonText: 'ยกเลิก',
        showLoaderOnConfirm: true,
        preConfirm: function() {
            return new Promise(function(resolve) {
                $.ajax({
                        url: 'program?page=requirement',
                        type: 'GET',
                        data: 'delete=' + require_id,
                    })
                    .done(function() {
                        Swal.fire({
                            title: 'success',
                            text: 'ลบข้อมูลเรียบร้อยแล้ว!',
                            icon: 'success',
                        }).then(() => {
                            document.location.href = 'program?page=requirement';
                        })
                    })
                    .fail(function() {
                        Swal.fire('อ๊ะ...', 'มีบางอย่างผิดปกติกับอาแจ็กซ์ !', 'ข้อผิดพลาด')
                        window.location.reload();
                    });
            });
        },
    });
}


</script>


    
<script>

$(".delete_rstatus").click(function(e) {
    var rstatus = $(this).data('id');
    e.preventDefault();
    deleteConfirm_rstatus(rstatus);
})

function deleteConfirm_rstatus(rstatus) {
    Swal.fire({
        title: 'คุณแน่ใจไหม ?',
        text: "ข้อมูลจะถูกลบอย่างถาวร!",
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ใช่',
        cancelButtonText: 'ยกเลิก',
        showLoaderOnConfirm: true,
        preConfirm: function() {
            return new Promise(function(resolve) {
                $.ajax({
                        url: 'program?page=rstatus',
                        type: 'GET',
                        data: 'delete=' + rstatus,
                    })
                    .done(function() {
                        Swal.fire({
                            title: 'success',
                            text: 'ลบข้อมูลเรียบร้อยแล้ว!',
                            icon: 'success',
                        }).then(() => {
                            document.location.href = 'program?page=rstatus';
                        })
                    })
                    .fail(function() {
                        Swal.fire('อ๊ะ...', 'มีบางอย่างผิดปกติกับอาแจ็กซ์ !', 'ข้อผิดพลาด')
                        window.location.reload();
                    });
            });
        },
    });
}


</script>


<script>

$(".delete_room").click(function(e) {
    var room_id = $(this).data('id');
    e.preventDefault();
    deleteConfirm_room(room_id);
})

function deleteConfirm_room(room_id) {
    Swal.fire({
        title: 'คุณแน่ใจไหม ?',
        text: "ข้อมูลจะถูกลบอย่างถาวร!",
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ใช่',
        cancelButtonText: 'ยกเลิก',
        showLoaderOnConfirm: true,
        preConfirm: function() {
            return new Promise(function(resolve) {
                $.ajax({
                        url: 'program?page=room',
                        type: 'GET',
                        data: 'delete=' + room_id,
                    })
                    .done(function() {
                        Swal.fire({
                            title: 'success',
                            text: 'ลบข้อมูลเรียบร้อยแล้ว!',
                            icon: 'success',
                        }).then(() => {
                            document.location.href = 'program?page=room';
                        })
                    })
                    .fail(function() {
                        Swal.fire('อ๊ะ...', 'มีบางอย่างผิดปกติกับอาแจ็กซ์ !', 'ข้อผิดพลาด')
                        window.location.reload();
                    });
            });
        },
    });
}


</script>


<script>

        $(".cancel_booking").click(function(e) {
            var booking_id = $(this).data('id');
            e.preventDefault();
            deleteConfirm_reserve(booking_id);
        })

        function deleteConfirm_reserve(booking_id) {
            Swal.fire({
                title: 'คุณแน่ใจไหม ?',
                text: "ยกเลิกข้อมูลการจอง",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'ใช่',
                cancelButtonText: 'ยกเลิก',
                showLoaderOnConfirm: true,
                preConfirm: function() {
                    return new Promise(function(resolve) {
                        $.ajax({
                                url: 'program?page=reserve_info',
                                type: 'GET',
                                data: 'cancel=' + booking_id,
                            })
                            .done(function() {
                                Swal.fire({
                            title: 'success',
                            text: 'ยกเลิกข้อมูลการจองแล้ว!',
                            icon: 'success',

                                }).then(() => {
                                    document.location.href = 'program?page=reserve_info';
                                })
                            })
                            .fail(function() {
                                Swal.fire('อ๊ะ...', 'มีบางอย่างผิดปกติกับอาแจ็กซ์ !', 'ข้อผิดพลาด')
                                window.location.reload();
                            });
                    });
                },
            });
        }
</script>


