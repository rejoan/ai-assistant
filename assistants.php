<?php
session_start();
require_once('./ChatGAssistant.php');
require_once('./config.php');

use ChatGPTA\ChatGAssistant;

$openai = new ChatGAssistant(OPENAI_API_KEY);
if (isset($_GET['action'])) {
  if ($_GET['action'] == 'delete') {
    $id = trim($_GET['id']);
    $data = $openai->remove_assistant($id);
    if ($data['deleted']) {
      $_SESSION['response']['msg'] = 'Assistant deleted successfully, AssistantID <strong>' . $data['id'] . '</strong>';
      header('Location: ' . $_SERVER['PHP_SELF']);
      die;
    }
  }
  if ($_GET['action'] == 'modify') {
    echo 'In progress';
    header('Location: ' . $_SERVER['PHP_SELF']);
    die;
    $id = trim($_GET['id']);
    $data = $openai->modify_assistant($id);
    if ($data['deleted']) {
      $_SESSION['response']['msg'] = 'Assistant modified successfully, AssistantID <strong>' . $data['id'] . '</strong>';
      header('Location: ' . $_SERVER['PHP_SELF']);
      die;
    }
  }
}
$assistants = $openai->list_assistants();

include('header.php');
?>
<div class="col-sm-12 col-md-10 mx-auto">
  <?php if (!empty($_SESSION['response']['msg'])): ?>
    <div class="alert alert-info"><?php echo $_SESSION['response']['msg']; ?></div>
  <?php endif; ?>
  <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
      <thead>
        <tr>
          <th scope="col">AssistantID</th>
          <th scope="col">Name</th>
          <th scope="col">Created</th>
          <th scope="col">Model</th>
          <th scope="col">Instructions</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($assistants as $assistant): ?>
          <tr>
            <th scope="row"><?php echo $assistant['id']; ?></th>
            <td><?php echo $assistant['name']; ?></td>
            <td><?php echo date('d, M Y h:i A', $assistant['created_at']); ?></td>
            <td><?php echo $assistant['model']; ?></td>
            <td><?php echo $assistant['instructions']; ?></td>
            <td><a href="./assistants.php?action=modify&id=<?php echo $assistant['id']; ?>"><i class="bi bi-pencil-fill"></i></a> <a class="text-danger" onclick="return confirm('Are you sure you want to delete?');" href="./assistants.php?action=delete&id=<?php echo $assistant['id']; ?>"><i class="bi bi-trash-fill"></i></a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
session_destroy();
include('footer.php');
