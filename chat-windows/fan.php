<?php
include('../header.php');
include '../vendor/autoload.php';
$_SESSION['validation'] = [];
if ($tempArray->num_rows < 1) {
  $_SESSION['validation']['param'] = 'Please create a thread first';
}

$threads = mysqli_fetch_all($tempArray, MYSQLI_ASSOC);
foreach ($threads as $thread) {
  if (!empty(json_decode($thread['tool_resources']))) {
    $tid = $thread['id'];
    break;
  } else {
    $tid = $thread['id'];
  }
}
if (isset($_POST['submit'])) {
  $message = trim($_POST['message']);
  if (empty($message)) {
    $_SESSION['validation']['param'] = 'Please enter message first';
  }
}
$files = $openai->list_files();
if (!empty($_SESSION['validation']['param'])):
  ?>
  <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['param']; ?></div>
<?php endif; ?>
<div class="card">
  <h5 class="card-header">File Analyzer Chat Window</h5>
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
        <label for="AssistantName" class="col-sm-2 col-form-label">Choose a Document</label>
        <div class="col-sm-10 p-0">
          <select id="doc" class="form-select shadow-none select2" name="doc">
            <option></option>
            <?php
            if (isset($files['data'])):
              foreach ($files['data'] as $file):
                ?>
                <option value="<?php echo basename($file['filename']); ?>"><?php echo basename($file['filename']); ?></option>

                <?php
              endforeach;
            endif;
            ?>
          </select>
          <div class="form-text">You may choose previous file or upload new file from below</div>
        </div>
      </div>
      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Choose File</label>
        <div class="p-0 col-10">
          <div class="input-group">
            <input type="file" id="fsr" class="form-control shadow-none" name="fsr" />
            <button id="clear-file" class="btn btn-dark">Clear File</button>
            <div id="file-val" class="form-text text-danger w-100"></div>
          </div>
        </div>
      </div>
      <div class="mb-3 row">
        <label for="AssistantName" class="col-sm-2 col-form-label">Tool Type</label>
        <div class="col-sm-10 p-0">
          <select id="type" class="form-select shadow-none select2" name="type">
            <option value="code_interpreter" selected="yes">Code Interpreter</option>
            <option value="file_search">File Search</option>
          </select>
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
<script>
  $(document).ready(function () {
    $('#doc').on('select2:select', function (e) {
      $('#fsr,#clear-file').attr('disabled', true);
    });

    $('#doc').on('select2:clear', function (e) {
      $('#fsr,#clear-file').attr('disabled', false);
    });

    $('#fsr').change(function () {
      $('#doc').select2({
        placeholder: 'Please choose a file',
        disabled: true,
        allowClear: true
      });
    });

    $('#clear-file').click(function (e) {
      e.preventDefault();
      $('#fsr').val(null);
      $('#doc').select2({
        placeholder: 'Please choose a file',
        disabled: false,
        allowClear: true
      });
    });

    $('.select2').select2({
      placeholder: 'Please choose a file',
      allowClear: true
    });

    $('#snd_msg').on('click', function (e) {
      e.preventDefault();
      var msg = $('#msg').val();
      if (msg.length < 10) {
        $('#answerBox').find('.validation-msg').remove();
        $('#answerBox').append('<p class="mt-2 validation-msg fw-bold">Please enter a question first</p>');
        var divHeight = $('#answerBox')[0].scrollHeight;
        document.getElementById('answerBox').scrollTo(0, divHeight);
        return false;
      }
      var tid = '<?php echo $tid; ?>';
      var doc = $('#doc').val();
      var type = $('#type').val();
      var formData = new FormData();
      formData.append('fsr', $('#fsr')[0].files[0]);
      formData.append('msg', msg);
      formData.append('tid', tid);
      formData.append('doc', doc);
      formData.append('type', type);
      formData.append('l', '<?php echo $_SERVER['PHP_SELF']; ?>');
      $.ajax({
        url: '<?php echo APP_URL; ?>data-s.php',
        type: 'post',
        context: this,
        processData: false,
        contentType: false,
        cache: false,
        data: formData,
        beforeSend: function () {
          $('#answerBox').find('.validation-msg').remove();
          $('#file-val').find('.validation-msg').remove();
          $('#answerBox').append('<p class="validation-msg mt-2 mb-1 fw-bold">Question: ' + msg + '</p>');
          var divHeight = $('#answerBox')[0].scrollHeight;
          document.getElementById('answerBox').scrollTo(0, divHeight);
          $('#answerBox').append('<img id="loader" width="70" src="../assets/images/loader.gif" alt="loading"/>');
          $(this).addClass('disabled');
          $('#msg').val('');
        },
        success: function (response) {
          $('#loader').remove();
          $(this).removeClass('disabled');
          var result = JSON.parse(response);
          if (result.error) {
            $('#file-val').html('<p class="validation-msg">' + result.msg + '</p>');
            $('#answerBox').append('<p class="validation-msg text-danger">' + result.msg + '</p>');
            return false;
          }
          $('#answerBox').append(result.msg);
          var divHeight = $('#answerBox')[0].scrollHeight;
          document.getElementById('answerBox').scrollTo(0, divHeight);
        }
      });
    });
  });

</script>
<?php
session_destroy();
include('../footer.php');
