<?php
session_start();
require_once('./ChatGAssistant.php');
require_once('./config.php');

use ChatGPTA\ChatGAssistant;

$openai = new ChatGAssistant(OPENAI_API_KEY);
$filename = './threads.json';

if (!file_exists($filename)) {
  $threadList = ['threads' => []];
  file_put_contents($filename, json_encode($threadList));
}
$tds = file_get_contents($filename);
$tempArray = json_decode($tds, true);

if (isset($_GET['action'])) {
  if ($_GET['action'] == 'modify') {
    $_SESSION['response']['msg'] = 'In progress';
    header('Location: ' . $_SERVER['PHP_SELF']);
    die;
  }
  if ($_GET['action'] == 'create') {
    $data = $openai->create_thread();
    if (!empty($data)) {
      array_push($tempArray['threads'], $data);
      //make array to json string
      $jsonData = json_encode($tempArray);
      file_put_contents($filename, $jsonData);
    }
    $_SESSION['response']['msg'] = 'Thread created successfully, ThreadID <strong>' . $data['id'] . '</strong>';
    header('Location: ' . $_SERVER['PHP_SELF']);
    die;
  }
  if ($_GET['action'] == 'delete') {
    $id = trim($_GET['id']);
    $data = $openai->remove_thread($id);
    if ($data['deleted']) {
      $key = array_search($data['id'], array_column($tempArray['threads'], 'id'));
      if ($key !== false) {
        unset($tempArray['threads'][$key]);
      }
      //make array to json string
      $jsonData = json_encode($tempArray);
      file_put_contents($filename, $jsonData);
      $_SESSION['response']['msg'] = 'Thread deleted successfully, ThreadID <strong>' . $data['id'] . '</strong>';
      header('Location: ' . $_SERVER['PHP_SELF']);
      die;
    }
  }
}
$threads = file_get_contents($filename);
$threadsArr = json_decode($threads, true);
include('header.php');
?>
<div class="col-12 mx-auto">
  <?php if (!empty($_SESSION['response']['msg'])): ?>
    <div class="alert alert-info"><?php echo $_SESSION['response']['msg']; ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr>
          <th scope="col">ThreadID</th>
          <th scope="col">Created</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (isset($threadsArr['threads'])): ?>
          <?php foreach ($threadsArr['threads'] as $thread): ?>
            <tr>
              <th scope="row"><?php echo $thread['id']; ?></th>
              <td><?php echo date('d, M Y h:i A', $thread['created_at']); ?></td>
              <td><a title="Show Messages" href="./messages.php?action=display&tid=<?php echo $thread['id']; ?>"><i class="bi bi-card-list"></i></a>  <a title="Modify Thread" href="./threads.php?action=modify&id=<?php echo $thread['id']; ?>"><i class="bi bi-pencil-fill"></i></a> <a title="Delete Thread" class="text-danger" onclick="return confirm('Are you sure you want to delete?');" href="./threads.php?action=delete&id=<?php echo $thread['id']; ?>"><i class="bi bi-trash-fill"></i></a></td>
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
