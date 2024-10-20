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
        echo json_encode(['error' => true, 'msg' => 'No assistant available']);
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
        } else {
          $last_error = (array) $response->response->lastError;
          if (!empty($last_error)) {
            echo json_encode(['error' => true, 'msg' => $response->response->status . ': ' . $last_error['code'] . ': ' . $last_error['message']]);
            die;
          }
        }
      }
      echo json_encode(['data' => 'asdsa']);
      die;
    }

    // file analyzer window
    if (basename($_POST['l']) == 'fan.php') {
      $assistants = $openai->list_assistants();
      if (count($assistants) < 1) {
        echo json_encode(['error' => true, 'msg' => 'No assistant available']);
        die;
      }
      $aid = '';
      foreach ($assistants as $assistant) {
        $key = array_search('file_search', array_column($assistant['tools'], 'type'));
        if ($key !== false) {
          $aid = $assistant['id'];
        }
      }
      if (empty($aid)) {
        echo json_encode(['error' => true, 'msg' => 'There are no assistant available for file search']);
        die;
      }

      $tid = $_POST['tid'];
      $file_id = '';

      if (isset($_FILES['fsr'])) {// if select file for upload
        $filename = $_FILES['fsr']['name'];
        if (!empty($filename)) {
          if (file_exists('./docs/' . $filename)) {
            echo json_encode(['error' => true, 'msg' => 'File already exist']);
            die;
          }

// Check file size
          if ($_FILES['fsr']['size'] > 50000000) {
            echo json_encode(['error' => true, 'msg' => 'file is too big']);
            die;
          }

          $target_dir = './docs/';
          $ext = pathinfo($filename, PATHINFO_EXTENSION);
          $rep_name = str_replace('.' . $ext, '', $filename);
          $docname = str_replace([',', ' ', '-', '.'], '_', $rep_name);
          $target_file = $target_dir . $docname . '.' . $ext;
          if (file_exists($target_file)) {
            echo json_encode(['error' => true, 'msg' => 'file exist']);
            die;
          }
          move_uploaded_file($_FILES['fsr']['tmp_name'], $target_file);
          $file_type = $_FILES['fsr']['type'];
          $data = $openai->create_file(
                  $target_file,
                  'assistants',
                  $file_type
          );
          if (!empty($data['id'])) {
            $file_id = $data['id'];
          }
        }
      }

      if (isset($_POST['doc'])) {
        $filename = trim($_POST['doc']);
        if (!empty($filename)) {
          $file_path = './docs/' . $filename;
          $basename = basename($file_path);
          $file_type = mime_content_type($file_path);
          $fileList = $openai->list_files();
          if (isset($fileList['data'])) {
            $filenameArr = array_column($fileList['data'], 'filename', 'id');
            $trName = [];
            foreach ($filenameArr as $k => $fn) {
              $trName[$k] = basename($fn);
            }
            $key = array_search($basename, $trName);
            if ($key !== false) {// file exist
              $file_id = $key;
            }
          }
        }
      }

      if (empty($file_id)) {
        echo json_encode(['error' => true, 'msg' => 'Please choose a file first']);
        die;
      }
      $type = $_POST['type'];
      $attachments = [['file_id' => $file_id, 'tools' => [['type' => $type]]]];
      $additional_messages[0]['attachments'] = $attachments;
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
        } else {
          $last_error = (array) $response->response->lastError;
          if (!empty($last_error)) {
            echo json_encode(['error' => true, 'msg' => $response->response->status . ': ' . $last_error['code'] . ': ' . $last_error['message']]);
            die;
          }
        }
      }
    }
  }
}
