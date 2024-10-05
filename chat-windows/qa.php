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
        <div id="answerBox" class="col-sm-10 border border-info-subtle rounded-1 pb-4" style="min-height:200px;max-height: 300px;overflow-y: scroll;position: relative;">
          
        </div>
      </div>
      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Your Message</label>
        <div class="col-sm-10 p-0">
          <textarea id="msg" class="form-control shadow-none" name="message" placeholder="Please write question & Hit Send button"></textarea>
        </div>
      </div>
      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label"></label>
        <div class="col-sm-2 p-0">
          <button id="snd_msg" type="submit" class="btn btn-dark"><i class="bi bi-send"></i> Send</button>
        </div>
      </div>
    </form>
  </div>
</div>
<script src="<?php echo APP_URL; ?>assets/js/markdown/marked.min.js"></script>
<script>
  $(document).ready(function () {
    $('#snd_msg').on('click', function (e) {
      e.preventDefault();
      var msg = $('#msg').val();
      if(msg.length < 10){
        $('#answerBox').find('.validation-msg').remove();
        $('#answerBox').append('<p class="mt-2 validation-msg fw-bold">Please enter a question first</p>');
        var divHeight = $('#answerBox')[0].scrollHeight;
        document.getElementById('answerBox').scrollTo(0, divHeight);
        return false;
      }
      var tid = '<?php echo $tid;?>';
      $.ajax({
        url: '<?php echo APP_URL; ?>data-s.php',
        type: 'post',
        context: this,
        dataType: 'json',
        cache: false,
        data: {
          msg: msg,
          tid: tid,
          l:'<?php echo $_SERVER['PHP_SELF'];?>'
        },
        beforeSend: function () {
          $('#answerBox').find('.validation-msg').remove();
          $('#answerBox').append('<p class="mt-2 mb-1 fw-bold">Question: '+msg+'</p>');
          var divHeight = $('#answerBox')[0].scrollHeight;
          document.getElementById('answerBox').scrollTo(0, divHeight);
          $('#answerBox').append('<img id="loader" width="70" src="../assets/images/loader.gif" alt="loading"/>');
          $(this).addClass('disabled');
          $('#msg').val('');
        },
        success: function (response) {
          $('#loader').remove();
          $('#answerBox').append('<div>'+response.msg+'</div><a id="markdown-it" class="btn btn-sm btn-dark" href="#">MarkedDown</a>');
          var divHeight = $('#answerBox')[0].scrollHeight;
          document.getElementById('answerBox').scrollTo(0, divHeight);
          $(this).removeClass('disabled');
        }
      });
    });
    $('body').on('click','#markdown-it',function(e){
      e.preventDefault();
      var content = $(this).prev().html();
      $(this).prev().html(marked.parse(content));
    });
  });
</script>
<?php
session_destroy();
include('../footer.php');
