<?php
include('header.php');
if (isset($_GET['action'])) {
  if ($_GET['action'] == 'delete') {
    $id = trim($_GET['id']);
    $data = $openai->remove_thread($id);
    if (isset($data['error'])) {
      $_SESSION['response']['msg'] = $data['error']['message'];
      delete_thread($id);
      echo '<script> location.replace("./threads.php"); </script>';
      die;
    }
    if ($data['deleted']) {
      delete_thread($data['id']);
    }
  }
  $_SESSION['response']['msg'] = 'Thread deleted successfully, ThreadID <strong>' . $data['id'] . '</strong>';
  echo '<script> location.replace("./threads.php"); </script>';
  die;
}
?>
<div class="col-12 mx-auto">
  <?php if (!empty($_SESSION['response']['msg'])): ?>
    <div class="alert alert-info"><?php echo $_SESSION['response']['msg']; ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr>
          <th scope="col">SR</th>
          <th scope="col" style="width: 20%">ThreadID</th>
          <th scope="col">Created</th>
          <th scope="col" style="width: 40%">Resources</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($tempArray as $k => $thread): ?>
          <tr>
            <td><?php echo $k+1; ?></td>
            <td><?php echo $thread['id']; ?></td>
            <td style="font-size:10px;"><?php echo date('d M y h:i A', $thread['created_at']); ?></td>
            <td>
              <?php
              $tool_resources = json_decode($thread['tool_resources'], true);

              if (isset($tool_resources['code_interpreter'])) {
                foreach ($tool_resources['code_interpreter']['file_ids'] as $file) {
                  echo $file . '</br/>';
                }
              }

              if (isset($tool_resources['file_search'])) {
                foreach ($tool_resources['file_search']['vector_store_ids'] as $vector) {
                  echo $vector . '</br/>';
                }
              }
              ?>
            </td>
            <td><a class="btn btn-sm btn-dark mb-1 me-1" title="Show Messages" href="./messages.php?action=display&tid=<?php echo $thread['id']; ?>"><i class="bi bi-card-list"></i></a><a title="Create Message" class="btn btn-sm btn-dark mb-1 me-1" href="<?php echo APP_URL; ?>create-message.php?stid=<?php echo $thread['id']; ?>"><i class="bi bi-envelope-plus-fill"></i></a><a title="Modify Thread" class="btn btn-sm btn-dark mb-1 me-1" href="./create-thread.php?action=modify&id=<?php echo $thread['id']; ?>"><i class="bi bi-pencil-fill"></i></a><a title="Runs list" class="btn btn-sm btn-dark me-1" href="./runs/list.php?action=display&tid=<?php echo $thread['id']; ?>"><i class="bi bi-bricks"></i></a><a class="btn btn-sm btn-danger me-1" title="Delete Thread" onclick="return confirm('Are you sure you want to delete?');" href="./threads.php?action=delete&id=<?php echo $thread['id']; ?>"><i class="bi bi-trash-fill"></i></a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
session_destroy();
include('footer.php');
