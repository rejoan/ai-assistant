<?php
if (!defined('SECURE_ACCESSPAGE')) {
    die('no');
}
require_once(__DIR__ . '/ChatGAssistant.php');
require_once(__DIR__ . '/config.php');

use ChatGPTA\ChatGAssistant;

if (strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest') {
  $openai = new ChatGAssistant(OPENAI_API_KEY);

  $tid = trim($_POST['thid']);
  $m = $openai->list_messages($tid);
  echo json_encode($m);die;
}
