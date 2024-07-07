<?php
include('../header.php');
$button_text = 'Create';
if (isset($_POST['submit'])) {
  if (empty($_FILES['doc']['tmp_name'])) {
    $_SESSION['validation']['doc'] = 'Please select a file';
  } else {
    $_SESSION['validation']['doc'] = '';
  }
  $fileName = $_FILES['doc']['name'];
  $fileType = $_FILES['doc']['type'];
  $filePath = $_FILES['doc']['tmp_name'];
  $purpose_str = trim($_POST['purpose']);
  if (empty($purpose_str)) {
    $_SESSION['validation']['purpose'] = 'Purpose required for file';
  } else {
    $_SESSION['validation']['purpose'] = '';
  }
  $purpose = filter_var($purpose_str, FILTER_SANITIZE_STRING);

  if (empty(array_filter($_SESSION['validation']))) {
    $data = $openai->create_file(
            $fileName,
            $purpose,
            $fileType,
            $filePath
    );
    var_dump($data);return;
    if (!empty($data['id'])) {
      $_SESSION['response']['msg'] = 'File created successfully, FileID <strong>' . $data['id'] . '</strong>';
      header('Location: ../files.php');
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
            <input type="file" class="form-control shadow-none" name="doc">

            <?php if (!empty($_SESSION['validation']['doc'])): ?>
              <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['doc']; ?></div>
            <?php endif; ?>
          </div>
        </div>

        <div class="mb-3 row">
          <label class="col-sm-2 col-form-label">Purpose</label>
          <div class="col-sm-10">
            <select class="form-select shadow-none select2" name="purpose">
              <option></option>
              <option value="assistants">Assistants</option>
              <option value="vision">Vision</option>
              <option value="batch">Batch</option>
              <option value="fine-tune">Fine Tune</option>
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
<?php
session_destroy();
?>
<script>
  $(document).ready(function () {
    $('.select2').select2({
      placeholder: 'Please choose a thread',
      allowClear: true
    });
  });
</script>
<?php
include('../footer.php');
