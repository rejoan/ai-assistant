<?php
include('header.php');
$button_text = 'Create';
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
  $thread_str = trim($_POST['thread']);
  if (empty($thread_str)) {
    $_SESSION['validation']['thread'] = 'Thread required for message';
  } else {
    $_SESSION['validation']['thread'] = '';
  }
  $thread = filter_var($thread_str, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

  if (empty(array_filter($_SESSION['validation']))) {
    if (strpos($_SERVER['HTTP_REFERER'], 'modify') !== false) {
      $thr_id = $_POST['thr_id'];
      $msg_id = $_POST['msg_id'];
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
      echo '<script> location.replace("'.'./messages.php?action=display&tid=' . $data['thread_id'].'"); </script>';
      die;
    }
  }
}
if (!file_exists($filename)) {
  $_SESSION['response']['msg'] = 'Please create a <a href="./threads.php">thread</a> first';
  echo '<script> location.replace("./messages.php"); </script>';
  die;
}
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
              echo isset($message) ? $message['content'][0]['text']['value'] : '';
              ?></textarea>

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
            <select class="form-select shadow-none select2" name="thread">
              <option></option>
              <?php if (isset($tempArray['threads'])): ?>
                <?php foreach ($tempArray['threads'] as $thread): ?>
                  <option value="<?php echo $thread['id']; ?>" <?php
                  if (isset($message)) {
                    echo $message['thread_id'] == $thread['id'] ? 'selected="selected"'
                              : '';
                  }
                  ?>><?php echo $thread['id']; ?></option>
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
            <input name="msg_id" type="hidden" value="<?php
            echo isset($message) ? $message['id'] : '';
            ?>">
            <input name="thr_id" type="hidden" value="<?php
            echo isset($message) ? $message['thread_id'] : '';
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
  });
</script>
<?php
include('footer.php');
