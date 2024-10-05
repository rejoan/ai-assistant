<?php
include('../header.php');
if (isset($_GET['action'])) {
  if ($_GET['action'] == 'delete') {
    $id = trim($_GET['id']);
    $prevFile = $openai->retrive_file($id);
    if (empty($prevFile)) {
      $_SESSION['response']['msg'] = 'File not found';
      echo '<script> location.replace("./files.php"); </script>';
      die;
    }
    if (file_exists($prevFile['filename'])) {
      unlink($prevFile['filename']);
    }
    $data = $openai->remove_file($id);
    $_SESSION['response']['msg'] = 'File deleted successfully, FileID <strong>' . $data['id'] . '</strong>';
    echo '<script> location.replace("./files.php"); </script>';
    die;
  }
}
$files = $openai->list_files();
?>
<div class="row">
  <h3 class="col">Files</h3>
  <p class="col text-end mb-1"><a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>fops/create-file.php"><i class="bi bi-file-plus"></i> Add new File</a></p>
</div>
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
            <td scope="row"><?php echo $k + 1; ?></td>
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
<?php
session_destroy();
include('../footer.php');
