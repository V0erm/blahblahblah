<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Article</title>
</head>
<body style="background:#111;color:#eee;font-family:Arial;padding:20px;">

<h1>Edit Article</h1>

<form method="POST" action="/articles/edit/<?= $article['id'] ?>">
    <label>Title:</label><br>
    <input type="text" name="title" value="<?= htmlspecialchars($article['title']) ?>" required><br><br>

    <label>Content:</label><br>
    <textarea name="content" rows="6" required><?= htmlspecialchars($article['content']) ?></textarea><br><br>

    <button type="submit">Save</button>
</form>

</body>
</html>
