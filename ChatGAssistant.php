<?php

namespace ChatGPTA;

/**
 * 
 */
class ChatGAssistant {

  private $api_key;
  private $assistant_id;
  private $base_url;
  private $version_header;
  public $has_tool_calls = false;
  public $tool_call_id = null;

  public function __construct(
          $api_key,
          $assistant_id = null,
          $base_url = 'https://api.openai.com/v1',
          $version_header = 'OpenAI-Beta: assistants=v2'
  ) {
    $this->api_key = $api_key;
    $this->assistant_id = $assistant_id;
    $this->base_url = $base_url;
    $this->version_header = $version_header;
  }

  /**
   * create an assistant
   * @param string $name
   * @param string $instructions
   * @param array $tools
   * @param string $model
   * @return string
   * @throws \Exception
   */
  public function create_assistant($name, $instructions, $tools, $model = 'gpt-4o', $tool_resources
          = []) {
    $params = array(
        'name' => $name,
        'instructions' => $instructions,
        'model' => $model,
        'tools' => $tools
    );
    if (!empty($tool_resources)) {
      $params['tool_resources'] = $tool_resources;
    }
    $response = $this->send_post_request('/assistants', $params);
    return $response;
  }

  /**
   * get assistant
   * @param type $assistant_id
   * @return type
   */
  public function get_assistant($assistant_id) {
    $response = $this->send_get_request('/assistants/' . $assistant_id);
    return $response;
  }

  /**
   * modify an existing assistant
   * @param string $name
   * @param string $instructions
   * @param array $tools
   * @return string
   * @throws \Exception
   */
  public function modify_assistant($assistant_id, $name, $instructions, $tools, $model
          = 'gpt-4o', $tool_resources = []) {
    $params = array(
        'name' => $name,
        'instructions' => $instructions,
        'model' => $model,
        'tools' => $tools
    );
    if (!empty($tool_resources)) {
      $params['tool_resources'] = $tool_resources;
    }
    $response = $this->send_post_request('/assistants/' . $assistant_id, $params);

    return $response;
  }

  /**
   * get all assistant
   * @return array
   */
  public function list_assistants() {
    $response = $this->send_get_request('/assistants');

    if (empty($response['data'])) {
      return array();
    }
    return $response['data'];
  }

  /**
   * 
   * @param type $assistant_id
   * @return array
   */
  public function remove_assistant($assistant_id) {
    $response = $this->send_post_request('/assistants/' . $assistant_id, null, 'DELETE');
    return $response;
  }

  /**
   * create a new thread
   * @param string $content
   * @param string $role
   * @return string
   * @throws \Exception
   */
  public function create_thread($role, $content, $file_ids, $vector_store_ids) {
    $params = array();
    $messages = [];
    if (!empty($role)) {
      $msg = ['role' => $role, 'content' => $content];
      $messages[] = $msg;
      $params['messages'] = $messages;
      $params['metadata'] = $msg;
    }
    $tool_resources = [];
    if (!empty($file_ids)) {
      $tool_resources['code_interpreter']['file_ids'] = $file_ids;
      $params['tool_resources'] = $tool_resources;
    }
    if (!empty($vector_store_ids)) {
      $tool_resources['file_search']['vector_store_ids'] = [$vector_store_ids];
      $params['tool_resources'] = $tool_resources;
    }
    $response = $this->send_post_request('/threads', $params);
    return $response;
  }

  /**
   * 
   * @param string $id
   * @param array $tool_resources
   * @return array
   */
  public function modify_thread($id, $file_ids, $vector_store_ids) {
    $params = array();
    $tool_resources = [];
    if (!empty($file_ids)) {
      $tool_resources['code_interpreter']['file_ids'] = $file_ids;
      $params['tool_resources'] = $tool_resources;
    }
    if (!empty($vector_store_ids)) {
      $tool_resources['file_search']['vector_store_ids'] = [$vector_store_ids];
      $params['tool_resources'] = $tool_resources;
    }
    $response = $this->send_post_request('/threads/' . $id, $params);
    return $response;
  }

  /**
   * 
   * @param type $thread_id
   * @return type
   * @throws \Exception
   */
  public function get_thread($thread_id) {
    $response = $this->send_get_request('/threads/' . $thread_id);

    return $response;
  }

  /**
   * delete a thread
   * @param type $thread_id
   * @return array
   */
  public function remove_thread($thread_id) {
    $response = $this->send_post_request('/threads/' . $thread_id, null, 'DELETE');
    return $response;
  }

  /**
   * add a message to thread
   * @param string $thread_id
   * @param string $content
   * @param string $role
   * @return bool
   * @throws \Exception
   */
  public function add_message($thread_id, $content, $role = 'user', $file_id = '', $tool_type
          = []) {
    // Check if any latest run requires_action
    // Before adding a new message to the thread
    $runs = $this->list_runs($thread_id);

    if (count($runs) > 0) {
      $last_run = $runs['data'][0];

      if ($last_run['status'] == 'requires_action') {
        $this->has_tool_calls = true;
        $this->tool_call_id = $last_run['id'];
        return false;
      } else {
        $this->has_tool_calls = false;
        $this->tool_call_id = null;
      }
    }
    $params = array();
    $params['role'] = $role;
    $params['content'] = $content;
    if (!empty($file_id)) {
      $params['attachments'] = [['file_id' => $file_id, 'tools' => [['type' => $tool_type]]]];
    }
    $response = $this->send_post_request(
            "/threads/{$thread_id}/messages",
            $params
    );
    return $response;
  }

  /**
   * modify content role etc not works, only metadata edit possible
   * @param type $thread_id
   * @param type $message_id
   * @param type $content
   * @param type $role
   * @return type
   */
  public function modify_message($thread_id, $message_id, $content, $role = "user", $file_id
          = '', $tool_type = []) {

    $params = array();
    $params['role'] = $role;
    $params['content'] = $content;
    $params['attachments'] = [['file_id' => $file_id, 'tools' => [['type' => $tool_type]]]];

    $response = $this->send_post_request(
            '/threads/' . $thread_id . '/messages/' . $message_id,
            $params
    );

    return $response;
  }

  /**
   * 
   * @param type $thread_id
   * @param type $message_id
   * @return type
   * @throws \Exception
   */
  public function get_message($thread_id, $message_id) {
    $response = $this->send_get_request("/threads/{$thread_id}/messages/{$message_id}");
    return $response;
  }

  /**
   * get message list
   * @param type $thread_id
   * @return array
   */
  public function list_messages($thread_id) {
    $response = $this->send_get_request("/threads/{$thread_id}/messages");
    return $response;
  }

  /**
   * delete a message
   * @param type $thread_id
   * @param type $message_id
   * @return type
   */
  public function remove_message($thread_id, $message_id) {
    $response = $this->send_post_request('/threads/' . $thread_id . '/messages/' . $message_id, null, 'DELETE');
    return $response;
  }

  /**
   * run a thread
   * @param string $thread_id
   * @return bool
   */
  public function run_thread($thread_id) {
    // Check if any latest run requires_action
    // Before creating and running a new thread
    $runs = $this->list_runs($thread_id);

    if (count($runs) > 0) {
      $last_run = $runs[0];

      if ($last_run['status'] == 'requires_action') {
        $this->has_tool_calls = true;
        $this->tool_call_id = $last_run['id'];
        return false;
      } else {
        $this->has_tool_calls = false;
        $this->tool_call_id = null;
      }
    }

    $run_id = $this->create_run($thread_id, $this->assistant_id);

    do {
      sleep(5);
      $run = $this->get_run($thread_id, $run_id);
    } while (!(
    $run['status'] == 'completed' || $run['status'] == 'requires_action'
    ));

    if ($run['status'] == 'requires_action') {
      $this->has_tool_calls = true;
      $this->tool_call_id = $run['id'];
      return $run['id'];
    } else if ($run['status'] == 'completed') {
      return $run['id'];
    }
    return false;
  }

  public function execute_tools(
          $thread_id,
          $execution_id,
          $optional_object = null
  ) {
    $run = $this->get_run($thread_id, $execution_id);
    $calls = $run['required_action']['submit_tool_outputs']['tool_calls'];
    $outputs = array();
    $log_entry = '';

    foreach ($calls as $call) {
      $method_name = $call['function']['name'];
      $method_args = json_decode($call['function']['arguments'], true);
      $callable = $optional_object ?
              array($optional_object, $method_name) : $method_name;

      if (is_callable($callable)) {
        $data = call_user_func_array(
                $callable,
                $method_args
        );
        array_push($outputs, array(
            'tool_call_id' => $call['id'],
            'output' => json_encode($data)
        ));
        $log_entry .= "$method_name -> " . print_r($method_args, true);
      } else {
        throw new \Exception("Failed to execute tool: The $method_name you provided is not callable");
      }
    }
    $this->write_log($log_entry);
    $this->has_tool_calls = false;
    return $outputs;
  }

  public function submit_tool_outputs($thread_id, $execution_id, $outputs) {
    $response = $this->send_post_request(
            "/threads/{$thread_id}/runs/{$execution_id}/submit_tool_outputs",
            array('tool_outputs' => $outputs)
    );
    $this->write_log("outputs -> " . print_r($outputs, true));

    if (empty($response['id'])) {
      throw new \Exception('Unable to submit tool outputs');
    }

    do {
      sleep(5);
      $run = $this->get_run($thread_id, $response['id']);
    } while (!(
    $run['status'] == 'completed' || $run['status'] == 'requires_action'
    ));

    if ($run['status'] == 'requires_action') {
      $this->has_tool_calls = true;
      $this->tool_call_id = $run['id'];
      return $run['id'];
    } else if ($run['status'] == 'completed') {
      return $run['id'];
    }
    return false;
  }

  /**
   * execute curl request
   * @param object $ch
   * @return type
   */
  private function execute_request($ch) {
    $response = curl_exec($ch);
    //$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
//    if ($errno = curl_errno($ch)) {
//      $response['curl_err'] = ['detail' => curl_error($ch), 'err_number' => $errno];
//    } else if ($http_code != 200) {
//      $response['curl_err'] = ['code' => $http_code, 'err_number' => $errno];
//      throw new \Exception(
//                      "OpenAI API Returned Unexpected HTTP code $http_code. " . print_r($response, true)
//      );
//    }
    curl_close($ch);
    return json_decode($response, true);
  }

  private function send_get_request($route) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "{$this->base_url}{$route}");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    if (ENVIROMENT == 'local') {
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
      curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        "Authorization: Bearer {$this->api_key}",
        'Content-Type: application/json',
        'Accept: application/json',
        $this->version_header
    ));
    return $this->execute_request($ch);
  }

  /**
   * send curl post request
   * @param string $route
   * @param array $payload
   * @param string $method
   * @param bool $is_file
   * @return type
   */
  private function send_post_request($route, $payload = null, $method = 'POST', $is_file
          = false) {
    $data = json_encode($payload);
    if ($route == '/threads' && array_search('tool_resources', $payload) !== false) {
      $data = json_encode($payload, JSON_FORCE_OBJECT);
    }
    if ($is_file) {
      $data = $payload;
    }
    $ch = curl_init();
    if (!empty($payload)) {
      curl_setopt(
              $ch,
              CURLOPT_POSTFIELDS,
              $data
      );
    }

    curl_setopt($ch, CURLOPT_URL, "{$this->base_url}{$route}");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    if ($method == 'POST') {
      curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    }
    if ($method == 'DELETE') {
      curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
    }
    //curl_setopt($ch, CURLOPT_POST, true);
    if (ENVIROMENT == 'local') {
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
      curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    }
    $contentType = 'application/json';
    if ($is_file) {
      $contentType = 'multipart/form-data';
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        "Authorization: Bearer {$this->api_key}",
        'Content-Type: ' . $contentType,
        'Accept: application/json',
        $this->version_header
    ));
    return $this->execute_request($ch);
  }

  /**
   * create a run for thread with additional message option
   * @param string $thread_id
   * @param string $assistant_id
   * @param array $meta
   * @return array
   * @throws \Exception
   */
  public function create_run($thread_id, $assistant_id, $role, $content, $meta = [], $stream
          = false, $attachments = []) {
    $params['assistant_id'] = $assistant_id;
    $additional_messages = [];
    if (!empty($role)) {//send role & content from script to include an additional msg
      $additional_messages[] = [
          'role' => $role,
          'content' => $content
      ];
      if (!empty($attachments)) {
        $additional_messages['attachments'] = $attachments;
      }
      $params['additional_messages'] = $additional_messages;
      if (!empty($meta)) {
        $params['metadata'] = $meta;
      }
    }
    if ($stream) {
      $params['stream'] = true;
    }
    $response = $this->send_post_request('/threads/' . $thread_id . '/runs',
            $params
    );
    return $response;
  }

  /**
   * 
   * @param type $thread_id
   * @param type $run_id
   * @return array
   */
  public function get_run($thread_id, $run_id) {
    $response = $this->send_get_request("/threads/{$thread_id}/runs/{$run_id}");
    return $response;
  }

  /**
   * modify a run
   * @param type $thread_id
   * @param type $run_id
   * @return type
   */
  public function modify_run($thread_id, $run_id) {
    $response = $this->send_post_request("/threads/{$thread_id}/runs/{$run_id}");
    return $response;
  }

  /**
   * cancel a run
   * @param string $thread_id
   * @param string $run_id
   * @return array
   */
  public function cancel_run($thread_id, $run_id) {
    $response = $this->send_post_request('/threads/' . $thread_id . '/runs/' . $run_id . '/cancel');
    return $response;
  }

  /**
   * 
   * @param type $thread_id
   * @return type
   */
  public function list_runs($thread_id) {
    $response = $this->send_get_request("/threads/{$thread_id}/runs");
    return $response;
  }

  private function write_log($message) {
    $logFile = __DIR__ . '/tool_calls_log';
    $logEntry = date('Y-m-d H:i:s') . ' - ' . $message . PHP_EOL;

    if ($fileHandle = fopen($logFile, 'a')) {
      fwrite($fileHandle, $logEntry);
      fclose($fileHandle);
      return true;
    }
    return false;
  }

  /**
   * create/upload a new file
   * @param type $fileName
   * @param type $purpose
   * @param type $fileType
   * @return type
   */
  public function create_file($fileName, $purpose) {
    $params = [
        'file' => curl_file_create($fileName),
        'purpose' => $purpose
    ];
    $response = $this->send_post_request('/files', $params, 'POST', true);

    return $response;
  }

  /**
   * get the file
   * @param string $file_id
   * @return array
   */
  public function retrive_file($file_id) {
    $response = $this->send_get_request('/files/' . $file_id);
    return $response;
  }

  /**
   * get uploaded file list
   * @return type
   */
  public function list_files() {
    $response = $this->send_get_request("/files");
    return $response;
  }

  /**
   * delete a file
   * @param string $file_id
   * @return array
   */
  public function remove_file($file_id) {
    $response = $this->send_post_request('/files/' . $file_id, null, 'DELETE');
    return $response;
  }

  /**
   * create a vector store
   * @param array $file_ids
   * @param string $name
   * @return array
   */
  public function create_vs($file_ids, $name) {
    $params = [
        'file_ids' => $file_ids,
        'name' => $name
    ];
    $response = $this->send_post_request('/vector_stores', $params);

    return $response;
  }

  /**
   * get all vector stores
   * @return array
   */
  public function list_vectors() {
    $response = $this->send_get_request("/vector_stores");
    return $response;
  }

  /**
   * 
   * @param type $vid
   * @return type
   */
  public function retrive_vs($vid) {
    $response = $this->send_get_request('/vector_stores/' . $vid);
    return $response;
  }

  /**
   * delete a vector store
   * @param string $vid
   * @return array
   */
  public function remove_vector($vid) {
    $response = $this->send_post_request('/vector_stores/' . $vid, null, 'DELETE');
    return $response;
  }
}
