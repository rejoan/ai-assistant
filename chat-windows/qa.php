<?php
include('../header.php');
$message = '';
if (isset($_POST['submit'])) {
  $message = $_POST['message'];
        $meta = [];
      if (!empty($msg_id)) {
        if (isset($message['role'])) {
          $role = $message['role'];
        }
        if (isset($message['content'][0])) {
          $content = $message['content'][0]['text']['value'];
        }
        $meta = ['query_msg' => $msg_id];
      }
}
?>
<div class="card">
  <h5 class="card-header">Question & Answer Chat Window</h5>
  <div class="card-body">
    <form action="" method="POST" enctype="multipart/form-data">
      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Answer</label>
        <div class="col-sm-10 bg-light border border-info-subtle rounded-1" style="height:100px;">
          <?php
          if(!empty($message)){
            echo 'Question : '.$message;
          }
          ?>
        </div>
      </div>
      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Your Message</label>
        <div class="col-sm-10 p-0">
          <textarea class="form-control shadow-none" name="message"></textarea>
        </div>
      </div>
      <input type="hidden" name="tid" value="Send">
      <input type="hidden" name="aid" value="Send">
      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label"></label>
        <div class="col-sm-10">
          <input name="submit" type="submit" class="btn btn-dark" value="Send">
        </div>
      </div>
    </form>
  </div>
</div>

<?php
session_destroy();
include('../footer.php');
