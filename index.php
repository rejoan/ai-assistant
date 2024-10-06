<?php include('header.php'); ?>
<div class="accordion accordion-flush" id="accordionFlushExample">
  <h3>Steps to start</h3>
  <div class="accordion-item border">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse1" aria-expanded="false" aria-controls="flush-collapse1">
        1. Create an assistant
      </button>
    </h2>
    <div id="flush-collapse1" class="accordion-collapse collapse">
      <div class="accordion-body">Before starting work create an <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>create-assistant.php"><i class="bi bi-file-earmark-plus"></i> Assistant</a> (If no assistant available). Currently there are 2 types of assistant you can create <br/>1. <strong>Code Interpreter</strong> for normal question & answer. <br/> 2. <strong>File Search</strong> for analyze content of a file.</div>
    </div>
  </div>
  <div class="accordion-item border">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse2" aria-expanded="false" aria-controls="flush-collapse2">
        2. Create a thread
      </button>
    </h2>
    <div id="flush-collapse2" class="accordion-collapse collapse">
      <div class="accordion-body">After creating assistant create a <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>create-thread.php"><i class="bi bi-file-earmark-plus"></i> Thread</a>. Once thread creation done, now you can see several option like <strong>Messages</strong> in this thread, <strong>Run</strong> a thread etc in <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>threads.php"><i class="bi bi-list"></i> List</a></div>
    </div>
  </div>
  <div class="accordion-item border mb-3">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse3" aria-expanded="false" aria-controls="flush-collapse3">
        3. Run the thread
      </button>
    </h2>
    <div id="flush-collapse3" class="accordion-collapse collapse">
      <div class="accordion-body">From a <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>threads.php"><i class="bi bi-list"></i> Thread List</a> you will be able to run any thread. Once you will run any thread it will receive response openAI. A thread must contain a message/question/file.</div>
    </div>
  </div>
  
  <h3>FAQ</h3>
  <div class="accordion-item border">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse4" aria-expanded="false" aria-controls="flush-collapse4">
        How to get vectors & file ID?
      </button>
    </h2>
    <div id="flush-collapse4" class="accordion-collapse collapse">
      <div class="accordion-body">
        Before creating a thread please create <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>fops/create-file.php"><i class="bi bi-file-earmark-plus"></i> File</a> then <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>fops/create-vs.php"><i class="bi bi-file-earmark-plus"></i> Vector</a> first. Then <b>file_ids</b> & <b>vector_store_ids</b> will be available in thread creation page
      </div>
    </div>
  </div>

  <div class="accordion-item border">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5" aria-expanded="false" aria-controls="flush-collapse5">
        How to upload files?
      </button>
    </h2>
    <div id="flush-collapse5" class="accordion-collapse collapse">
      <div class="accordion-body">Please use this link <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>fops/create-file.php"><i class="bi bi-file-earmark-plus"></i> File</a> for file creation.</div>
    </div>
  </div>
  
  <div class="accordion-item border">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse6" aria-expanded="false" aria-controls="flush-collapse6">
        How to get answer from a big file?
      </button>
    </h2>
    <div id="flush-collapse6" class="accordion-collapse collapse">
      <div class="accordion-body">
        <p>1. Create a <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>fops/create-file.php"><i class="bi bi-file-earmark-plus"></i> File</a> or <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>fops/create-vs.php"><i class="bi bi-file-earmark-plus"></i> Vector Store</a> first.</p>
        <p>2. Create a <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>create-thread.php"><i class="bi bi-file-earmark-plus"></i> Thread</a> using file/vector store created above.</p>
        <p>3. Now <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>runs/create-run.php"><i class="bi bi-file-earmark-plus"></i> Run</a> the thread & check Message list in the corresponding thread</p>
      </div>
    </div>
  </div>
</div>
<?php
session_destroy();
include('footer.php');
