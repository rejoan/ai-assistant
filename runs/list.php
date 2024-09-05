<?php
include('../header.php');
$tid = trim($_GET['tid']);
if (isset($_GET['action'])) {
  if ($_GET['action'] == 'cancel') {
    $rid = trim($_GET['id']);
    $data = $openai->cancel_run($rid, $tid);
    $_SESSION['response']['msg'] = 'Run cancel successfully, RunID <strong>' . $data['id'] . '</strong>';
    echo '<script> location.replace("./runs/list.php"); </script>';
    die;
  }
}
$runs = $openai->list_runs($tid);
?>
<div class="col-sm-12 mx-auto">
  <?php if (!empty($_SESSION['response']['msg'])): ?>
    <div class="alert alert-info"><?php echo $_SESSION['response']['msg']; ?></div>
  <?php endif; ?>

  <p><a class="btn btn-dark" href="<?php echo APP_URL; ?>runs/create-run.php"><i class="bi bi-file-plus"></i> New Run</a></p>
  <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr class="text-center">
          <th scope="col">SR</th>
          <th scope="col">RunID</th>
          <th scope="col">AssistantID</th>
          <th scope="col">Status</th>
          <th scope="col">Created</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (isset($runs['data'])): ?>
          <?php
          foreach ($runs['data'] as $k => $run):
            ?>
            <tr>
              <td scope="row"><?php echo $k+1; ?></td>
              <td scope="row"><?php echo $run['id']; ?></td>
              <td><?php echo $run['assistant_id']; ?></td>
              <td><?php echo $run['status']; ?></td>
              <td><?php echo date('d, M Y h:i A', $run['created_at']); ?></td>
              <td><a title="Cancel Run" class="btn btn-sm btn-danger <?php echo $run['status'] == 'in_progress' ? '':'disabled';?>" onclick="return confirm('Are you sure you want to cancel?');" href="../runs/list.php?action=cancel&id=<?php echo $run['id']; ?>"><i class="bi bi-slash-circle"></i></a> <a title="Modify Run" class="btn btn-sm btn-dark" href="../runs/create-run.php?action=modify&id=<?php echo $run['id']; ?>&tid=<?php echo $run['thread_id']; ?>"><i class="bi bi-pencil"></i></a></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
session_destroy();
include('../footer.php');
