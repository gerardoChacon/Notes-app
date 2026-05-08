<?php

require "connection.php";

$notes = $conn->query("SELECT * FROM notes");



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes App</title>
    <link rel="stylesheet" href="./assets/styles/styles.css">
    <link rel="icon" href="./assets/images/d456ed92-c53c-40f0-8447-d560d6d72eea.png" type="image/x-icon">
</head>
<body>

    <nav class="nav">
        <img class="nav-item logo" src="./assets/images/d456ed92-c53c-40f0-8447-d560d6d72eea.png" alt="Notes App Logo" >
        <a class="nav-item" href="add.php">Create new note</a>
        <a class="nav-item" href="">Proyectos</a>
        <a class="nav-item" href="">To do</a>
    </nav>

    <h1 class="title">Notes App</h1>
    
    <div class="container">
         <?php if ($notes->rowCount() == 0): ?>
            <p class="warning" >Not notes yet</p>
            <a href="add.php">Create new note</a>
        <?php else : ?>
        <table class="table">
            <tr>
                <th>Note</th>
                <th>Date</th>
                <th>Time</th>
                <th>Category</th>
                <th>Actions</th>
                <th><a class="btn btn-add" href="add.php">+</a></th>
            </tr>
            <?php foreach ($notes as $note): ?>
            <tr>
                <td><?=$note["title"]?></td>
                <td><?= date ('d/m/y', strtotime($note["creation_date"]))?></td>
                <td><?= date ('H:i:s', strtotime($note["creation_date"]))?></td>
                <td><?=$note["category"]?></td>
                <td class="actions">
                    <a class="btn btn-edit"href="edit.php?id=1">Edita</a>
                    <form action="delete.php" method="POST">
                        <input type="hidden" name="id" value="<?=$note["id"]?>">
                        <button class="btn btn-delete" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach ?>
            <?php endif ?>
        </table>
    </div>
    
</body>
</html>