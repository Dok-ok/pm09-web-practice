<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'delete') {
        db()->prepare('DELETE FROM news WHERE id = ?')->execute([(int)$_POST['id']]);
        flash('Новость удалена.');
    } elseif ($action === 'toggle') {
        db()->prepare('UPDATE news SET is_published = 1 - is_published WHERE id = ?')->execute([(int)$_POST['id']]);
        flash('Публикация новости изменена.');
    } elseif ($action === 'save') {
        $id    = (int)($_POST['id'] ?? 0);
        $title = trim((string)$_POST['title']);
        $body  = trim((string)$_POST['body']);
        if ($title === '' || $body === '') {
            flash('Заполните заголовок и текст новости.', 'error');
            redirect('news.php');
        }
        if ($id > 0) {
            db()->prepare('UPDATE news SET title=?, body=? WHERE id=?')->execute([$title, $body, $id]);
            flash('Новость обновлена.');
        } else {
            db()->prepare('INSERT INTO news (title, body) VALUES (?, ?)')->execute([$title, $body]);
            flash('Новость добавлена.');
        }
    }
    redirect('news.php');
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM news WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
$news = db()->query('SELECT * FROM news ORDER BY published_at DESC')->fetchAll();

$pageTitle = 'Новости';
$adminActive = 'news';
require __DIR__ . '/_header.php';
?>
<h1>Управление новостями</h1>
<div class="two-col">
    <div class="panel">
        <table>
            <thead><tr><th>Заголовок</th><th>Дата</th><th>Опубл.</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($news as $n): ?>
                <tr>
                    <td><b><?= e($n['title']) ?></b><br><span class="muted"><?= e(mb_substr($n['body'], 0, 70)) ?>…</span></td>
                    <td><?= fmt_datetime($n['published_at']) ?></td>
                    <td>
                        <form class="inline-form" method="post" action="news.php">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
                            <button class="btn btn-sm <?= $n['is_published'] ? 'btn-outline' : 'btn-danger' ?>" type="submit">
                                <?= $n['is_published'] ? 'да' : 'нет' ?>
                            </button>
                        </form>
                    </td>
                    <td class="actions">
                        <a class="btn btn-outline btn-sm" href="news.php?edit=<?= (int)$n['id'] ?>">✎</a>
                        <form class="inline-form" method="post" action="news.php" onsubmit="return confirm('Удалить новость?');">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
                            <button class="btn btn-danger btn-sm" type="submit">🗑</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="panel">
        <h2 class="mt-0"><?= $edit ? 'Редактировать новость' : 'Новая новость' ?></h2>
        <form method="post" action="news.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= $edit ? (int)$edit['id'] : 0 ?>">
            <div class="form-group">
                <label>Заголовок</label>
                <input type="text" name="title" value="<?= e($edit['title'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Текст новости</label>
                <textarea name="body" rows="6" required><?= e($edit['body'] ?? '') ?></textarea>
            </div>
            <button class="btn btn-neon" type="submit"><?= $edit ? 'Сохранить' : 'Опубликовать' ?></button>
            <?php if ($edit): ?><a class="btn btn-outline" href="news.php">Отмена</a><?php endif; ?>
        </form>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
