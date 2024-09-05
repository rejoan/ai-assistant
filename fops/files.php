<?php
include('../header.php');
if (isset($_GET['action'])) {
  if ($_GET['action'] == 'delete') {
    $id = trim($_GET['id']);
    $data = $openai->remove_file($id);
    $_SESSION['response']['msg'] = 'File deleted successfully, FileID <strong>' . $data['id'] . '</strong>';
    echo '<script> location.replace("./files.php"); </script>';
    die;
  }
}
$files = $openai->list_files();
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
          <th scope="col">FileID</th>
          <th scope="col">Purpose</th>
          <th scope="col">Filename</th>
          <th scope="col">Created</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (isset($files['data'])): ?>
          <?php
          foreach ($files['data'] as $k => $file):
            $name = explode('/', $file['filename']);
            ?>
            <tr>
              <td scope="row"><?php echo $k+1; ?></td>
              <td scope="row"><?php echo $file['id']; ?></td>
              <td><?php echo $file['purpose']; ?></td>
              <td><?php echo end($name); ?></td>
              <td><?php echo date('d M y h:i A', $file['created_at']); ?></td>
              <td><a class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete?');" href="../fops/files.php?action=delete&id=<?php echo $file['id']; ?>"><i class="bi bi-trash-fill"></i></a></td>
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
