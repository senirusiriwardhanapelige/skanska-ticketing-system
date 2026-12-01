<?php
require 'db.php';
require_once 'functions.php';
require 'header.php';
?>
<h2>All Reported Issues</h2>
<p>Issues pulled from multiple tables using a JOIN (issues, users, categories) and displayed in a table.</p>

<?php
$stmt = $db->prepare(
    'SELECT i.id, u.name AS user_name, c.name AS category_name, i.title, i.priority, i.status, i.created_at
    FROM issues i
    JOIN users u ON i.user_id = u.id
    JOIN categories c ON i.category_id = c.id
    ORDER BY i.created_at DESC'
);
$stmt->execute();
$rows = $stmt->fetchAll();
?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>Reported By</th>
            <th>Priority</th>
            <th>Status</th>
            <th>Created</th>
        </tr>
    </thead>
    <tbody>
    <?php if (count($rows) > 0): ?>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?php echo escape($row['id']); ?></td>
                <td><?php echo escape($row['title']); ?></td>
                <td><?php echo escape($row['category_name']); ?></td>
                <td><?php echo escape($row['user_name']); ?></td>
                <td><?php echo escape($row['priority']); ?></td>
                <td><?php echo escape($row['status']); ?></td>
                <td><?php echo escape($row['created_at']); ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="7">No issues reported yet.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php require 'footer.php'; ?>
