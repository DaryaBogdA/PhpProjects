<!DOCTYPE html>
<html lang="ru">
<head>
    <?php $website_title = "Список задач"; require "blocks/head.php"; ?>
</head>
<body>
<?php require_once 'blocks/header.php'; ?>



<?php
session_start();
require_once "lib/db.php";

if (!isset($_SESSION['id'])) {
    echo '<div class="alert alert-warning">Войдите в систему чтобы видеть задачи</div>';
} else {
    echo '<button data-bs-toggle="modal" data-bs-target="#add_task_modal" class="btn btn-primary mb-3">Создать задачу</button>';

    if ($_SESSION['role'] == 'ADMIN') {
        $sql = 'SELECT tasks.*, users.login as user_login FROM tasks 
                LEFT JOIN users ON tasks.user_id = users.id 
                ORDER BY tasks.created_at';
        $query = $pdo->prepare($sql);
        $query->execute();
        $isAdmin = true;
    } else {
        $sql = 'SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at';
        $query = $pdo->prepare($sql);
        $query->execute([$_SESSION['id']]);
        $isAdmin = false;
    }

    if ($query->rowCount() == 0) {
        echo '<div class="alert alert-info">Задач пока нет</div>';
    } else {
        echo '<table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>';

        if ($isAdmin) {
            echo '<th>Пользователь</th>';
        }

        echo '<th>id</th>
              <th>Заголовок</th>
              <th>Описание</th>
              <th>Статус</th>
              <th>Дата создания</th>
              <th>Дата обновления</th>
              </tr>
              </thead>
              <tbody>';

        while ($row = $query->fetch(PDO::FETCH_OBJ)) {
            $status = 'bg-secondary';
            if ($row->status == 'InProgress') $status = 'bg-primary';
            if ($row->status == 'Ready For Review') $status = 'bg-warning';
            if ($row->status == 'Done') $status = 'bg-success';

            echo '<tr>';

            if ($isAdmin) {
                echo '<td>' . $row->user_login . '</td>';
            }

            echo '<td>' . htmlspecialchars($row->id) . '</td>
                  <td>' . htmlspecialchars($row->title) . '</td>
                  <td>' . htmlspecialchars($row->description) . '</td>
                  <td><span class="badge ' . $status . '">' . $row->status . '</span></td>
                  <td>' . date('d.m.Y H:i', strtotime($row->created_at)) . '</td>
                  <td>' . date('d.m.Y H:i', strtotime($row->updated_at)) . '</td>
                  </tr>';
        }

        echo '</tbody></table>';
    }
}
?>

<div class="modal fade" id="add_task_modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <h1 class="card-title text-center">Добавить задачу</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                <form>
                    <label class="form-label" for="title">Название</label>
                    <input class="form-control" type="text" name="title" id="title">

                    <label class="form-label" for="description">Описание</label>
                    <input class="form-control" type="text" name="description" id="description">

                    <div class="text-danger" id="error"></div>
                    <br>
                    <button class="btn btn-primary" type="button" id="btn_add_task">Добавить</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $('#btn_add_task').click(function (){
        let title = $('#title').val()
        let description = $('#description').val()

        $.ajax({
            url: 'ajax/addTask.php',
            type: 'POST',
            cache: false,
            data: {
                'title': title,
                'description': description
            },
            dataType: 'html',
            success: function(data) {
                if (data === "success") {
                    $("#error").hide();
                    $('#add_task_modal').modal('hide');
                    $('#title').val('');
                    $('#description').val('');
                } else {
                    $("#error").show();
                    $("#error").text(data);
                }
            }
        });
    })
</script>
</body>
</html>
