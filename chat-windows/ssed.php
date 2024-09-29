<?php

include '../vendor/autoload.php';

use Hhxsv5\SSE\Event;
use Hhxsv5\SSE\SSE;
use Hhxsv5\SSE\StopSSEException;

require_once('../ChatGAssistant.php');
require_once('../config.php');

use ChatGPTA\ChatGAssistant;

header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('X-Accel-Buffering: no');

$openai = new ChatGAssistant(OPENAI_API_KEY);
$callback = function () {
  $id = mt_rand(1, 1000);
  $news = [['id' => $id, 'title' => 'title ' . $id, 'content' => 'content ' . $id]];
  if (empty($news)) {
    return false;
  }
  $shouldStop = false;
  if ($shouldStop) {
    throw new StopSSEException();
  }
  return json_encode(compact('news'));
};
(new SSE(new Event($callback, 'news')))->start();
