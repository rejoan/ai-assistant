<?php
include('../header.php');
$button_text = 'Create';
$_SESSION['validation'] = [];
if (isset($_POST['submit'])) {
  $purpose_str = trim($_POST['purpose']);
  if (empty($purpose_str)) {
    $_SESSION['validation']['purpose'] = 'Purpose required for file';
  }
  $purpose = filter_var($purpose_str, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

  $doc = $_FILES['doc']['name'];

  if (empty($doc)) {
    $_SESSION['validation']['doc'] = 'Please choose a file';
  }

  $file_name = '../docs/' . $doc;

  $fileList = $openai->list_files();
  if (isset($fileList['data'])) {
    if (array_search($file_name, array_column($fileList['data'], 'filename')) !== false) {
      $_SESSION['validation']['doc'] = 'This file already uploaded once';
    }
  }

  if (file_exists($file_name)) {
    $_SESSION['validation']['doc'] = 'This file already uploaded once';
  }
  $target_dir = '../docs/';
  $ext = pathinfo($file_name, PATHINFO_EXTENSION);
  $name = basename($doc);
  $rep_name = str_replace('.' . $ext, '', $name);
  $docname = str_replace([',', ' ', '-', '.'], '_', $rep_name);
  $target_file = $target_dir . $docname . '.' . $ext;

  if (file_exists($target_file)) {
    $_SESSION['validation']['doc'] = 'This file already exist';
  }

  if ($_FILES['doc']['size'] > 50000000) {
    $_SESSION['validation']['doc'] = 'File is too big';
  }

  if (empty(array_filter($_SESSION['validation']))) {
    $file_type = $_FILES['doc']['type'];
    move_uploaded_file($_FILES['doc']['tmp_name'], $target_file);
    $data = $openai->create_file(
            $target_file,
            $purpose,
            $file_type
    );
    if (!empty($data['error'])) {
      $_SESSION['response']['msg'] = $data['error']['message'];
      echo '<script> location.replace("./files.php"); </script>';
      die;
    }
    if (!empty($data['id'])) {
      $_SESSION['response']['msg'] = 'File created successfully, FileID <strong>' . $data['id'] . '</strong>';
      echo '<script> location.replace("./files.php"); </script>';
      die;
    }
  }
}
?>
<div class="card">
  <h5 class="card-header"><?php echo $button_text; ?> File</h5>
  <div class="card-body">
    <form action="" method="POST" enctype="multipart/form-data">
      <div class="mb-3 row">
        <label for="AssistantName" class="col-sm-2 col-form-label">Document</label>
        <div class="col-sm-10">
          <input class="form-control shadow-none" type="file" name="doc" />

          <?php if (!empty($_SESSION['validation']['doc'])): ?>
            <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['doc']; ?></div>
          <?php endif; ?>
        </div>
      </div>

      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Purpose</label>
        <div class="col-sm-10">
          <select class="form-select shadow-none select2 select2-purpose" name="purpose">
            <option></option>
            <option value="assistants">Assistants</option>
            <option value="vision" disabled="disabled">Vision(to be added)</option>
            <option value="batch" disabled="disabled">Batch(to be added)</option>
            <option value="fine-tune" disabled="disabled">Fine Tune(to be added)</option>
          </select>
          <?php if (!empty($_SESSION['validation']['purpose'])): ?>
            <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['purpose']; ?></div>
          <?php endif; ?>
        </div>
      </div>
      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label"></label>
        <div class="col-sm-10">
          <input name="submit" type="submit" class="btn btn-dark" value="<?php echo $button_text; ?>">
        </div>
      </div>
    </form>
  </div>
</div>
<script>
  $(document).ready(function () {
    $('.select2').select2({
      placeholder: 'Please choose',
      allowClear: true
    });
<?php if (isset($_POST['submit'])): ?>
      $('.select2-purpose').val('<?php echo $_POST['purpose']; ?>').trigger('change');
<?php endif; ?>
  });
</script>
<?php
session_destroy();
include('../footer.php');
