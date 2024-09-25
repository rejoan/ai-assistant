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
        <th scope="col">Question</th>
        <th scope="col">Message</th>
        <th scope="col">Created</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (isset($messages['data'])): 
        $k = 1;foreach ($messages['data'] as $message):
          if(empty($message['run_id'])){
            continue;
          }
          ?>
          <tr>
            <td scope="row"><?php echo $k; ?></td>
            <td style="word-break: break-all;width:10%;"><?php echo $message['id']; ?></td>
            <td style="word-break: break-all;width:15%;">
              <?php
              if(isset($tid)){
                $theRun = $openai->get_run($tid, $message['run_id']);
                $theMsg = (!empty($theRun['metadata']['query_msg'])) ? $openai->get_message($tid,$theRun['metadata']['query_msg']):'';
                echo isset($theMsg['content'][0]['text']) ? $theMsg['content'][0]['text']['value'] : '';
              }
              ?>
            </td>
            <td>
              <?php
              foreach ($message['content'] as $c) {
                echo $c['type'] . ': ' . $c['text']['value'] . '<br/>';
              }
              ?>
            </td>
            <td style="width:10%;"><?php echo date('d, M Y h:i A', $message['created_at']); ?></td>
            <td style="width:10%;">
              <?php if(empty($message['run_id'])):?>
              <a title="Make Run" class="btn btn-sm btn-dark" href="./runs/create-run.php?rtid=<?php echo $message['thread_id']; ?>&rmid=<?php echo $message['id'];?>"><i class="bi bi-bricks"></i></a>
              <?php endif; ?>
              <!--<a class="btn btn-sm btn-dark" href="./create-message.php?action=modify&tid=<?php //echo $message['thread_id']; ?>&id=<?php //echo $message['id']; ?>"><i class="bi bi-pencil-fill"></i></a>--> <a class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete?');" href="./messages.php?action=delete&id=<?php echo $message['id']; ?>&tid=<?php echo $message['thread_id']; ?>"><i class="bi bi-trash-fill"></i></a></td>
          </tr>
        <?php $k++; endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php
session_destroy();
include('footer.php');
