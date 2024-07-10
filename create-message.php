<?php
include('header.php');
$button_text = 'Create';
$message = [];
if (isset($_GET['action'])) {
  if ($_GET['action'] == 'modify') {
    $button_text = 'Update';
    $mid = trim($_GET['id']);
    $tid = trim($_GET['tid']);
    $message = $openai->get_message($tid, $mid);
  }
}
if (isset($_POST['submit'])) {
  $content_str = trim($_POST['content']);
  if (empty($content_str)) {
    $_SESSION['validation']['content'] = 'Please enter content for message';
  } else {
    $_SESSION['validation']['content'] = '';
  }
  $content = filter_var($content_str, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
  $thread_str = trim($_POST['thread_id']);
  if (empty($thread_str)) {
    $_SESSION['validation']['thread'] = 'Thread required for message';
  } else {
    $_SESSION['validation']['thread'] = '';
  }
  $thread = filter_var($thread_str, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

  if (empty(array_filter($_SESSION['validation']))) {
    if (strpos($_SERVER['HTTP_REFERER'], 'modify') !== false) {
      $thr_id = $_POST['thread_id'];
      $msg_id = $_POST['id'];
      $response = $openai->modify_message(
              $thr_id,
              $msg_id,
              $content
      );
      $msg = 'modified';
    } else {
      $data = $openai->add_message(
              $thread,
              $content
      );
      $msg = 'created';
    }
    if (isset($data['id'])) {
      $_SESSION['response']['msg'] = 'Message ' . $msg . ' successfully, MessageID <strong>' . $data['id'] . '</strong>';
      echo '<script> location.replace("' . './messages.php?action=display&tid=' . $data['thread_id'] . '"); </script>';
      die;
    }
  }
}
$mcontent = isset($message['content'][0]['text']) ? $message['content'][0]['text']:$message;
?>
<div class="col-12 mx-auto">
  <?php if (!empty($_SESSION['response']['msg'])): ?>
    <div class="alert alert-info"><?php echo $_SESSION['response']['msg']; ?></div>
  <?php endif; ?>
  <div class="card">
    <h5 class="card-header"><?php echo $button_text; ?> Message</h5>
    <div class="card-body">
      <form action="" method="POST">
        <div class="mb-3 row">
          <label for="AssistantName" class="col-sm-2 col-form-label">Message Content</label>
          <div class="col-sm-10">
            <textarea class="form-control shadow-none" name="content"><?php
              echo text_val('content', $mcontent);?></textarea>

            <?php if (!empty($_SESSION['validation']['content'])): ?>
              <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['content']; ?></div>
            <?php else: ?>
              <div class="form-text">Provide content for your message</div>
            <?php endif; ?>
          </div>

        </div>


        <div class="mb-3 row">
          <label class="col-sm-2 col-form-label">Threads</label>
          <div class="col-sm-10">
            <select class="form-select shadow-none select2" name="thread_id">
              <option></option>
              <?php if (isset($tempArray['threads'])): ?>
                <?php foreach ($tempArray['threads'] as $thread): ?>
                  <option value="<?php echo $thread['id']; ?>" <?php echo select_val('thread_id', $thread['id'], $message); ?>><?php echo $thread['id']; ?></option>
                        <?php endforeach; ?>
                      <?php endif; ?>
            </select>
            <?php if (!empty($_SESSION['validation']['thread'])): ?>
              <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['thread']; ?></div>
            <?php endif; ?>
          </div>
        </div>
        <div class="mb-3 row">
          <label class="col-sm-2 col-form-label"></label>
          <div class="col-sm-10">
            <input name="id" type="hidden" value="<?php
            echo text_val('id', $message);
            ?>">
            <input name="thread_id" type="hidden" value="<?php
           echo text_val('thread_id', $message);
            ?>">
            <input name="submit" type="submit" class="btn btn-dark" value="<?php echo $button_text; ?>">
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<?php
session_destroy();
?>
<script>
  $(document).ready(function () {
    $('.select2').select2({
      placeholder: 'Please choose a thread',
      allowClear: true
    });
<?php if (isset($_GET['stid'])): ?>
      $('.select2').val('<?php echo $_GET['stid']; ?>').trigger('change');
<?php endif; ?>
  });
</script>
<?php
include('footer.php');
