<?php

require 'db.php';

/**
 * Insert a record into a table
 * Usage: db_insert('users', ['username' => 'wiseman', 'email' => 'test@goa.com']);
 */
function db_insert($table, $data) {
    global $pdo;
    
    $columns = implode(', ', array_keys($data));
    $placeholders = implode(', ', array_fill(0, count($data), '?'));
    
    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array_values($data));
    
    return $pdo->lastInsertId();
}

/**
 * Fetch a single record by a specific column (e.g., ID or Username)
 */
function db_find($table, $column, $value) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM $table WHERE $column = ? LIMIT 1");
    $stmt->execute([$value]);
    return $stmt->fetch();
}

/**
 * Fetch all records from a table
 */
function db_get_all($table) {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM $table");
    return $stmt->fetchAll();
}

/**
 * Update a record by ID
 */
function db_update($table, $id, $data) {
    global $pdo;
    
    $fields = "";
    foreach ($data as $key => $value) {
        $fields .= "$key = ?, ";
    }
    $fields = rtrim($fields, ", ");
    
    $sql = "UPDATE $table SET $fields WHERE id = ?";
    $values = array_values($data);
    $values[] = $id; // Add ID for the WHERE clause
    
    $stmt = $pdo->prepare($sql);
    return $stmt->execute($values);
}

/**
 * Delete a record by ID
 */
function db_delete($table, $id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM $table WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        $delete = $pdo->prepare("DELETE FROM $table WHERE id = ?");
        return $delete->execute([$id]);
    }
    return false;
}

/**
 * Fetch all tasks belonging to a specific user
 * Usage: $userTasks = db_get_tasks_by_user($_SESSION['user_id']);
 */
function db_get_tasks_by_user($user_id) {
    global $pdo;
    
    $sql = "SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);
    
    return $stmt->fetchAll();
}