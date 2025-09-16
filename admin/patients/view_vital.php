<?php
require_once('../../config.php');
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT v.*, p.fullname as patient 
                         FROM `vital_signs` v 
                         INNER JOIN `patient_list` p ON v.patient_id = p.id 
                         WHERE v.vital_id = '{$_GET['id']}'");
    if($qry->num_rows > 0){
        $res = $qry->fetch_array();
        foreach($res as $k => $v){
            if(!is_numeric($k))
                $$k = $v;
        }
    }
}
?>
<style>
    #uni_modal .modal-footer{
        display:none;
    }
</style>
<div class="container-fluid" id="vital-details">
    <dl>
        <dt class="text-primary"><b>Patient</b></dt>
        <dd class="pl-4"><?= isset($patient) && !empty($patient) ? $patient : 'N/A' ?></dd>
        <dt class="text-primary"><b>Date</b></dt>
        <dd class="pl-4"><?= isset($date) ? date("M d, Y", strtotime($date)) : 'N/A' ?></dd>
        <dt class="text-primary"><b>Temperature</b></dt>
        <dd class="pl-4"><?= isset($temperature) ? $temperature.' °C' : 'N/A' ?></dd>
        <dt class="text-primary"><b>Blood Pressure</b></dt>
        <dd class="pl-4"><?= isset($blood_pressure) ? $blood_pressure.' mmHg' : 'N/A' ?></dd>
        <dt class="text-primary"><b>Pulse Rate</b></dt>
        <dd class="pl-4"><?= isset($pulse) ? $pulse.' bpm' : 'N/A' ?></dd>
        <dt class="text-primary"><b>Respiration Rate</b></dt>
        <dd class="pl-4"><?= isset($respiration) ? $respiration.' breaths/min' : 'N/A' ?></dd>
        <dt class="text-primary"><b>Remarks</b></dt>
        <dd class="pl-4"><?= isset($remarks) && !empty($remarks) ? $remarks : 'N/A' ?></dd>
    </dl>
    <div class="col-12 text-right">
        <button class="btn btn-dark btn-flat btn-sm" type="button" id="print_vital" data-id="<?= isset($vital_id) && !empty($vital_id) ? $vital_id : '' ?>"><i class="fa fa-print"></i> Print</button>
        <button class="btn btn-success btn-flat btn-sm" type="button" id="download_vital"><i class="fa fa-download"></i> Download</button>
        <button class="btn btn-danger btn-flat btn-sm" id="delete_vital"><i class="fa fa-trash"></i> Delete</button>
        <button class="btn btn-primary btn-flat btn-sm" id="edit_vital"><i class="fa fa-edit"></i> Edit</button>
        <button class="btn btn-secondary btn-flat btn-sm" type="button" data-dismiss='modal'><i class="fa fa-times"></i> Close</button>
    </div>
</div>

<script>
    $(function(){
        $('#uni_modal #delete_vital').click(function(){
            _conf("Are you sure to delete this vital record?",'delete_vital',['<?= isset($vital_id) ? $vital_id : '' ?>'])
        })
        $('#edit_vital').click(function(){
            uni_modal("Edit Vital Signs","patients/manage_vital.php?patient_id=<?= isset($patient_id) ? $patient_id : '' ?>&id=<?= isset($vital_id) ? $vital_id : '' ?>",'mid-large')
        })

        // Print Vital Record
        // $('#print_vital').click(function(){
        //     var printContents = document.getElementById('vital-details').innerHTML;
        //     var originalContents = document.body.innerHTML;
        //     document.body.innerHTML = "<h3 class='text-center'>Vital Signs Record</h3>" + printContents;
        //     window.print();
        //     document.body.innerHTML = originalContents;
        //     location.reload();
        // });

        $(document).on('click','#print_vital',function(){
            var id = $(this).attr('data-id');
            window.open('patients/print_vital.php?id='+id,'_blank');
        });

        // Download Vital Record (as text/HTML)
        $('#download_vital').click(function(){
            var content = document.getElementById('vital-details').innerText;
            var blob = new Blob([content], { type: "text/plain;charset=utf-8" });
            var link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = "vital_<?= isset($vital_id) ? $vital_id : 'record' ?>.txt";
            link.click();
        });
    })

    function delete_vital($id){
        start_loader();
        $.ajax({
            url:_base_url_+"classes/Master.php?f=delete_patient_vital",
            method:"POST",
            data:{id: $id},
            dataType:"json",
            error:err=>{
                console.log(err)
                alert_toast("An error occured.",'error');
                end_loader();
            },
            success:function(resp){
                if(typeof resp== 'object' && resp.status == 'success'){
                    location.reload();
                }else{
                    alert_toast("An error occured.",'error');
                    end_loader();
                }
            }
        })
    }
</script>
