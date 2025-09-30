<?php
require 'db.php';

$action = $_POST['action'] ?? '';

if ($action == 'add') {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];

    $stmt = $pdo->prepare("INSERT INTO tarefas (titulo, descricao) VALUES (?, ?)");
    $stmt->execute([$titulo, $descricao]);

    echo "ok";
}

if ($action == 'list') {
    $stmt = $pdo->query("SELECT * FROM tarefas ORDER BY id DESC");
    $tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($tarefas);
}

if ($action == 'done') {
    $id = $_POST['id'];
    $stmt = $pdo->prepare("UPDATE tarefas SET concluida = 1 WHERE id = ?");
    $stmt->execute([$id]);
    echo "ok";
}

if ($action == 'delete') {
    $id = $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM tarefas WHERE id = ?");
    $stmt->execute([$id]);
    echo "ok";
}