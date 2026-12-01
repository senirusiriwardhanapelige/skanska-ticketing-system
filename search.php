<?php
require 'db.php';
require_once 'functions.php';
require 'header.php';
?>
<h2>Search Issues</h2>
<form action="search.php" method="get">
    <label>Search by title, description or category</label>
    <input type="text" name="q" placeholder="Enter search term..." value="<?php echo escape($_GET['q'] ?? ''); ?>">
    <button type="submit">Search</button>
</form>

<?php
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    // Prepared statement searching through the issues table using WHERE, with a JOIN across tables
    $stmt = $db->prepare(
        'SELECT i.id, u.name AS user_name, c.name AS category_name, i.title, i.description, i.priority, i.status, i.created_at
        FROM issues i
        JOIN users u ON i.user_id = u.id
        JOIN categories c ON i.category_id = c.id
        WHERE i.title LIKE ? OR i.description LIKE ? OR c.name LIKE ?
        ORDER BY i.created_at DESC'
    );
    $like = '%' . $q . '%';
    $stmt->execute([$like, $like, $like]);
    $rows = $stmt->fetchAll();

    echo '<h3>Search results (displayed as a bulleted list)</h3>';
    if (count($rows) > 0) {
        echo '<ul>';
        foreach ($rows as $row) {
            echo '<li>
                    <strong>Issue #' . escape($row['id']) . ':</strong> ' . escape($row['title']) . ' |
                    Category: ' . escape($row['category_name']) . ' |
                    Reported by: ' . escape($row['user_name']) . ' |
                    Status: ' . escape($row['status']) . ' |
                    Priority: ' . escape($row['priority']) . '
                 </li>';
        }
        echo '</ul>';
    } else {
        echo '<p>No issues found matching your search.</p>';
    }
}
?>
<p><a href="index.php">&larr; Back to home</a></p>
<?php require 'footer.php'; ?>
