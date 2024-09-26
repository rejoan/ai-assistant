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
<div class="row">
  <h3 class="col">Threads</h3>
  <p class="col text-end mb-1"><a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>/create-thread.php"><i class="bi bi-file-plus"></i> Add a Thread</a></p>
</div>
<div class="table-responsive">
  <table class="table table-bordered table-striped table-hover">
    <thead>
      <tr class="text-center">
        <th scope="col">SR</th>
        <th scope="col" style="width: 20%">ThreadID</th>
        <th scope="col">Created</th>
        <th scope="col" style="width: 30%">Resources</th>
        <th scope="col" style="width: 20%">Meta</th>
        <th scope="col" style="width: 15%">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($tempArray as $k => $thread): ?>
        <tr>
          <td><?php echo $k + 1; ?></td>
          <td><?php echo $thread['id']; ?></td>
          <td><?php echo date('d M y h:i A', $thread['created_at']); ?></td>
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
          <td>
            <?php
            $meta = json_decode($thread['metadata'],true);
            if(!empty($meta)){
              echo 'Content: '.$meta['content'];
            }
            ?>
          </td>
          <td><a class="btn btn-sm btn-dark mb-1 me-1" title="Show Messages" href="./messages.php?action=display&tid=<?php echo $thread['id']; ?>"><i class="bi bi-card-list"></i></a><a title="Modify Thread" class="btn btn-sm btn-dark mb-1 me-1" href="./create-thread.php?action=modify&id=<?php echo $thread['id']; ?>"><i class="bi bi-pencil-fill"></i></a><a title="Runs list" class="btn btn-sm btn-dark me-1" href="./runs/list.php?action=display&tid=<?php echo $thread['id']; ?>"><i class="bi bi-bricks"></i></a><a class="btn btn-sm btn-danger me-1" title="Delete Thread" onclick="return confirm('Are you sure you want to delete?');" href="./threads.php?action=delete&id=<?php echo $thread['id']; ?>"><i class="bi bi-trash-fill"></i></a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php
session_destroy();
include('footer.php');
