<?php require 'db.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Tarefas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <div class="content-wrapper p-4">
        <div class="container">
            <h2 class="mb-4">📋 Lista de Tarefas</h2>

            <!-- Formulário -->
            <div class="card card-primary">
                <div class="card-header">Nova Tarefa</div>
                <div class="card-body">
                    <form id="formTarefa">
                        <div class="mb-3">
                            <label class="form-label">Título</label>
                            <input type="text" name="titulo" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descrição</label>
                            <textarea name="descricao" class="form-control"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Adicionar</button>
                    </form>
                </div>
            </div>

            <!-- Lista -->
            <div class="card mt-4">
                <div class="card-header">Tarefas</div>
                <div class="card-body">
                    <table class="table table-bordered" id="tabelaTarefas">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Descrição</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
function carregarTarefas() {
    $.post('ajax.php', {action: 'list'}, function(data) {
        let tarefas = JSON.parse(data);
        let html = '';
        tarefas.forEach(t => {
            html += `
                <tr>
                    <td>${t.id}</td>
                    <td>${t.titulo}</td>
                    <td>${t.descricao}</td>
                    <td>${t.concluida == 1 ? '<span class="badge bg-success">Concluída</span>' : '<span class="badge bg-warning">Pendente</span>'}</td>
                    <td>
                        ${t.concluida == 0 ? `<button class="btn btn-sm btn-primary" onclick="concluir(${t.id})">✔</button>` : ''}
                        <button class="btn btn-sm btn-danger" onclick="excluir(${t.id})">🗑</button>
                    </td>
                </tr>
            `;
        });
        $('#tabelaTarefas tbody').html(html);
    });
}

$('#formTarefa').submit(function(e) {
    e.preventDefault();
    $.post('ajax.php', $(this).serialize() + "&action=add", function(res) {
        if(res == "ok") {
            $('#formTarefa')[0].reset();
            carregarTarefas();
        }
    });
});

function concluir(id) {
    $.post('ajax.php', {id: id, action: 'done'}, function(res) {
        if(res == "ok") carregarTarefas();
    });
}

function excluir(id) {
    if(confirm("Deseja realmente excluir?")) {
        $.post('ajax.php', {id: id, action: 'delete'}, function(res) {
            if(res == "ok") carregarTarefas();
        });
    }
}

$(document).ready(function() {
    carregarTarefas();
});
</script>
</body>
</html>