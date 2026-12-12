<?php
require_once __DIR__ . '/../configs/database.php';

// truy vấn nhiều dòng dữ liệu
function getAll($sql, $params = [])
{
  global $conn;
  $stm = $conn->prepare($sql);

  $stm->execute($params);

  $result = $stm->fetchAll(PDO::FETCH_ASSOC);

  return $result;
}

// Đếm số lượng dòng trả về
function getRows($sql)
{
  global $conn;

  $stm = $conn->prepare($sql);
  $stm->execute();
  $result = $stm->rowCount();
  return $result;
}

// truy vấn 1 dòng dữ liệu 
function getOne($sql, $params = [])
{
  global $conn;
  $stm = $conn->prepare($sql);

  $stm->execute($params);

  $result = $stm->fetch(PDO::FETCH_ASSOC);

  return $result;
}

// Insert dữ liệu 
function insert($table, $data)
{
  // $data sẽ có dạng là mảng
  // $data = [
  //   'tên cột' => 'dữ liệu'
  // ]

  global $conn;

  $keys = array_keys($data);
  $cot = implode(',', $keys); // vd name, age
  $values = ':' . implode(',:', $keys); // vd :name,:age

  $sql = "INSERT INTO $table ($cot) VALUES($values)";

  $stm = $conn->prepare($sql);
  $result = $stm->execute($data);

  return $result;
}

//Update dữ liệu
function update($table, $data, $condition = '')
{
  $update = '';
  global $conn;
  foreach ($data as $key => $values) {
    $update .= $key . '=:' . $key . ',';
  }
  $update = trim($update, ',');

  if (!empty($condition)) {
    $sql = "UPDATE $table SET $update WHERE $condition";
  } else {
    $sql = "UPDATE $table SET $update";
  }

  $stm = $conn->prepare($sql);

  $result = $stm->execute($data);
  return $result;
}

// xóa dữ liệu 
function delete($table, $condition, $params = [])
{

  global $conn;

  $sql = "DELETE FROM $table WHERE $condition";

  $stm = $conn->prepare($sql);

  $result = $stm->execute($params);
  return $result;
}

// Hàm lấy ID dữ liệu mới insert
function lastID()
{
  global $conn;

  return $conn->lastInsertId();
}
