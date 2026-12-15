<?php

require __DIR__ . '/src/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: my-teams.php');
    exit;
}

$id = filter_var(
    $_POST['id'] ?? '',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

$deleted = false;

if ($id !== false) {
    $statement = getDb()->prepare('DELETE FROM team WHERE id = :id');
    $statement->execute(['id' => $id]);
    $deleted = $statement->rowCount() > 0;
}

header('Location: my-teams.php' . ($deleted ? '?deleted=1' : ''), true, 303);
exit;