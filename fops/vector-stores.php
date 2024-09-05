<?php
include('../header.php');
if (isset($_GET['action'])) {
  if ($_GET['action'] == 'delete') {
    $id = trim($_GET['id']);
    $data = $openai->remove_vector($id);
    $_SESSION['response']['msg'] = 'Vector Store deleted successfully, VSID <strong>' . $data['id'] . '</strong>';
    echo '<script> location.replace("./vector-stores.php"); </script>';
    die;
  }
}
$vectors = $openai->list_vectors();
?>
<div class="col-sm-12 mx-auto">
  <?php if (!empty($_SESSION['response']['msg'])): ?>
    <div class="alert alert-info"><?php echo $_SESSION['response']['msg']; ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr class="text-center">
          <th scope="col">SR</th>
          <th scope="col">VectorID</th>
          <th scope="col">Name</th>
          <th scope="col">Total file</th>
          <th scope="col">Created</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (isset($vectors['data'])): ?>
          <?php
          foreach ($vectors['data'] as $k => $vector):
            ?>
            <tr>
              <td scope="row"><?php echo $k+1; ?></td>
              <td scope="row"><?php echo $vector['id']; ?></td>
              <td><?php echo $vector['name']; ?></td>
              <td><?php echo $vector['file_counts']['total']; ?></td>
              <td><?php echo date('d, M Y h:i A', $vector['created_at']); ?></td>
              <td><a class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete?');" href="../fops/vector-stores.php?action=delete&id=<?php echo $vector['id']; ?>"><i class="bi bi-trash-fill"></i></a></td>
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
