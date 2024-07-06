<?php
session_start();
require_once('./ChatGAssistant.php');
require_once('./config.php');

use ChatGPTA\ChatGAssistant;

if (isset($_POST['submit'])) {
  $name_str = trim($_POST['assistant_name']);
  if (empty($name_str)) {
    $_SESSION['validation']['name'] = 'Please enter a name for Assistant';
  } else {
    $_SESSION['validation']['name'] = '';
  }
  $name = filter_var($name_str, FILTER_SANITIZE_STRING);
  $instruction_str = trim($_POST['instructions']);
  if (empty($instruction_str)) {
    $_SESSION['validation']['instruction'] = 'Please enter instructions for Assistant';
  } else {
    $_SESSION['validation']['instruction'] = '';
  }
  $instruction = filter_var($instruction_str, FILTER_SANITIZE_STRING);
  $tool_arr = isset($_POST['tool']) ? $_POST['tool'] : [];
  if (empty($tool_arr)) {
    $_SESSION['validation']['tool'] = 'Tools required for Assistant';
  } else {
    $_SESSION['validation']['tool'] = '';
  }
  $tools = [];
  if (!empty($tool_arr)) {
    foreach ($tool_arr as $t) {
      $tools[] = ['type' => $t];
    }
  }

  $model_str = trim($_POST['gpt-model']);
  if (empty($model_str)) {
    $_SESSION['validation']['model'] = 'Model required for Assistant';
  } else {
    $_SESSION['validation']['model'] = '';
  }
  $model = filter_var($model_str, FILTER_SANITIZE_STRING);
  if (empty(array_filter($_SESSION['validation']))) {
    $openai = new ChatGAssistant(OPENAI_API_KEY);
    $assistantID = $openai->create_assistant(
            $name,
            $instruction,
            $tools,
            $model
    );
    if (!empty($assistantID)) {
      $_SESSION['response']['msg'] = 'Assistant created successfully, AssistantID <strong>' . $assistantID . '</strong>';
    }
  }
}
include('header.php');
?>
<div class="col-sm-12 col-md-10 mx-auto">
  <?php if (!empty($_SESSION['response']['msg'])): ?>
    <div class="alert alert-info"><?php echo $_SESSION['response']['msg']; ?></div>
  <?php endif; ?>
  <form action="" method="POST">
    <div class="mb-3 row">
      <label for="AssistantName" class="col-sm-2 col-form-label">Assistant Name</label>
      <div class="col-sm-10">
        <input type="text" class="form-control shadow-none" name="assistant_name">

        <?php if (!empty($_SESSION['validation']['name'])): ?>
          <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['name']; ?></div>
        <?php else: ?>
          <div class="form-text">Provide any name for your assistant</div>
        <?php endif; ?>
      </div>

    </div>
    <div class="mb-3 row">
      <label for="Instructions" class="col-sm-2 col-form-label">Instructions</label>
      <div class="col-sm-10">
        <textarea class="form-control shadow-none" name="instructions"></textarea>

        <?php if (!empty($_SESSION['validation']['instruction'])): ?>
          <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['instruction']; ?></div>
        <?php else: ?>
          <div class="form-text">Provide instruction for your assistant</div>
        <?php endif; ?>
      </div>
    </div>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Tool Type</label>
      <div class="col-sm-10">
        <select class="form-select shadow-none select2" name="tool[]" multiple="multiple">
          <option></option>
          <option value="code_interpreter">Code Interpreter</option>
          <option value="file_search">File Search</option>
          <option value="function">Function</option>
        </select>
        <?php if (!empty($_SESSION['validation']['tool'])): ?>
          <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['tool']; ?></div>
        <?php endif; ?>
      </div>

    </div>
    <div class="mb-3 row">
      <label class="col-sm-2 col-form-label">Model</label>
      <div class="col-sm-10">
        <select class="form-select shadow-none select2-model" name="gpt-model">
          <option></option>
          <option value="gpt-4o">GPT-4o</option>
          <option value="gpt-3.5-turbo">GPT-3.5 Turbo</option>
          <option value="gpt-4-turbo">GPT-4o Turbo</option>
        </select>
        <?php if (!empty($_SESSION['validation']['model'])): ?>
          <div class="form-text alert alert-danger"><?php echo $_SESSION['validation']['model']; ?></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="mb-3 row">
      <input name="submit" type="submit" class="btn btn-dark btn-md" value="Create">
    </div>
  </form>
</div>
<?php
session_destroy();
?>
<script>
  $(document).ready(function () {
    $('.select2').select2({
      placeholder: 'Please choose Tools',
      allowClear: true,
      multiple: true
    });
    $('.select2-model').select2({
      placeholder: 'Please choose a Model'
    });
  });
</script>
<?php
include('footer.php');
