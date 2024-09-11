<?php
include('../header.php');
$button_text = 'Run Thread';
$_SESSION['validation'] = $theRun = [];
if (isset($_GET['action'])) {
  if ($_GET['action'] == 'modify') {
    $button_text = 'Update Run';
    $rid = trim($_GET['id']);
    $tid = trim($_GET['tid']);
    $theRun = $openai->get_run($tid, $rid);
  }
}
if (isset($_POST['submit'])) {
  $thread_str = trim($_POST['thread_id']);
  if (empty($thread_str)) {
    $_SESSION['validation']['thread'] = 'Thread required for run';
  }
  $thread = filter_var($thread_str, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

  $assistant_str = trim($_POST['assistant_id']);
  if (empty($assistant_str)) {
    $_SESSION['validation']['assistant'] = 'Assistant required for run';
  }
  $assistant = filter_var($assistant_str, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

  if (empty(array_filter($_SESSION['validation']))) {
    if (strpos($_SERVER['HTTP_REFERER'], 'modify') !== false) {
      $run_id = $_POST['id'];
      $data = $openai->modify_run(
              $thread,
              $run_id
      );
      $msg = 'updated';
    } else {
      $msg_id = $_POST['additional_messages'];
      $message = $openai->get_message($thread, $msg_id);
      $role = $content = '';
      if (isset($message['role'])) {
        $role = $message['role'];
      }
      if (isset($message['content'][0])) {
        $content = $message['content'][0]['text']['value'];
      }
      $data = $openai->create_run(
              $thread,
              $assistant,
              $role,
              $content
      );
      $msg = 'created';
    }

    if (!empty($data['id'])) {
      $_SESSION['response']['msg'] = 'Run ' . $msg . ' successfully, RunID <strong>' . $data['id'] . '</strong>';
      echo '<script> location.replace("./list.php?action=display&tid=' . $data['thread_id'] . '"); </script>';
      die;
    }
  }
}
$assistants = $openai->list_assistants();
?>
<div class="card">
  <h5 class="card-header"><?php echo $button_text; ?> Run</h5>
  <div class="card-body">
    <form action="" method="POST">
      <div class="mb-3 row">
        <label for="AssistantName" class="col-sm-2 col-form-label">Thread</label>
        <div class="col-sm-10">
          <select class="form-select shadow-none select2 select2-thread" name="thread_id">
            <option></option>
            <?php foreach ($tempArray as $thread): ?>
              <option value="<?php echo $thread['id']; ?>" <?php echo select_val('thread_id', $thread['id'], $theRun); ?>><?php echo $thread['id']; ?></option>
            <?php endforeach; ?>
          </select>

          <?php if (!empty($_SESSION['validation']['thread'])): ?>
            <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['thread']; ?></div>
          <?php endif; ?>
        </div>
      </div>

      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Assistants</label>
        <div class="col-sm-10">
          <select class="form-select shadow-none select2 select2-assistant" name="assistant_id">
            <option></option>
            <?php foreach ($assistants as $assistant): ?>
              <option value="<?php echo $assistant['id']; ?>" <?php echo select_val('assistant_id', $assistant['id'], $theRun); ?>><?php echo $assistant['name']; ?></option>
            <?php endforeach; ?>
          </select>
          <?php if (!empty($_SESSION['validation']['assistant'])): ?>
            <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['assistant']; ?></div>
          <?php endif; ?>
        </div>
      </div>

      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Additional Messages</label>
        <div class="col-sm-10">
          <select id="additional_messages" class="form-select shadow-none " name="additional_messages">
          </select>
        </div>
      </div>


      <?php if (isset($theRun['status'])): ?>
        <div class="mb-3 row">
          <label class="col-sm-2 col-form-label">Info</label>
          <div class="col-sm-10">
            <p>Status: <?php echo $theRun['status']; ?></p>
            <p>Error: <?php
              echo (!empty($theRun['last_error'])) ? $theRun['last_error']['code'] . '=' . $theRun['last_error']['message']
                        : '';
              ?></p>
          </div>
        </div>
      <?php endif; ?>

      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label"></label>
        <div class="col-sm-10">
          <input name="id" type="hidden" value="<?php
          echo text_val('id', $theRun);
          ?>">
          <input name="submit" type="submit" class="btn btn-dark" value="<?php echo $button_text; ?>">
        </div>
      </div>
    </form>
  </div>
</div>
<script>
  $(document).ready(function () {

    $('.select2-thread').select2({
      placeholder: 'Please choose a thread',
      allowClear: true
    });
    $('.select2-assistant').select2({
      placeholder: 'Please choose a assistant',
      allowClear: true
    });
    $('#additional_messages').select2({
      disabled: true
    });
    $('.select2-thread').on('select2:select', function (e) {
      var resource = e.params.data;
      jQuery.ajax({
        url: '<?php echo APP_URL; ?>data-s.php',
        type: 'post',
        context: this,
        dataType: 'json',
        cache: false,
        data: {
          thid: resource.id
        },
        beforeSend: function () {
          $('#additional_messages').select2({
            disabled: true,
            placeholder: 'Loading options...'
          });
        },
        success: function (response) {
          $('#additional_messages').val(null).empty().select2('destroy');
          var option = [];
          var result = response.data;
          for (var i = 0; i < result.length; i++) {
            if (result[i].role === 'user') {
              var fulltext = '';
              if (result[i].content[0] !== 'undefined') {
                fulltext = result[i].content[0].text.value;
              }
              option.push({id: result[i].id, text: fulltext.substring(0, 50)});
            }
          }
          option.unshift({id: '', text: ''});
          $('#additional_messages').select2({
            data: option,
            placeholder: 'Please choose a message',
            allowClear: true,
            disabled: false
          });
          <?php 
          if (isset($_GET['rmid'])):
            $rmid = trim($_GET['rmid']);
          ?>
          $('#additional_messages').val('<?php echo $rmid; ?>').trigger('change');
          <?php endif; ?>
        },
        error: function (xmlhttprequest, textstatus, message) {

        }
      });
    });
    
  <?php 
  if (isset($_GET['rtid'])):
  $rtid = trim($_GET['rtid']);
  ?>
    var data1 = {
      "id": '<?php echo $rtid; ?>',
      "text": '<?php echo $rtid; ?>'
    };
    $('.select2-thread').val('<?php echo $rtid; ?>').trigger('change');
    $('.select2-thread').trigger({
        type: 'select2:select',
        params: {
          data: data1
        }
    });
<?php endif; ?>
  
<?php if (isset($_POST['submit'])): ?>
      $('.select2-thread').val('<?php echo $_POST['thread_id']; ?>').trigger('change');
      $('.select2-assistant').val('<?php echo $_POST['assistant_id']; ?>').trigger('change');
<?php endif; ?>
  });
</script>
<?php
session_destroy();
include('../footer.php');
