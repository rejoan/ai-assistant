<?php
include('../header.php');
$button_text = 'Create';
$_SESSION['validation'] = [];
$files = $openai->list_files();
if (isset($_POST['submit'])) {
  $file_ids = $_POST['uploaded_file'];
  if (empty($file_ids)) {
    $_SESSION['validation']['uploaded_file'] = 'Please choose a file first';
  }

  $name_str = trim($_POST['vs_name']);
  if (empty($name_str)) {
    $_SESSION['validation']['vs_name'] = 'Please provide a vector store name';
  }
  $vs_name = filter_var($name_str, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

  if (empty(array_filter($_SESSION['validation']))) {
    $data = $openai->create_vs(
            $file_ids,
            $vs_name
    );
    if (!empty($data['id'])) {
      $_SESSION['response']['msg'] = 'Vector Store created successfully, VsID <strong>' . $data['id'] . '</strong>';
      echo '<script> location.replace("./vector-stores.php"); </script>';
      die;
    }
  }
}
?>
<div class="card">
  <h5 class="card-header"><?php echo $button_text; ?> Vector Store</h5>
  <div class="card-body">
    <form action="" method="POST" enctype="multipart/form-data">
      <div class="mb-3 row">
        <label for="AssistantName" class="col-sm-2 col-form-label">Document</label>
        <div class="col-sm-10">
          <select class="form-select shadow-none select2 select2-uploaded_file" name="uploaded_file[]" multiple="multiple">
            <option></option>
            <?php
            if (isset($files['data'])):
              foreach ($files['data'] as $file):
                $upFileName = explode('/', $file['filename']);
                ?>
                <option value="<?php echo $file['id']; ?>"><?php echo end($upFileName); ?></option>
              <?php endforeach; ?>
            <?php endif; ?>

          </select>
          <div class="form-text">Created <a class="btn btn-sm btn-dark" href="<?php echo APP_URL; ?>fops/create-file.php">Files</a> here, will be available as Document. Document required to create a vector store</div>
          <?php if (!empty($_SESSION['validation']['uploaded_file'])): ?>
            <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['uploaded_file']; ?></div>
          <?php endif; ?>
        </div>
      </div>

      <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Vector Name</label>
        <div class="col-sm-10">
          <input type="text" class="form-control shadow-none" placeholder="Ex: Investigation Report file of Covid19" name="vs_name" value="<?php
          echo isset($vstore) ? $vstore['name'] : '';
          ?>">
                 <?php if (!empty($_SESSION['validation']['vs_name'])): ?>
            <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['vs_name']; ?></div>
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
      placeholder: 'Please choose a file',
      allowClear: true
    });
<?php if (isset($_POST['submit'])): ?>
      $('.select2-uploaded_file').val('<?php echo $_POST['doc']; ?>').trigger('change');
<?php endif; ?>
  });
</script>
<?php
session_destroy();
include('../footer.php');
