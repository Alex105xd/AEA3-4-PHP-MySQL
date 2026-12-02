<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form.php");
    exit;
}

// Recuperar los datos del formulario
$title = trim($_POST["title"] ?? "");
$genre = $_POST["genre"] ?? "";
$status = $_POST["status"] ?? "";
$description = trim($_POST["description"] ?? "");

// Valores permitidos
$validGenres = ["aventura", "estrategia", "esports", "rol"];
$validStatuses = ["pending", "playing", "finished"];

// Validar los datos
if (
    $title === "" ||
    $description === "" ||
    !in_array($genre, $validGenres, true) ||
    !in_array($status, $validStatuses, true) ||
    strlen($title) > 150
) {
    http_response_code(400);

    require "header.php";

    echo "<h1>Formulari incomplet o incorrecte</h1>";
    echo "<p>Comproveu que tots els camps siguin vàlids.</p>";
    echo '<a href="form.php">Tornar al formulari</a>';

    include "footer.php";

    exit;
}

// Conectar con MySQL
require "db.php";

// Preparar la consulta
$sql = "INSERT INTO games
        (title, genre, status, description)
        VALUES
        (:title, :genre, :status, :description)";

$stmt = $pdo->prepare($sql);

// Insertar los datos
$stmt->execute([
    ":title" => $title,
    ":genre" => $genre,
    ":status" => $status,
    ":description" => $description
]);

$id = $pdo->lastInsertId();

require "header.php";

?>

<h1>Videojoc afegit correctament!</h1>

<p>
    <strong>Identificador:</strong>
    <?= $id ?>
</p>

<p>
    <strong>Títol:</strong>
    <?= htmlspecialchars($title) ?>
</p>

<p>
    <strong>Gènere:</strong>
    <?= htmlspecialchars($genre) ?>
</p>

<p>
    <strong>Estat:</strong>
    <?= htmlspecialchars($status) ?>
</p>

<p>
    <strong>Descripció:</strong>
    <?= nl2br(htmlspecialchars($description)) ?>
</p>

<a href="index.php">Veure la meva col·lecció</a>

<?php include "footer.php"; ?>