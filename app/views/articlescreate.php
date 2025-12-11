<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Create Article</title>
</head>
<body style="background:#111;color:#eee;font-family:Arial;padding:20px;">

<h1>Create Article</h1>

<form method="POST" action="/articles/create">
    <label>Title:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Content:</label><br>
    <textarea name="content" rows="6" required></textarea><br><br>

    <button type="submit">Create</button>
</form>

</body>
</html>
