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
<div class="row">
  <h3 class="col">Messages</h3>
  <p class="col text-end mb-1"><a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>create-message.php?stid=<?php echo $_GET['tid']; ?>"><i class="bi bi-file-plus"></i> Add a Message</a></p>
</div>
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
            <td scope="row"><?php echo $k + 1; ?></td>
            <td style="word-break: break-all;width:15%;"><?php echo $message['id']; ?></td>
            <td>
              <?php
              foreach ($message['content'] as $c) {
                echo $c['type'] . ': ' . $c['text']['value'] . '<br/>';
              }
              ?>
            </td>
            <td style="word-break: break-all;width:10%;"><?php echo empty($message['run_id']) ? 'Query':'Result'; ?></td>
            <td style="width:10%;"><?php echo date('d, M Y h:i A', $message['created_at']); ?></td>
            <td style="width:15%;">
              <?php if(empty($message['run_id'])):?>
              <a title="Make Run" class="btn btn-sm btn-dark" href="./runs/create-run.php?rtid=<?php echo $message['thread_id']; ?>&rmid=<?php echo $message['id'];?>"><i class="bi bi-bricks"></i></a>
              <?php endif; ?>
              <!--<a class="btn btn-sm btn-dark" href="./create-message.php?action=modify&tid=<?php //echo $message['thread_id']; ?>&id=<?php //echo $message['id']; ?>"><i class="bi bi-pencil-fill"></i></a>--> <a class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete?');" href="./messages.php?action=delete&id=<?php echo $message['id']; ?>&tid=<?php echo $message['thread_id']; ?>"><i class="bi bi-trash-fill"></i></a></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php
session_destroy();
include('footer.php');
