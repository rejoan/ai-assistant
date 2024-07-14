<?php
include('header.php');
$button_text = 'Create';
$thread = [];
$_SESSION['validation'] = [];
$thread['tool_resources'] = [];
$thread['tool_resources']['code_interpreter'] = [];
$thread['tool_resources']['file_search'] = [];
if (isset($_GET['action'])) {
  if ($_GET['action'] == 'modify') {
    $button_text = 'Update';
    $tid = trim($_GET['id']);
    $thread = $openai->get_thread($tid);
  }
}
if (isset($_POST['submit'])) {
  if (strpos($_SERVER['HTTP_REFERER'], 'modify') == false) {//if create
    $role_str = trim($_POST['role']);
    if (empty($role_str)) {
      $_SESSION['validation']['role'] = 'Please enter role for thread';
    }
    $role = filter_var($role_str, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $content_str = trim($_POST['content']);
    if (empty($content_str)) {
      $_SESSION['validation']['content'] = 'Please provide content for message';
    }
    $content = filter_var($content_str, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
  }
  $file_ids = [];
  if (isset($_POST['file_ids'])) {
    $file_ids = $_POST['file_ids'];
  }

  $vector_store_ids = '';
  if (isset($_POST['vector_store_ids'])) {
    $vector_store_ids = $_POST['vector_store_ids'];
  }

  $tools = $_POST['tools'];
  if (array_search('file_search', $tools) !== false) {
    if (empty($vector_store_ids)) {
      $_SESSION['validation']['file_search'] = 'Vector ID choose mandatory for File Search';
    }
  }
  if (array_search('code_interpreter', $tools) !== false) {
    if (empty($file_ids)) {
      $_SESSION['validation']['code_interpreter'] = 'File choose mandatory for Code Interpreter';
    }
  }

  if (empty(array_filter($_SESSION['validation']))) {
    if (strpos($_SERVER['HTTP_REFERER'], 'modify') !== false) {
      $th_id = $_POST['id'];
      $data = $openai->modify_thread($th_id, $file_ids, $vector_store_ids);
      if (isset($data['error'])) {
        $_SESSION['response']['msg'] = $data['error']['message'];
        echo '<script> location.replace("./threads.php"); </script>';
        die;
      }
      if (!empty($data['id'])) {
        $key = array_search($data['id'], array_column($tempArray['threads'], 'id'));
        $replacements = [
            $key => $data
        ];
        $replaced = array_replace($tempArray['threads'], $replacements);
        $jsonData = json_encode($replaced);
      }

      $msg = 'modified';
    } else {
      $data = $openai->create_thread($role, $content, $file_ids, $vector_store_ids);
      if (isset($data['error'])) {
        $_SESSION['response']['msg'] = $data['error']['message'];
        echo '<script> location.replace("./threads.php"); </script>';
        die;
      }
      if (!empty($data)) {
        array_push($tempArray['threads'], $data);
        $jsonData = json_encode($tempArray);
      }
      //make array to json string
      file_put_contents($filename, $jsonData);
      $msg = 'created';
    }
    if (!empty($data['id'])) {
      $_SESSION['response']['msg'] = 'Thread ' . $msg . ' successfully, ThreadID <strong>' . $data['id'] . '</strong>';
      echo '<script> location.replace("./threads.php"); </script>';
      die;
    }
  }
}
$files = $openai->list_files();
$vectors = $openai->list_vectors();
?>
<div class="col-12 mx-auto">
  <?php if (!empty($_SESSION['response']['msg'])): ?>
    <div class="alert alert-info"><?php echo $_SESSION['response']['msg']; ?></div>
  <?php endif; ?>
  <div class="card">
    <h5 class="card-header"><?php echo $button_text; ?> Thread</h5>
    <div class="card-body">
      <form action="" method="POST">
        <?php if ($button_text == 'Create'): ?>
          <div class="mb-3 row">
            <label class="col-sm-2 col-form-label">Role</label>
            <div class="col-sm-10">
              <select class="form-select shadow-none select2" name="role">
                <option></option>
                <option value="user">User</option>
                <option value="assistant">Assistant</option>
              </select>
              <?php if (!empty($_SESSION['validation']['role'])): ?>
                <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['role']; ?></div>
              <?php else: ?>
                <div class="form-text">Provide role for your thread message</div>
              <?php endif; ?>
            </div>
          </div>

          <div class="mb-3 row">
            <label class="col-sm-2 col-form-label">Content</label>
            <div class="col-sm-10">
              <textarea class="form-control shadow-none" name="content"></textarea>
              <?php if (!empty($_SESSION['validation']['content'])): ?>
                <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['content']; ?></div>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>

        <div class="mb-3 row">
          <label class="col-sm-2 col-form-label">Tool Resources</label>
          <div class="col-sm-10">
            <select class="form-select shadow-none tool-resources" name="tools[]" multiple="multiple">
              <option></option>
              <option value="code_interpreter" <?php echo select_val('tools', 'code_interpreter', $thread['tool_resources'], true); ?>>Code Interpreter</option>
              <option value="file_search" <?php echo select_val('tools', 'file_search', $thread['tool_resources'], true); ?>>File Search</option>
            </select>
            <div class="form-text">Provide role for your thread message</div>
          </div>
        </div>

        <div class="mb-3 row">
          <label class="col-sm-2 col-form-label">Files</label>
          <div class="col-sm-10">
            <select class="form-select shadow-none file-ids" name="file_ids[]" multiple="multiple">
              <option></option>
              <?php if (isset($files['data'])): ?>
                <?php foreach ($files['data'] as $file):$fileN = explode('/', $file['filename']); ?>
                  <option value="<?php echo $file['id']; ?>" <?php echo select_val('file_ids', $file['id'], $thread['tool_resources']['code_interpreter']); ?>><?php echo end($fileN); ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
            <?php if (!empty($_SESSION['validation']['code_interpreter'])): ?>
              <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['code_interpreter']; ?></div>
            <?php else: ?>
              <div class="form-text">Files required for <strong>Code Interpreter</strong></div>
            <?php endif; ?>
          </div>
        </div>

        <div class="mb-3 row">
          <label class="col-sm-2 col-form-label">Vectors</label>
          <div class="col-sm-10">
            <select class="form-select shadow-none vector-ids" name="vector_store_ids">
              <option></option>
              <?php if (isset($vectors['data'])): ?>
                <?php foreach ($vectors['data'] as $vector): ?>
                  <option value="<?php echo $vector['id']; ?>" <?php echo select_val('vector_store_ids', $vector['id'], $thread['tool_resources']['file_search']); ?>><?php echo $vector['name']; ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
            <?php if (!empty($_SESSION['validation']['file_search'])): ?>
              <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['file_search']; ?></div>
            <?php else: ?>
              <div class="form-text">Vectors required for <strong>File Search</strong></div>
            <?php endif; ?>
          </div>
        </div>

        <div class="mb-3 row">
          <label class="col-sm-2 col-form-label"></label>
          <div class="col-sm-10">
            <input name="id" type="hidden" value="<?php echo text_val('id', $thread);?>">
            <input name="submit" type="submit" class="btn btn-dark" value="<?php echo $button_text; ?>">
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
  $(document).ready(function () {
    $('.select2').select2({
      placeholder: 'Please choose role',
      allowClear: true
    });
    $('.vector-ids').select2({
      placeholder: 'Please choose vectors',
      allowClear: true,
      disabled: <?php echo select_val('tools', 'file_search', $thread['tool_resources'], true)
== 'selected="selected"' ? 'false' : 'true';
?>
    });
    $('.tool-resources').select2({
      placeholder: 'Please choose tool resource',
      allowClear: true
    });
    $('.tool-resources').on('select2:select', function (e) {
      var resource = e.params.data;
      if (resource.id === 'code_interpreter') {
        $('.file-ids').select2({
          disabled: false,
          placeholder: 'Please choose file'
        });
      }

      if (resource.id === 'file_search') {
        $('.vector-ids').select2({
          disabled: false,
          placeholder: 'Please choose vectors'
        });
      }
    });

    $('.tool-resources').on('select2:unselect', function (e) {
      var resource = e.params.data;
      if (resource.id === 'code_interpreter') {
        $('.file-ids').val(null).trigger('change');
        $('.file-ids').select2({
          disabled: true,
          placeholder: 'Please choose file'
        });
      }

      if (resource.id === 'file_search') {
        $('.vector-ids').val(null).trigger('change');
        $('.vector-ids').select2({
          disabled: true,
          placeholder: 'Please choose vectors'
        });
      }
    });


    $('.file-ids').select2({
      placeholder: 'Please choose file',
      allowClear: true,
      disabled: <?php echo select_val('tools', 'code_interpreter', $thread['tool_resources'], true)
== 'selected="selected"' ? 'false' : 'true';
?>
    });

  });
</script>
<?php
session_destroy();
include('footer.php');
