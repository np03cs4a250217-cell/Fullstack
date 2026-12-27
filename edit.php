<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/validate.php';
require __DIR__ . '/upload.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT module_title, description, level, duration_weeks, image
     FROM modules WHERE module_id = :id'
);
$stmt->execute(['id' => $id]);
$data = $stmt->fetch();
if (!$data) {
    exit('Record not found.');
}

$oldImage = $data['image'];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = readModuleForm();
    $imageFile = saveImage($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE modules
                 SET module_title = :module_title, description = :description,
                     level = :level, duration_weeks = :duration_weeks,
                     image = COALESCE(:image, image)
                 WHERE module_id = :id'
            );
            $stmt->execute($data + ['image' => $imageFile, 'id' => $id]);
            if ($imageFile !== null) {
                removeImage($oldImage);
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            removeImage($imageFile);
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$heading = 'Edit module';
$button = 'Save changes';
require __DIR__ . '/form.php';
