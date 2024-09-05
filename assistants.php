<?php
include('header.php');
if (isset($_GET['action'])) {
  if ($_GET['action'] == 'delete') {
    $id = trim($_GET['id']);
    $data = $openai->remove_assistant($id);
    if ($data['deleted']) {
      $_SESSION['response']['msg'] = 'Assistant deleted successfully, AssistantID <strong>' . $data['id'] . '</strong>';
      echo '<script> location.replace("./assistants.php"); </script>';
      die;
    }
  }
}
$assistants = $openai->list_assistants();
?>
<div class="col-12 mx-auto">
  <?php if (!empty($_SESSION['response']['msg'])): ?>
    <div class="alert alert-info"><?php echo $_SESSION['response']['msg']; ?></div>
  <?php endif; ?>
  <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr class="text-center">
          <th scope="col">SR</th>
          <th scope="col">AssistantID</th>
          <th scope="col">Name</th>
          <th scope="col">Created</th>
          <th scope="col">Tools</th>
          <th scope="col">Instructions</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($assistants as $k => $assistant):
          ?>
          <tr>
            <td scope="row"><?php echo $k+1; ?></td>
            <td scope="row"><?php echo $assistant['id']; ?></td>
            <td><?php echo $assistant['name']; ?></td>
            <td><?php echo date('d, M Y h:i A', $assistant['created_at']); ?></td>
            <td><?php echo implode(',',array_column($assistant['tools'],'type')); ?></td>
            <td><?php echo $assistant['instructions']; ?></td>
            <td style="width:10%;"><a class="btn btn-sm btn-dark" href="./create-assistant.php?action=modify&id=<?php echo $assistant['id']; ?>"><i class="bi bi-pencil-fill"></i></a> <a class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete?');" href="./assistants.php?action=delete&id=<?php echo $assistant['id']; ?>"><i class="bi bi-trash-fill"></i></a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
include('footer.php');
