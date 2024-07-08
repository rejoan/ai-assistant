<?php
session_start();
require_once(__DIR__ . '/ChatGAssistant.php');
require_once(__DIR__ . '/config.php');
use ChatGPTA\ChatGAssistant;
$openai = new ChatGAssistant(OPENAI_API_KEY);
?>
<!doctype html>
<html lang="en" data-bs-theme="auto">
  <head><script src="/docs/5.3/assets/js/color-modes.js"></script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Rejoanul Alam | AI BOT Developer">
    <meta name="generator" content="Hugo 0.122.0">
    <title>chatGPT AI Assistant</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/pricing/">


    <link href="<?php echo APP_URL; ?>assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo APP_URL; ?>assets/select2/css/select2.min.css" rel="stylesheet">
    <link href="<?php echo APP_URL; ?>assets/bootstrap/icons/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="<?php echo APP_URL; ?>assets/css/custom.css" rel="stylesheet">
    <!-- Favicons -->
    <link rel="apple-touch-icon" href="/docs/5.3/assets/img/favicons/apple-touch-icon.png" sizes="180x180">
    <link rel="icon" href="/docs/5.3/assets/img/favicons/favicon-32x32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="/docs/5.3/assets/img/favicons/favicon-16x16.png" sizes="16x16" type="image/png">
    <link rel="manifest" href="/docs/5.3/assets/img/favicons/manifest.json">
    <link rel="mask-icon" href="/docs/5.3/assets/img/favicons/safari-pinned-tab.svg" color="#712cf9">
    <link rel="icon" href="/docs/5.3/assets/img/favicons/favicon.ico">
    <script src="<?php echo APP_URL; ?>assets/js/jquery-3.7.1.min.js"></script>
    <meta name="theme-color" content="#712cf9">
  </head>
  <body>
    <div class="container">
      <header>
        <div class="d-flex flex-column flex-md-row align-items-center pb-3 mb-4 border-bottom">
          <a href="<?php echo APP_URL; ?>" class="d-flex align-items-center link-body-emphasis text-decoration-none">

            <span class="fs-4">AI Assistant Project</span>
          </a>
          <nav class="navbar navbar-expand-lg" aria-label="Eighth navbar example">
            <div class="container">
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample07" aria-controls="navbarsExample07" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>

              <div class="collapse navbar-collapse" id="navbarsExample07">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Assistants</a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="<?php echo APP_URL; ?>assistants.php">All</a></li>
                      <li><a class="dropdown-item" href="<?php echo APP_URL; ?>create-assistant.php">Create</a></li>

                    </ul>
                  </li>
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Threads</a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="<?php echo APP_URL; ?>threads.php">All</a></li>
                      <li><a class="dropdown-item" href="<?php echo APP_URL; ?>threads.php?action=create">Create</a></li>
                    </ul>
                  </li>
                  <?php
                  $filename = __DIR__ . '/threads.json';

                  if (!file_exists($filename)) {
                    $threadList = ['threads' => []];
                    file_put_contents($filename, json_encode($threadList));
                  }
                  $tds = file_get_contents($filename);
                  $tempArray = json_decode($tds, true);
                  $lastThread = end($tempArray['threads']);
                  $threadID = '';
                  if (isset($lastThread['id'])) {
                    $threadID = $lastThread['id'];
                  }
                  ?>
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Messages</a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="<?php echo APP_URL; ?>messages.php?action=display&tid=<?php echo $threadID; ?>">All</a></li>
                      <li><a class="dropdown-item" href="<?php echo APP_URL; ?>create-message.php">Create</a></li>
                    </ul>
                  </li>

                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Files</a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="<?php echo APP_URL; ?>fops/files.php">All</a></li>
                      <li><a class="dropdown-item" href="<?php echo APP_URL; ?>fops/create-file.php">Create</a></li>
                    </ul>
                  </li>
                  
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Vector Stores</a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="<?php echo APP_URL; ?>fops/vector-stores.php">All</a></li>
                      <li><a class="dropdown-item" href="<?php echo APP_URL; ?>fops/create-vs.php">Create</a></li>
                    </ul>
                  </li>
                </ul>

              </div>
            </div>
          </nav>

        </div>

      </header>

      <main>
        <div class="row mb-3">