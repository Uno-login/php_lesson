<!-- connection.php -->
<?php
require_once('config.php');

function connectPdo()
{
    try {
        return new PDO(DSN, DB_USER, DB_PASSWORD);
    } catch (PDOException $e) {
        echo $e->getMessage();
        exit();
    }
}

function getAllRecords()
{
    $dbh = connectPdo();
    $sql = "SELECT * FROM todos WHERE deleted_at IS NULL";
    return $dbh->query($sql)->fetchAll();
}

function createTodoData($todoText)
{
    $dbh = connectPdo();
    //  var_dump($dbh);
    //  exit();
    //  object(PDO)#1 (0) { }
    $sql = "INSERT INTO todos (content) VALUES ('" . $todoText . "')";
    $dbh->query($sql);
}


function getTodoTextById($id)
{
    $dbh = connectPdo();
    $sql = "SELECT * FROM todos WHERE deleted_at IS NULL AND id = $id";
    $data = $dbh->query($sql)->fetch();
    return $data['content'];
}

function updateTodoData($post)
{
    $dbh = connectPdo();
    $sql = "UPDATE todos SET content = '" . $post['content'] . "' WHERE id = " . $post['id'];
    $dbh->query($sql);
}

function deleteTodoData($id)
{
    $dbh = connectPdo();
    $now = date('Y-m-d H:i:s');
    // $sql = "UPDATE todos SET deleted_at = $now WHERE id = $id ";
    $sql = "UPDATE todos SET deleted_at ='" . $now . "' WHERE id = " . $id;

    // var_dump($sql);
    // exit();
    // array(1) { ["id"]=> string(1) "2" } string(63) "UPDATE todos SET deleted_at ="2025-11-20 06:09:30" WHERE id = 2"

    $dbh->query($sql);
}











