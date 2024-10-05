<?php

require_once(__DIR__ . '/vendor/autoload.php');
require_once(__DIR__ . '/ChatGAssistant.php');
require_once(__DIR__ . '/config.php');

use ChatGPTA\ChatGAssistant;

$openai = new ChatGAssistant(OPENAI_API_KEY);

if (strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest') {
  if (isset($_POST['thid'])) {
    $tid = trim($_POST['thid']);
    $m = $openai->list_messages($tid);
    $messages = $m['data'];
    $textArr = [];
    foreach ($messages as $key => $val) {
      if ($val['role'] == 'user') {
        $textArr[$val['id']] = $val['content']['0']['text']['value'];
      }
    }
    $runs = $openai->list_runs($tid);
    $runArr = [];
    foreach ($runs['data'] as $k => $run) {
      if (isset($run['metadata']['query_msg'])) {
        $runArr[] = $run['metadata']['query_msg'];
      }
    }
    $runsMessages = array_filter($runArr);

    $duplicates = array_intersect($textArr, array_unique(array_diff_assoc($textArr, array_unique($textArr))));
    $commonMsg = array_intersect(array_keys($duplicates), $runsMessages);
    $commonMsgFinal = array_flip($commonMsg);
    $excludedMsg = array_diff_key($duplicates, $commonMsgFinal);
    $filterMsg = array_diff_assoc($textArr, $excludedMsg);
    if (count($excludedMsg) > 0) {//remove duplicate messages sometimes create when run thread
      foreach ($excludedMsg as $mid => $txt) {
        $openai->remove_message($tid, $mid);
      }
    }
    $final_msg = [];
    foreach ($filterMsg as $k => $msgText) {
      $final_msg[] = ['id' => $k, 'text' => $msgText];
    }
    echo json_encode($final_msg);
    die;
  }
  if (isset($_POST['l'])) {
    $additional_messages = [];
    $content = trim($_POST['msg']);
    $additional_messages[] = [
        'role' => 'user',
        'content' => $content
    ];
    $client = OpenAI::client(OPENAI_API_KEY);
    if (basename($_POST['l']) == 'qa.php') {
      $assistants = $openai->list_assistants();
      if (count($assistants) < 1) {
        echo json_encode(['msg' => 'No assistant available']);
        die;
      }
      $aid = $assistants[0]['id'];

      $tid = $_POST['tid'];
      $stream = $client->threads()->runs()->createStreamed(
              threadId: $tid,
              parameters: [
                  'assistant_id' => $aid,
                  'additional_messages' => $additional_messages,
                  'metadata' => ['query_msg' => $content]
              ],
      );

      foreach ($stream as $response) {
        if ($response->event == 'thread.run.completed') {
          $runID = $response->response->id;
          $messages = $openai->list_messages($tid);
          $msgs = $messages['data'];
          $key = array_search($runID, array_column($msgs, 'run_id'));
          echo json_encode(['msg' => $msgs[$key]['content']['0']['text']['value']]);
          die;
        }
      }
      echo json_encode(['data' => 'asdsa']);
      die;
    }

    // file analyzer window
    if (basename($_POST['l']) == 'fan.php') {
      $assistants = $openai->list_assistants();
      if (count($assistants) < 1) {
        echo json_encode(['msg' => 'No assistant available']);
        die;
      }
      $aid = $assistants[0]['id'];
      $tid = $_POST['tid'];
      if(isset($_FILES['fsr'])){
        $filename = $_FILES['fsr']['name'];
      }
      

      if (isset($_POST['doc'])) {
        $filename = trim($_POST['doc']);
        $file_path = '../docs/' . $filename;
        $file_type = mime_content_type($file_path);
        $fileList = $openai->list_files();
        if (isset($fileList['data'])) {
          $key = array_search($file_path, array_column($fileList['data'], 'filename'));
          echo json_encode(['kkk' => $key]);
          die;
        }
        return;
        $data = $openai->create_file(
                $file_name,
                'assistants',
                $file_type
        );
        if (!empty($data['id'])) {
          $additional_messages['attachments'] = ['file_id' => $data['id'], 'tools' => ['type' => 'code_interpreter']];
        }
        $stream = $client->threads()->runs()->createStreamed(
                threadId: $tid,
                parameters: [
                    'assistant_id' => $aid,
                    'additional_messages' => $additional_messages,
                    'metadata' => ['query_msg' => $content]
                ],
        );
      }

      if (file_exists('./docs/' . $_FILES['fsr']['name'])) {
        echo json_encode(['error' => true, 'msg' => 'File already exist']);
        die;
      }

// Check file size
      if ($_FILES['fsr']['size'] > 500000) {
        echo json_encode(['error' => true, 'msg' => 'file is too big']);
        die;
      }

      $target_dir = './docs/';
      $target_file = $target_dir . basename($_FILES['fsr']['name']);
      if (move_uploaded_file($_FILES['fsr']['tmp_name'], $target_file)) {
        $data = $openai->create_file(
                $target_file,
                'assistants',
                $file_type
        );
      } else {
        echo json_encode(['error' => true, 'msg' => 'error']);
        die;
      }
    }
  }
}
