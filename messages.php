<?php
include('header.php');
$q = '&q=yes';
$qurl = '';
if (isset($_GET['action'])) {
  $tid = trim($_GET['tid']);
  if ($_GET['action'] == 'delete') {
    $mid = trim($_GET['id']);
    if (isset($_GET['q'])) {
      $qurl = '&q=yes';
    }
    $data = $openai->remove_message($tid, $mid);
    $_SESSION['response']['msg'] = 'Message deleted successfully, MessageID <strong>' . $data['id'] . '</strong>';
    echo '<script> location.replace("./messages.php?action=display&tid=' . $tid . $qurl . '"); </script>';
    die;
  }
  $messages = $openai->list_messages($tid);
  $msgText = 'Questions';
  if (isset($_GET['q'])) {
    $q = '';
    $qurl = '&q=yes';
    $msgText = 'Messages';
    if (!isset($messages['data'])) {
      return;
    }
    $msgs = $messages['data'];
    $textArr = [];
    foreach ($msgs as $key => $val) {
      if ($val['role'] == 'user') {
        $textArr[$val['id']] = $val['content']['0']['text']['value'];
      }
    }
    $runs = $openai->list_runs($tid);
    $runArr = [];
    foreach ($runs['data'] as $k => $run) {
      if (isset($run['metadata']['query_msg'])) {
        $runArr[] = $run['metadata']['query_msg'];
      }
    }
    $runsMessages = array_filter($runArr);

    $duplicates = array_intersect($textArr, array_unique(array_diff_assoc($textArr, array_unique($textArr))));
    $commonMsg = array_intersect(array_keys($duplicates), $runsMessages);
    $commonMsgFinal = array_flip($commonMsg);
    $excludedMsg = array_diff_key($duplicates, $commonMsgFinal);
    $filterMsg = array_diff_assoc($textArr, $excludedMsg);
    if (count($excludedMsg) > 0) {//remove duplicate messages sometimes create when run thread
      foreach ($excludedMsg as $mid => $txt) {
        $openai->remove_message($tid, $mid);
      }
    }
  }
  if (!empty($messages['error'])) {
    $_SESSION['response']['msg'] = $messages['error']['message'];
  }
}
?>
<div class="row">
  <h3 class="col">Messages</h3>
  <p class="col text-end mb-1">
    <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>messages.php?action=display&tid=<?php echo $_GET['tid'] . $q; ?>"><i class="bi bi-list"></i> <?php echo $msgText; ?></a>
  </p>
  <p class="col text-end mb-1"><a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>create-message.php?stid=<?php echo $_GET['tid']; ?>"><i class="bi bi-file-plus"></i> Add a Message</a></p>
</div>
<div class="table-responsive">
  <form action="" method="POST">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr class="text-center">
          <th scope="col">SR</th>
          <th scope="col">MessageID</th>
          <?php if (!isset($_GET['q'])): ?>
            <th scope="col">Question</th>
          <?php endif; ?>
          <th scope="col">Message</th>
          <th scope="col">Created</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>

      <tbody>

        <?php
        if (isset($messages['data'])):
          $k = 1;
          foreach ($messages['data'] as $message):
            if (isset($_GET['q'])) {
              if (!empty($message['run_id'])) {
                continue;
              }
            } else {
              if (empty($message['run_id'])) {
                continue;
              }
            }
            ?>
            <tr>
              <td scope="row"><?php echo $k; ?></td>
              <td style="word-break: break-all;width:10%;"><?php echo $message['id']; ?></td>
              <?php if (!isset($_GET['q'])): ?>
                <td style="word-break: break-all;width:15%;">
                  <?php
                  if (isset($tid)) {
                    $theRun = $openai->get_run($tid, $message['run_id']);
                    $theMsg = (!empty($theRun['metadata']['query_msg'])) ? $theRun['metadata']['query_msg']
                              : '';
                    echo $theMsg;
                  }
                  ?>
                </td>
              <?php endif; ?>
              <td>
                <?php
                foreach ($message['content'] as $c) {
                  echo $c['type'] . ': ' . $c['text']['value'] . '<br/>';
                }
                ?>
              </td>
              <td style="width:10%;"><?php echo date('d, M Y h:i A', $message['created_at']); ?></td>
              <td style="width:10%;">
                <?php if (empty($message['run_id'])): ?>
                  <a title="Make Run" class="btn btn-sm btn-dark" href="./runs/create-run.php?rtid=<?php echo $message['thread_id']; ?>&rmid=<?php echo $message['id']; ?>"><i class="bi bi-bricks"></i></a>
                <?php endif; ?>
                <a class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete?');" href="./messages.php?action=delete&id=<?php echo $message['id']; ?>&tid=<?php echo $message['thread_id'] . $qurl; ?>"><i class="bi bi-trash-fill"></i></a></td>
            </tr>
            <?php
            $k++;
          endforeach;
          ?>
        <?php endif; ?>
      </tbody>
    </table>
  </form>
</div>
<?php
session_destroy();
include('footer.php');
