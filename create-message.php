<?php
include('header.php');
$button_text = 'Create';
$message = $_SESSION['validation'] = [];
if (isset($_GET['action'])) {
  if ($_GET['action'] == 'modify') {
    $button_text = 'Update';
    $mid = trim($_GET['id']);
    $tid = trim($_GET['tid']);
    $message = $openai->get_message($tid, $mid);
  }
}
$edit = isset($message['attachments'][0]) ? $message['attachments'][0] : '';
$tools_type = isset($message['attachments'][0]['tools'][0]) ? $message['attachments'][0]['tools'][0]
          : '';

if (isset($_POST['submit'])) {
  $content_str = trim($_POST['content']);
  if (empty($content_str)) {
    $_SESSION['validation']['content'] = 'Please enter content for message';
  }
  $content = filter_var($content_str, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
  $thread_str = trim($_POST['thread_id']);
  if (empty($thread_str)) {
    $_SESSION['validation']['thread'] = 'Thread required for message';
  }
  $thread = filter_var($thread_str, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
  $attachments = [];
  $file_id = '';
  $tool_type = [];
  if (isset($_POST['file_id'])) {
    $file_id = trim($_POST['file_id']);
    $tool_type = trim($_POST['tool_type']);
    if (!empty($file_id)) {
      if (empty($tool_type)) {
        $_SESSION['validation']['tool_type'] = 'Tools type required if file selected';
      }
    }
  }
  if (empty(array_filter($_SESSION['validation']))) {
    if (strpos($_SERVER['HTTP_REFERER'], 'modify') !== false) {
      $msg_id = $_POST['id'];
      $data = $openai->modify_message(
              $thread,
              $msg_id,
              $content,
              'user',
              $file_id,
              $tool_type
      );
      $msg = 'modified';
    } else {
      $data = $openai->add_message(
              $thread,
              $content,
              'user',
              $file_id,
              $tool_type
      );
      $msg = 'created';
    }

    if (isset($data['error'])) {
      $_SESSION['response']['msg'] = $data['error']['message'];
      echo '<script> location.replace("./messages.php?action=display&tid=' . $data['thread_id'] . '"); </script>';
      die;
    }
    if (isset($data['id'])) {
      $_SESSION['response']['msg'] = 'Message ' . $msg . ' successfully, MessageID <strong>' . $data['id'] . '</strong>';
      echo '<script> location.replace("./messages.php?action=display&tid=' . $data['thread_id'] . '&q=yes"); </script>';
      die;
    }
  }
}
$mcontent = isset($message['content'][0]['text']) ? $message['content'][0]['text']
          : $message;
$files = $openai->list_files();
?>
<div class="card">
  <h5 class="card-header"><?php echo $button_text; ?> Message</h5>
  <div class="card-body">
    <form action="" method="POST">
      <div class="mb-3 row">
        <label for="AssistantName" class="col-sm-2 col-form-label">Message Content*</label>
        <div class="col-sm-10">
          <textarea class="form-control shadow-none" placeholder="Ex: What is the great wall? mentioned in this book" name="content"><?php echo text_val('content', $mcontent); ?></textarea>

          <?php if (!empty($_SESSION['validation']['content'])): ?>
            <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['content']; ?></div>
          <?php else: ?>
            <div class="form-text">Provide content for your message</div>
<?php endif; ?>
        </div>
      </div>

      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Threads*</label>
        <div class="col-sm-10">
          <select class="form-select shadow-none select2" name="thread_id">
            <option></option>
            <?php foreach ($tempArray as $thread): ?>
              <option value="<?php echo $thread['id']; ?>" <?php echo select_val('thread_id', $thread['id'], $message); ?>><?php echo $thread['id']; ?></option>
          <?php endforeach; ?>
          </select>
          <?php if (!empty($_SESSION['validation']['thread'])): ?>
            <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['thread']; ?></div>
<?php endif; ?>
        </div>
      </div>

      <div class="mb-3 row">
        <label for="AssistantName" class="col-sm-2 col-form-label">Attach File</label>
        <div class="col-sm-10">
          <select class="form-select shadow-none select2" name="file_id">
            <option></option>
            <?php
            if (isset($files['data'])):
              foreach ($files['data'] as $file):
                $upFileName = explode('/', $file['filename']);
                ?>
                <option value="<?php echo $file['id']; ?>" <?php echo select_val('file_id', $file['id'], $edit); ?>><?php echo end($upFileName); ?></option>
              <?php endforeach; ?>
<?php endif; ?>

          </select>
        </div>
      </div>
      <div class="mb-3 row">
        <label for="AssistantName" class="col-sm-2 col-form-label">Tools for Attachment</label>
        <div class="col-sm-10">
          <select class="form-select shadow-none select2" name="tool_type">
            <option></option>
            <option value="code_interpreter"  <?php echo select_val('type', 'code_interpreter', $tools_type); ?>>Code Interpreter</option>
            <option value="file_search"  <?php echo select_val('type', 'file_search', $tools_type); ?>>File Search</option>
          </select>
          <?php if (!empty($_SESSION['validation']['tool_type'])): ?>
            <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['tool_type']; ?></div>
<?php endif; ?>
        </div>
      </div>

      <div class="mb-3 row">
        <p class="mb-1 text-danger">* Fields are mandatory.</p>
      </div>

      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label"></label>
        <div class="col-sm-10">
          <input name="id" type="hidden" value="<?php
                 echo text_val('id', $message);
                 ?>">
          <input name="submit" type="submit" class="btn btn-dark" value="<?php echo $button_text; ?>">
        </div>
      </div>
    </form>
  </div>
</div>
<script>
  $(document).ready(function () {
    $('.select2').select2({
      placeholder: 'Please choose',
      allowClear: true
    });
<?php if (isset($_GET['stid'])): ?>
      $('.select2').val('<?php echo $_GET['stid']; ?>').trigger('change');
<?php endif; ?>
  });
</script>
<?php
session_destroy();
include('footer.php');
