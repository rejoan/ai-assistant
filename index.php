<?php include('header.php'); ?>
<div class="col-12">
  <div class="accordion accordion-flush" id="accordionFlushExample">
    <div class="accordion-item border">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
          First create an assistant
        </button>
      </h2>
      <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
        <div class="accordion-body">Before starting work please create an <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>create-assistant.php"><i class="bi bi-file-earmark-plus"></i> Assistant</a></div>
      </div>
    </div>
    <div class="accordion-item border">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
          How to get vectors & file ID?
        </button>
      </h2>
      <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
        <div class="accordion-body">
        Before creating a thread please create <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>fops/create-file.php"><i class="bi bi-file-earmark-plus"></i> File</a> then <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>fops/create-vs.php"><i class="bi bi-file-earmark-plus"></i> Vector</a> first. Then <b>file_ids</b> & <b>vector_store_ids</b> will be available in thread creation page
        </div>
      </div>
    </div>
    
    <div class="accordion-item border">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
          How to upload files?
        </button>
      </h2>
      <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
        <div class="accordion-body">Please put files into <b>docs</b> directory first then file will be available to upload into <a class="btn btn-dark btn-sm" href="<?php echo APP_URL; ?>fops/create-file.php"><i class="bi bi-file-earmark-plus"></i> File</a> creation page</div>
      </div>
    </div>
  </div>
</div>
<?php
include('footer.php');

