<?php
require 'db.php';
require 'header.php';
?>
<h2>Sign Up</h2>
<p>Create an account. This form is used by both <strong>employees</strong> and <strong>IT engineers</strong>.</p>
<form action="process.php" method="post">
    <!-- Hidden field identifies this form for the processor -->
    <input type="hidden" name="form_type" value="signup">
    <label>Role</label>
    <select name="role">
        <option value="employee">Employee</option>
        <option value="engineer">Engineer (IT Department)</option>
    </select>
    <label>Full Name</label>
    <input type="text" name="name" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit">Create Account</button>
</form>
<p><a href="index.php">&larr; Back to home</a></p>
<?php require 'footer.php'; ?>
