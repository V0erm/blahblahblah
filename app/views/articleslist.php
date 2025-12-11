<?php $title = "Articles"; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($title) ?></title>
<style>
body{background:#111;color:#eee;font-family:Arial;padding:20px;}
a{color:#0f0;}
.article{background:#222;padding:15px;margin-bottom:10px;border-radius:5px;}
</style>
</head>
<body>

<h1>Articles</h1>
<a href="/articles/create">+ Create new article</a><br><br>

<?php foreach ($articles as $a): ?>
<div class="article">
    <h2><?= htmlspecialchars($a['title']) ?></h2>
    <p><?= nl2br(htmlspecialchars($a['content'])) ?></p>
    <small><?= $a['created_at'] ?></small><br>
    <a href="/articles/edit/<?= $a['id'] ?>">Edit</a> |
    <a href="/articles/delete/<?= $a['id'] ?>">Delete</a>
</div>
<?php endforeach; ?>

</body>
</html>
