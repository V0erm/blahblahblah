<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>About Me</title>
</head>
<body>

<h1>About Me</h1>

<p><strong>User ID:</strong> <?= $id ?></p>
<p><strong>Name:</strong> <?= htmlspecialchars($name) ?></p>
<p><strong>Age:</strong> <?= htmlspecialchars($age) ?></p>
<p><strong>Fave games:</strong> <?= htmlspecialchars($favgames) ?></p>
<p><strong>Description:</strong> <?= htmlspecialchars($description) ?></p>

</body>
</html>
