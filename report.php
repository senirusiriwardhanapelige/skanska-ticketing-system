<?php
require 'db.php';
require 'header.php';
// Load all issue categories for the report form
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<h2>Report an Issue</h2>
<p>Site staff can report safety concerns, equipment faults, material orders and general enquiries here.</p>
<form action="process.php" method="post">
    <!-- Hidden field identifies this form for the processor -->
    <input type="hidden" name="form_type" value="issue">
    <label>Category</label>
    <select name="category_id" required>
        <option value="">-- Select a category --</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?php echo $cat['id']; ?>"><?php echo escape($cat['name']); ?></option>
        <?php endforeach; ?>
    </select>
    <label>Title</label>
    <input type="text" name="title" required>
    <label>Description</label>
    <textarea name="description" required></textarea>
    <label>Priority</label>
    <select name="priority">
        <option value="Low">Low</option>
        <option value="Medium" selected>Medium</option>
        <option value="High">High</option>
    </select>
    <button type="submit">Submit Report</button>
</form>
<p><a href="index.php">&larr; Back to home</a></p>
<?php require 'footer.php'; ?>
