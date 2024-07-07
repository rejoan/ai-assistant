<?php
session_start();
require_once('./ChatGAssistant.php');
require_once('./config.php');

use ChatGPTA\ChatGAssistant;

if (isset($_POST['submit'])) {
  $content_str = trim($_POST['content']);
  if (empty($content_str)) {
    $_SESSION['validation']['content'] = 'Please enter content for message';
  } else {
    $_SESSION['validation']['content'] = '';
  }
  $content = filter_var($content_str, FILTER_SANITIZE_STRING);
  $thread_str = trim($_POST['thread']);
  if (empty($thread_str)) {
    $_SESSION['validation']['thread'] = 'Thread required for message';
  } else {
    $_SESSION['validation']['thread'] = '';
  }
  $thread = filter_var($thread_str, FILTER_SANITIZE_STRING);

  if (empty(array_filter($_SESSION['validation']))) {
    $openai = new ChatGAssistant(OPENAI_API_KEY);
    $data = $openai->add_message(
            $thread,
            $content
    );
    if (!empty($data['id'])) {
      $_SESSION['response']['msg'] = 'Message created successfully, MessageID <strong>' . $data['id'] . '</strong>';
      header('Location: ./messages.php?action=display&tid='.$thread);
      die;
    }
  }
}
$filename = './threads.json';
if (!file_exists($filename)) {
  $_SESSION['response']['msg'] = 'Please create a <a href="./threads.php">thread</a> first';
  header('Location: ./messages.php');
  die;
}
$tds = file_get_contents($filename);
$tempArray = json_decode($tds, true);

include('header.php');
?>
<div class="col-12 mx-auto">
  <?php if (!empty($_SESSION['response']['msg'])): ?>
    <div class="alert alert-info"><?php echo $_SESSION['response']['msg']; ?></div>
  <?php endif; ?>
  <form action="" method="POST">
    <div class="mb-3 row">
      <label for="AssistantName" class="col-sm-2 col-form-label">Message Content</label>
      <div class="col-sm-10">
        <input type="text" class="form-control shadow-none" name="content">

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
              <option value="<?php echo $thread['id']; ?>"><?php echo $thread['id']; ?></option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
        <?php if (!empty($_SESSION['validation']['thread'])): ?>
          <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['thread']; ?></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="mb-3 row">
      <input name="submit" type="submit" class="btn btn-dark btn-md" value="Create">
    </div>
  </form>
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
