<!-- Simple form for authors to submit books -->
<form action="submit_book.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Book Title" required>
    <input type="text" name="isbn" placeholder="ISBN">
    <textarea name="description" placeholder="Book Description"></textarea>
    <input type="number" step="0.01" name="price" placeholder="Suggested Price">
    
    <!-- Category dropdown (populated from database) -->
    <select name="category_id">
        <option value="">Select Category</option>
        <?php 
        // Fetch categories from database
        $categories = $db->query("SELECT * FROM categories");
        while($cat = $categories->fetch_assoc()) {
            echo "<option value='{$cat['category_id']}'>{$cat['category_name']}</option>";
        }
        ?>
    </select>
    
    <input type="file" name="cover_image" accept="image/*">
    <input type="text" name="manuscript_link" placeholder="Google Drive/Dropbox link to manuscript">
    
    <button type="submit">Submit for Review</button>
</form>