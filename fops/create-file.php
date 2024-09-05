<?php
include('../header.php');
$button_text = 'Create';
$files = scandir('../docs');
$_SESSION['validation'] = [];
if (isset($_POST['submit'])) {
  $doc_str = trim($_POST['doc']);
  if (empty($doc_str)) {
    $_SESSION['validation']['doc'] = 'File required for upload';
  }
  $doc = filter_var($doc_str, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
  $file_name = '../docs/' . $doc;

  if (!isset($_POST['duplicate'])) {
    
    $fileList = $openai->list_files();
    if (isset($fileList['data'])) {
      if (array_search($file_name, array_column($fileList['data'], 'filename')) !== false) {
        $_SESSION['validation']['doc'] = 'This file already uploaded once';
      }
    }
  }

  if (!file_exists($file_name)) {
    $_SESSION['validation']['doc'] = 'File does not exist';
  }
  $file_type = mime_content_type($file_name);
  $purpose_str = trim($_POST['purpose']);
  if (empty($purpose_str)) {
    $_SESSION['validation']['purpose'] = 'Purpose required for file';
  }
  $purpose = filter_var($purpose_str, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

  if (empty(array_filter($_SESSION['validation']))) {
    $data = $openai->create_file(
            $file_name,
            $purpose,
            $file_type
    );
    if (!empty($data['id'])) {
      $_SESSION['response']['msg'] = 'File created successfully, FileID <strong>' . $data['id'] . '</strong>';
      echo '<script> location.replace("./files.php"); </script>';
      die;
    }
  }
}
?>
<div class="col-12 mx-auto">
  <?php if (!empty($_SESSION['response']['msg'])): ?>
    <div class="alert alert-info"><?php echo $_SESSION['response']['msg']; ?></div>
  <?php endif; ?>
  <div class="card">
    <h5 class="card-header"><?php echo $button_text; ?> File</h5>
    <div class="card-body">
      <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3 row">
          <label for="AssistantName" class="col-sm-2 col-form-label">Document</label>
          <div class="col-sm-10">
            <select class="form-select shadow-none select2 select2-doc" name="doc">
              <option></option>
              <?php
              foreach ($files as $k => $file):if ($file === '.' || $file === '..') {
                  continue;
                }
                ?>
                <option value="<?php echo $file; ?>"><?php echo $file; ?></option>
              <?php endforeach; ?>
            </select>
            <div class="form-text">Above documents are available in <strong>/docs</strong> directory</div>

            <?php if (!empty($_SESSION['validation']['doc'])): ?>
              <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['doc']; ?></div>
            <?php endif; ?>
          </div>
        </div>
        <div class="mb-3 row">
          <label for="AssistantName" class="col-sm-2 col-form-label">Duplicate</label>
          <div class="col-sm-10">
            <input name="duplicate" class="form-check-input shadow-none" type="checkbox" value="1" id="allowDuplicate">
            <label class="form-check-label ms-2" for="allowDuplicate">
              Allow same name duplicate file upload?
            </label>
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
</div>
<script>
  $(document).ready(function () {
    $('.select2').select2({
      placeholder: 'Please choose',
      allowClear: true
    });
<?php if (isset($_POST['submit'])): ?>
      $('.select2-doc').val('<?php echo $_POST['doc']; ?>').trigger('change');
      $('.select2-purpose').val('<?php echo $_POST['purpose']; ?>').trigger('change');
<?php endif; ?>
  });
</script>
<?php
session_destroy();
include('../footer.php');