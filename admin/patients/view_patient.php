<?php 
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT * FROM `patient_list` where id = '{$_GET['id']}'");
    if($qry->num_rows > 0){
        $res = $qry->fetch_array();
        foreach($res as $k => $v){
            if(!is_numeric($k))
                $$k = $v;
        }

        $details = $conn->query("SELECT * FROM `patient_details` where patient_id ='{$id}' ");
        while($row = $details->fetch_assoc()){
            ${$row['meta_field']} = $row['meta_value'];
        }
    }else{
        echo "<script> alert('Unknown Patient ID.'); location.href = './?page=patients';</script>";
    }
}else{
    echo "<script> alert('Patient ID is required.'); location.href = './?page=patients';</script>";
}

$doctors_arr = [];
$doctors_qry = $conn->query("SELECT * FROM `doctor_list` where id in (SELECT doctor_id FROM `patient_history` where patient_id ='{$id}') ");
if($doctors_qry->num_rows > 0)
$doctors_arr = array_column($doctors_qry->fetch_all(MYSQLI_ASSOC),'fullname','id');

$room_arr = [];
$room_qry = $conn->query("SELECT * FROM `room_list` where id in (SELECT room_id FROM `admission_history` where patient_id ='{$id}') ");
if($room_qry->num_rows > 0)
$room_arr = array_column($room_qry->fetch_all(MYSQLI_ASSOC),'name','id');
?>
<div class="content py-3">
    <div class="card card-teal card-outline shadow rounded-0">
        <div class="card-header rounded-0">
            <h3 class="card-title"><b><span class="text-muted">Patient Code:</span> <span><?= isset($code) ? $code : "N/A" ?></span></b></h3>
        </div>
        <div class="card-body rounded-0">
            <div class="container-fluid">
                <fieldset>
                    <div class="row">
                        <div class="col-3 border bg-gradient-primary text-white">Patient Code</div>
                        <div class="col-8 border"><?= isset($code) ? $code : '' ?></div>
                        <div class="col-3 border bg-gradient-primary text-white">Patient Fullname</div>
                        <div class="col-8 border"><?= isset($fullname) ? $fullname : '' ?></div>
                        <div class="col-3 border bg-gradient-primary text-white">Gender</div>
                        <div class="col-8 border"><?= isset($gender) ? $gender : '' ?></div>
                        <div class="col-3 border bg-gradient-primary text-white">Birthday</div>
                        <div class="col-8 border"><?= isset($dob) ? date("M d, Y", strtotime($dob)) : '' ?></div>
                        <div class="col-3 border bg-gradient-primary text-white">Address</div>
                        <div class="col-9 border"><?= isset($address) ? $address : '' ?></div>
                    </div>
                </fieldset>
                <div class="pt-5 row">
                    <?php if($_settings->userdata('type') == 1 or $_settings->userdata('type') == 3): ?>
                    <div class="col-md-6">
                        <div class="fcard card-outline card-info">
                            <div class="card-header">
                                <h3 class="card-title">Diagnosis & Treatment History</h3>
                                <div class="card-tools">
                                    <button class="btn btn-sm btn-primary" id="add_history" type="button"><i class="fa fa-plus"></i> Add Record</button>
                                </div>
                            </div>

                            <table class="table table-striped table-bordered">
                                <colgroup>
                                    <col width="20%">
                                    <col width="35%">
                                    <col width="25%">
                                    <col width="20%">
                                </colgroup>
                                <thead>
                                    <tr class="bg-gradient-dark">
                                        <th class="px-2 py-1">Date</th>
                                        <th class="px-2 py-1">Diagnosis</th>
                                        <th class="px-2 py-1">Doctor</th>
                                        <th class="px-2 py-1"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $history = $conn->query("SELECT * FROM `patient_history` where patient_id = '{$id}' order by unix_timestamp(date_created) asc");
                                        while($row = $history->fetch_assoc()):
                                    ?>
                                    <tr>
                                        <td class="px-2 py-1"><?= date("Y-m-d",strtotime($row['date_created'])) ?></td>
                                        <td class="px-2 py-1"><p class="m-0 truncate-1"><?= $row['diagnosis'] ?></p></td>
                                        <td class="px-2 py-1"><p class="m-0 truncate-1"><?= isset($doctors_arr[$row['doctor_id']]) ? $doctors_arr[$row['doctor_id']] : "N/A" ?></p></td>
                                        <td class='px-2 py-1 text-center'><a href="javascript:void(0)" data-id='<?= $row['id'] ?>' class="view_history text-dark"><i class="fa fa-eye text-dark"></i> View</a></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if($_settings->userdata('type') == 1 or $_settings->userdata('type') == 2): ?>
                    <div class="col-md-6">
                        <div class="fcard card-outline card-info">
                            <div class="card-header">
                                <h3 class="card-title">Admission History</h3>
                                <div class="card-tools">
                                    <button class="btn btn-sm btn-primary" id="add_admission" type="button"><i class="fa fa-plus"></i> Add Record</button>
                                </div>
                            </div>
                            
                            <table class="table table-striped table-bordered">
                                <colgroup>
                                    <col width="20%">
                                    <col width="35%">
                                    <col width="25%">
                                    <col width="20%">
                                </colgroup>
                                <thead>
                                    <tr class="bg-gradient-dark">
                                        <th class="px-2 py-1">Admission Date</th>
                                        <th class="px-2 py-1">Room ID</th>
                                        <th class="px-2 py-1">Date Discharge</th>
                                        <th class="px-2 py-1"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $admission = $conn->query("SELECT * FROM `admission_history` where patient_id = '{$id}' order by unix_timestamp(date_created) asc");
                                        while($row = $admission->fetch_assoc()):
                                    ?>
                                    <tr>
                                        <td class="px-2 py-1"><?= date("Y-m-d",strtotime($row['date_admitted'])) ?></td>
                                        <td class="px-2 py-1"><p class="m-0 truncate-1"><?= isset($room_arr[$row['room_id']]) ? $room_arr[$row['room_id']] : "N/A" ?></p></td>
                                        <td class="px-2 py-1"><?= isset($row['date_discharged']) && strtotime($row['date_discharged']) > 0 ? date("Y-m-d",strtotime($row['date_discharged'])) : "N/A" ?></td>
                                        <td class='px-2 py-1 text-center'><a href="javascript:void(0)" data-id='<?= $row['id'] ?>' class="view_admission text-dark"><i class="fa fa-eye text-dark"></i> View</a></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="pt-7 row">
                    <?php if($_settings->userdata('type') == 1 or $_settings->userdata('type') == 2): ?>
                    <div class="col-md-6">
                        <!-- Bills Table -->
                        <div class="fcard card-outline card-info">
                            <div class="card-header">
                                <h3 class="card-title">Billing</h3>
                                <div class="card-tools">
                                    <button class="btn btn-sm btn-primary" id="add_bill" type="button">Add Bill</button>
                                </div>
                            </div>

                            <table class="table table-striped table-bordered" id="bills-table">
                                <colgroup>
                                    <col width="20%">
                                    <col width="20%">
                                    <col width="20%">
                                    <col width="20%">
                                    <col width="20%">
                                </colgroup>
                                <thead>
                                    <tr class="bg-gradient-dark">
                                        <th class="px-2 py-1">Date</th>
                                        <th class="px-2 py-1">Amount Due</th>
                                        <th class="px-2 py-1">Amount Paid</th>
                                        <th class="hide px-2 py-1">Balance</th>
                                        <th class="px-2 py-1">Status</th>
                                        <th class="px-2 py-1"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $bill = $conn->query("SELECT * FROM `bills` where patient_id = '{$id}' ORDER BY date DESC");
                                        while($row = $bill->fetch_assoc()):
                                    ?>
                                    <tr>
                                        <td class="px-2 py-1"><?= date('Y-m-d',strtotime($row['date'])) ?></td>
                                        <td class="px-2 py-1"><?= number_format($row['amount_due'],2) ?></p></td>
                                        <td class="px-2 py-1"><?= number_format($row['amount_paid'],2) ?></td>
                                        <td class="hide px-2 py-1"><?= number_format($row['balance'],2) ?></td>
                                        <td class="px-2 py-1"><?= $row['status'] ?></td>
                                        <td class='px-2 py-1 text-center'><a href="javascript:void(0)" data-id='<?= $row['bill_id'] ?>' class="view_bill_btn text-dark"><i class="fa fa-eye text-dark"></i> View</a></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="col-md-6">
                        <!-- Vital Signs Table -->
                        <div class="fcard card-outline card-info">
                            <div class="card-header">
                                <h3 class="card-title">Vital Signs</h3>
                                <div class="card-tools">
                                    <button class="btn btn-sm btn-primary" id="add_vital" type="button">Add Vitals</button>
                                </div>
                            </div>

                            <table class="table table-striped table-bordered" id="vitals-table">
                                <colgroup>
                                    <col width="20%">
                                    <col width="20%">
                                    <col width="20%">
                                    <col width="20%">
                                    <col width="20%">
                                </colgroup>
                                <thead>
                                    <tr class="bg-gradient-dark">
                                        <th class="px-2 py-1">Date</th>
                                        <th class="px-2 py-1">Temp (°C)</th>
                                        <th class="px-2 py-1">Pulse</th>
                                        <th class="hide px-2 py-1">Resp</th>
                                        <th class="px-2 py-1">BP</th>
                                        <th class="px-2 py-1"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $v = $conn->query("SELECT * FROM `vital_signs` where patient_id = '{$id}' ORDER BY date DESC");
                                        while($r = $v->fetch_assoc()):
                                    ?>
                                    <tr>
                                        <td class="px-2 py-1"><?= date('Y-m-d',strtotime($r['date'])) ?></td>
                                        <td class="px-2 py-1"><?= $r['temperature'] ?></td>
                                        <td class="px-2 py-1"><?= $r['pulse'] ?></td>
                                        <td class="hide px-2 py-1"><?= $r['respiration'] ?></td>
                                        <td class="px-2 py-1"><?= $r['blood_pressure'] ?></td>
                                        <td class='px-2 py-1 text-center'><a href="javascript:void(0)" data-id='<?= $r['vital_id'] ?>' class="view_vital_btn text-dark"><i class="fa fa-eye text-dark"></i> View</a></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(function(){
        $('#add_history').click(function(){
            uni_modal("Add New Record","patients/manage_history.php?pid=<?= isset($id) ? $id : '' ?>",'mid-large')
        })
        $('#add_admission').click(function(){
            uni_modal("Add New Admission","patients/manage_admission.php?pid=<?= isset($id) ? $id : '' ?>",'mid-large')
        })
        $('.view_history').click(function(){
            uni_modal("Record Details","patients/view_history.php?id="+$(this).attr('data-id'),'mid-large')
        })
        $('.view_admission').click(function(){
            uni_modal("Admission Details","patients/view_admission.php?id="+$(this).attr('data-id'))
        })
    })
</script>

<script>
    // Bills and Vitals handlers
    $('#add_bill').click(function(){
        uni_modal('Add Bill','patients/manage_bill.php?patient_id=<?= $id ?>','mid-large');
    });
    $('.view_bill_btn').click(function(){
        uni_modal("Bill Details","patients/view_bill.php?id="+$(this).attr('data-id'),'mid-large')
    })

    $('#add_vital').click(function(){
        uni_modal('Add Vital','patients/manage_vital.php?patient_id=<?= $id ?>','mid-large');
    });
    $('.view_vital_btn').click(function(){
        uni_modal("Vital Signs Details","patients/view_vital.php?id="+$(this).attr('data-id'),'mid-large')
    })


    
    $(document).on('click','.edit_bill',function(){
        var id = $(this).attr('data-id');
        uni_modal('Edit Bill','patients/manage_bill.php?id='+id+'&patient_id=<?= $id ?>','mid-large');
    });
    $(document).on('click','.delete_bill',function(){
        var id = $(this).attr('data-id');
        _conf('Are you sure to delete this bill?','delete_bill', [id]);
    });
    function delete_bill(id){
        start_loader();
        $.ajax({
            url:'../classes/Master.php?f=delete_patient_bill',
            method:'POST',
            data:{id:id},
            dataType:'json',
            error:err=>{console.log(err); alert_toast('An error occured.','error'); end_loader();},
            success:function(resp){
                if(resp.status=='success') location.reload();
            }
        });
    }


    $(document).on('click','.edit_vital',function(){
        var id = $(this).attr('data-id');
        uni_modal('Edit Vital','patients/manage_vital.php?id='+id+'&patient_id=<?= $id ?>','mid-large');
    });
    $(document).on('click','.delete_vital',function(){
        var id = $(this).attr('data-id');
        _conf('Are you sure to delete this vital record?','delete_vital', [id]);
    });
    function delete_vital(id){
        start_loader();
        $.ajax({
            url:'../classes/Master.php?f=delete_patient_vital',
            method:'POST',
            data:{id:id},
            dataType:'json',
            error:err=>{console.log(err); alert_toast('An error occured.','error'); end_loader();},
            success:function(resp){
                if(resp.status=='success') location.reload();
            }
        });
    }

    // $(document).on('click','.view_vital_btn',function(){
    //     var id = $(this).attr('data-id');
    //     window.open('patients/view_vital.php?id='+id,'_blank');
    // });
</script>