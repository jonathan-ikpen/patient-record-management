
<?php
require_once('../../config.php');
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT * FROM `vital_signs` where vital_id = '{$_GET['id']}'");
    if($qry->num_rows > 0){
        $res = $qry->fetch_array();
        foreach($res as $k => $v){
            if(!is_numeric($k))
            $$k = $v;
        }
    }
}
?>
<style>.modal-body .form-group{margin-bottom:.7rem}</style>
<div class="container-fluid">
    <form action="" id="vital-form">
        <input type="hidden" name="vital_id" value="<?php echo isset($vital_id) ? $vital_id : '' ?>">
        <input type="hidden" name="patient_id" value="<?php echo isset($_GET['patient_id']) ? $_GET['patient_id'] : (isset($patient_id)?$patient_id:'') ?>">
        <div class="form-group">
            <label>Date</label>
            <input type="datetime-local" name="date" class="form-control" value="<?php echo isset($date) ? date('Y-m-d\TH:i',strtotime($date)) : '' ?>">
        </div>
        <div class="form-group">
            <label>Temperature (°C)</label>
            <input type="number" step="0.1" name="temperature" class="form-control" value="<?php echo isset($temperature)?$temperature:'' ?>">
        </div>
        <div class="form-group">
            <label>Pulse (bpm)</label>
            <input type="number" name="pulse" class="form-control" value="<?php echo isset($pulse)?$pulse:'' ?>">
        </div>
        <div class="form-group">
            <label>Respiration (breaths/min)</label>
            <input type="number" name="respiration" class="form-control" value="<?php echo isset($respiration)?$respiration:'' ?>">
        </div>
        <div class="form-group">
            <label>Blood Pressure</label>
            <input type="text" name="blood_pressure" class="form-control" value="<?php echo isset($blood_pressure)?$blood_pressure:'' ?>">
        </div>
        <div class="d-flex justify-content-end">
            <button class="hide btn btn-primary mr-2" type="submit">Save</button>
            <button class="hide btn btn-secondary mr-2" type="button" id="print-vital">Print</button>
            <button class="hide btn btn-success" type="button" id="download-vital">Download</button>
        </div>
    </form>
</div>
<script>
$('#vital-form').submit(function(e){
    e.preventDefault();
    start_loader();
    $.ajax({
        url:'../classes/Master.php?f=save_patient_vital',
        data:$(this).serialize(),
        method:'POST',
        dataType:'json',
        error:err=>{
            console.log(err)
            alert_toast('An error occured.','error');
            end_loader();
        },
        success:function(resp){
            if(resp.status=='success'){
                location.reload();
            }else{
                alert_toast('An error occured.','error');
                end_loader();
            }
        }
    })
});
$('#print-vital').click(function(){
    var id = $('input[name="vital_id"]').val();
    var patient = $('input[name="patient_id"]').val();
    var url = 'view_vital.php?id='+id+'&patient_id='+patient;
    window.open(url,'_blank');
});
$('#download-vital').click(function(){
    var id = $('input[name="vital_id"]').val();
    var patient = $('input[name="patient_id"]').val();
    var url = 'view_vital.php?id='+id+'&patient_id='+patient+'&download=1';
    window.open(url,'_blank');
});
</script>
