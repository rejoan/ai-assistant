<?php
include('../header.php');
include '../vendor/autoload.php';
$_SESSION['validation'] = [];

if ($tempArray->num_rows < 1) {
  $_SESSION['validation']['param'] = 'Please create a thread first';
}

$threads = mysqli_fetch_all($tempArray,MYSQLI_ASSOC);
foreach($threads as $thread){
  if(empty(json_decode($thread['tool_resources']))){
    $tid = $thread['id'];
    break;
  }else{
    $tid = $thread['id'];
  }
}
if (isset($_POST['submit'])) {
  $message = trim($_POST['message']);
  if (empty($message)) {
    $_SESSION['validation']['param'] = 'Please enter message first';
  }
//  $additional_messages = [];
//  if (empty(array_filter($_SESSION['validation']))) {
//
//  }
}

if (!empty($_SESSION['validation']['param'])):
  ?>
  <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['param']; ?></div>
<?php endif; ?>
<div class="card">
  <h5 class="card-header">Question & Answer Chat Window</h5>
  <div class="card-body">
    <form action="" method="POST" enctype="multipart/form-data">
      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Answer</label>
        <div id="answerBox" class="col-sm-10 bg-light border border-info-subtle rounded-1" style="min-height:100px;">
          <img style="display: none;" width="100" src="../assets/images/loader.gif" alt="loading"/>
        </div>
      </div>
      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Your Message</label>
        <div class="col-sm-10 p-0">
          <textarea id="msg" class="form-control shadow-none" name="message"></textarea>
        </div>
      </div>
      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label"></label>
        <div class="col-sm-10">
          <input id="snd_msg" name="submit" type="submit" class="btn btn-dark" value="Send">
        </div>
      </div>
    </form>
  </div>
</div>
<script>
  $(document).ready(function () {
    $('#snd_msg').on('click', function (e) {
      e.preventDefault();
      var msg = $('#msg').val();
      var tid = '<?php echo $tid;?>';
      $.ajax({
        url: '<?php echo APP_URL; ?>data-s.php',
        type: 'post',
        context: this,
        dataType: 'json',
        cache: false,
        data: {
          msg: msg,
          tid: tid
        },
        beforeSend: function () {
          $('#answerBox').append('Question: '+msg);
          $('#answerBox img').show();
          $(this).addClass('disabled');
        },
        success: function (response) {
          $('#msg').val('');
          $('#answerBox').text(response.msg);
          $(this).removeClass('disabled');
        }
      });
    });
  });

</script>
<?php
session_destroy();
include('../footer.php');
