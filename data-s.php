<?php
require_once(__DIR__ . '/ChatGAssistant.php');
require_once(__DIR__ . '/config.php');

use ChatGPTA\ChatGAssistant;

if (strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest') {
  $openai = new ChatGAssistant(OPENAI_API_KEY);
  $tid = trim($_POST['thid']);
  $m = $openai->list_messages($tid);
  $messages = $m['data'];
  $textArr = [];
  foreach ($messages as $key => $val) {
    if($val['role'] == 'user'){
      $textArr[$val['id']] = $val['content']['0']['text']['value'];
    }
  }
  $runs = $openai->list_runs($tid);
  $runArr = [];
  foreach($runs['data'] as $k => $run){
    if(isset($run['metadata']['query_msg'])){
      $runArr[] = $run['metadata']['query_msg'];
    }
  }
  $runsMessages = array_filter($runArr);
    
  $duplicates = array_intersect($textArr, array_unique(array_diff_assoc($textArr, array_unique($textArr))));
  $commonMsg = array_intersect(array_keys($duplicates),$runsMessages);
  $commonMsgFinal = array_flip($commonMsg);
  $excludedMsg = array_diff_key($duplicates,$commonMsgFinal);
  $filterMsg = array_diff_assoc($textArr,$excludedMsg);
  if(count($excludedMsg) > 0){//remove duplicate messages sometimes create when run thread
    foreach($excludedMsg as $mid => $txt){
      $openai->remove_message($tid,$mid);
    }
  }
  $final_msg = [];
  foreach($filterMsg as $k => $msgText){
    $final_msg[] = ['id' => $k, 'text' => $msgText];
  }
  echo json_encode($final_msg);die;
}
