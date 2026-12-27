<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/validate.php';
require __DIR__ . '/upload.php';

$errors = [];
$data = ['module_title' => '', 'description' => '', 'level' => 'Beginner', 'duration_weeks' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = readModuleForm();
    $imageFile = saveImage($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO modules (module_title, description, level, duration_weeks, image)
                 VALUES (:module_title, :description, :level, :duration_weeks, :image)'
            );
            $stmt->execute($data + ['image' => $imageFile]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            removeImage($imageFile);
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$heading = 'Add module';
$button = 'Add module';
require __DIR__ . '/form.php';
