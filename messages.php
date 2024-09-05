<?php
include('header.php');
if (isset($_GET['action'])) {
  $tid = trim($_GET['tid']);
  if ($_GET['action'] == 'delete') {
    $mid = trim($_GET['id']);
    $data = $openai->remove_message($tid, $mid);
    $_SESSION['response']['msg'] = 'Message deleted successfully, MessageID <strong>' . $data['id'] . '</strong>';
    echo '<script> location.replace("./messages.php?action=display&tid=' . $tid . '"); </script>';
    die;
  }
  $messages = $openai->list_messages($tid);
  if (!empty($messages['error'])) {
    $_SESSION['response']['msg'] = $messages['error']['message'];
  }
}
?>
<div class="col-sm-12 mx-auto">
  <?php if (isset($_SESSION['response']['msg'])): ?>
    <div class="alert alert-info"><?php echo $_SESSION['response']['msg']; ?></div>
  <?php endif; ?>
  <p><a class="btn btn-dark" href="<?php echo APP_URL; ?>create-message.php?stid=<?php echo $_GET['tid']; ?>"><i class="bi bi-file-plus"></i> New Message</a></p>
  <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr class="text-center">
          <th scope="col">SR</th>
          <th scope="col">MessageID</th>
          <th scope="col">Message</th>
          <th scope="col">Info</th>
          <th scope="col">Created</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (isset($messages['data'])): ?>
          <?php foreach ($messages['data'] as $k => $message):
            ?>
            <tr>
              <td scope="row"><?php echo $k+1; ?></td>
              <td style="word-break: break-all;width:15%;"><?php echo $message['id']; ?></td>
              <td>
                <?php
                foreach ($message['content'] as $c) {
                  echo $c['type'] . ': ' . $c['text']['value'] . '<br/>';
                }
                ?>
              </td>
              <td style="word-break: break-all;width:20%;"><?php echo $message['assistant_id'].'<br/>'.$message['role'].'<br/>'.$message['run_id']; ?></td>
              <td style="width:10%;"><?php echo date('d, M Y h:i A', $message['created_at']); ?></td>
              <td style="width:10%;"><a class="btn btn-sm btn-dark" href="./create-message.php?action=modify&tid=<?php echo $message['thread_id']; ?>&id=<?php echo $message['id']; ?>"><i class="bi bi-pencil-fill"></i></a> <a class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete?');" href="./messages.php?action=delete&id=<?php echo $message['id']; ?>&tid=<?php echo $message['thread_id']; ?>"><i class="bi bi-trash-fill"></i></a></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
session_destroy();
include('footer.php');