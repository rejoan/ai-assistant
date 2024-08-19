<?php

/**
 * 
 * @param string $input_name
 * @param array $edit
 * @return string
 */
function text_val($input_name, $edit, $alt_text = 'value') {
  if (isset($_POST[$input_name])) {
    return $_POST[$input_name];
  }
  if (isset($edit[$input_name])) {
    return $edit[$input_name];
  }
  if (isset($edit[$alt_text])) {
    return $edit[$alt_text];
  }
}

/**
 * 
 * @param mixed $select_name
 * @param string $option_val
 * @param array $edit
 * @return string
 */
function select_val($select_name, $option_val, $edit, $key_search = false) {
  if (isset($_POST[$select_name])) {
    if (is_array($_POST[$select_name])) {
      if (array_search($option_val, $_POST[$select_name]) !== false) {
        return 'selected="selected"';
      }
    }
    return $_POST[$select_name] == $option_val ? 'selected="selected"' : '';
  }

  if (isset($edit[$select_name])) {
    if (is_array($edit[$select_name])) {
      if (array_search($option_val, $edit[$select_name]) !== false) {
        return 'selected="selected"';
      }
    }
    return $edit[$select_name] == $option_val ? 'selected="selected"' : '';
  }
  if ($key_search) {
    if (isset($edit)) {
      if (array_key_exists($option_val, $edit)) {
        return 'selected="selected"';
      }
    }
  }
}

function connect_db() {
  mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

  $mysqli = new mysqli(HOST, DB_USER, DB_PASS, DB_NAME);
  if ($mysqli->connect_errno) {
    throw new RuntimeException('mysqli connection error: ' . $mysqli->connect_error);
  }
  $mysqli->set_charset('utf8mb4');
  if ($mysqli->errno) {
    throw new RuntimeException('mysqli error: ' . $mysqli->error);
  }
  return $mysqli;
}

function get_threads() {
  $mysqli = connect_db();
  $query = 'SELECT * FROM threads';
  $result = $mysqli->query($query);
  return $result;
}
