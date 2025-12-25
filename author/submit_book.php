<?php
include '../includes/config.php';
include '../includes/header.php';

// Check if user is author
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'author') {
    header("Location: ../login.php");
    exit();
}

$author_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Fetch author's books from database
$books_query = mysqli_query($conn, "SELECT * FROM books WHERE author_id = '$author_id' ORDER BY created_at DESC");
$total_books = mysqli_num_rows($books_query);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);
    $manuscript_link = mysqli_real_escape_string($conn, $_POST['manuscript_link']);
    
    // Handle file upload
    $cover_image = '';
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        $file_type = $_FILES['cover_image']['type'];
        $file_size = $_FILES['cover_image']['size'];
        
        if (in_array($file_type, $allowed_types) && $file_size < 5000000) { // 5MB max
            $file_ext = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
            $new_filename = uniqid() . '_' . time() . '.' . $file_ext;
            $upload_path = '../uploads/books/' . $new_filename;
            
            if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $upload_path)) {
                $cover_image = 'books/' . $new_filename;
            }
        }
    }
    
    // Validate required fields
    if (empty($title)) {
        $message = 'Book title is required!';
        $message_type = 'danger';
    } elseif (empty($description)) {
        $message = 'Book description is required!';
        $message_type = 'danger';
    } elseif (empty($manuscript_link)) {
        $message = 'Manuscript link is required!';
        $message_type = 'danger';
    } else {
        // Insert book into database
        $sql = "INSERT INTO books (author_id, title, isbn, description, price, category_id, cover_image, manuscript_link, status, created_at) 
                VALUES ('$author_id', '$title', '$isbn', '$description', '$price', '$category_id', '$cover_image', '$manuscript_link', 'pending', NOW())";
        
        if (mysqli_query($conn, $sql)) {
            $message = 'Book submitted successfully! It will be reviewed by admin before publishing.';
            $message_type = 'success';
            
            // Clear form data
            $title = $isbn = $description = $price = $manuscript_link = '';
            $category_id = '';
        } else {
            $message = 'Error submitting book: ' . mysqli_error($conn);
            $message_type = 'danger';
        }
    }
}
?>

<div class="container mt-4">
    <h1>📝 Submit New Book</h1>
    
    <div class="alert alert-info">
        <p><i class="fas fa-info-circle"></i> Submit your book for publishing. All books go through review before being published.</p>
    </div>
    
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-book"></i> Book Submission Form</h5>
        </div>
        <div class="card-body">
            <form action="submit_book.php" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-8">
                        <!-- Book Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Book Title *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>" 
                                   placeholder="Enter book title" required>
                        </div>
                        
                        <!-- ISBN -->
                        <div class="mb-3">
                            <label for="isbn" class="form-label">ISBN (Optional)</label>
                            <input type="text" class="form-control" id="isbn" name="isbn" 
                                   value="<?php echo isset($isbn) ? htmlspecialchars($isbn) : ''; ?>" 
                                   placeholder="Enter ISBN if available">
                        </div>
                        
                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Book Description *</label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="4" placeholder="Describe your book" required><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
                            <small class="form-text text-muted">Write an engaging description to attract readers.</small>
                        </div>
                        
                        <!-- Manuscript Link -->
                        <div class="mb-3">
                            <label for="manuscript_link" class="form-label">Manuscript Link *</label>
                            <input type="url" class="form-control" id="manuscript_link" name="manuscript_link" 
                                   value="<?php echo isset($manuscript_link) ? htmlspecialchars($manuscript_link) : ''; ?>" 
                                   placeholder="https://drive.google.com/..." required>
                            <small class="form-text text-muted">Upload your manuscript to Google Drive, Dropbox, etc. and share the link.</small>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Price -->
                        <div class="mb-3">
                            <label for="price" class="form-label">Price (RM)</label>
                            <div class="input-group">
                                <span class="input-group-text">RM</span>
                                <input type="number" class="form-control" id="price" name="price" 
                                       value="<?php echo isset($price) ? htmlspecialchars($price) : ''; ?>" 
                                       step="0.01" min="0" placeholder="0.00">
                            </div>
                        </div>
                        
                        <!-- Category -->
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select class="form-select" id="category_id" name="category_id">
                                <option value="">Select Category</option>
                                <?php 
                                // Fetch categories from database
                                $categories_query = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name");
                                while($cat = mysqli_fetch_assoc($categories_query)) {
                                    $selected = (isset($category_id) && $category_id == $cat['category_id']) ? 'selected' : '';
                                    echo "<option value='{$cat['category_id']}' $selected>{$cat['category_name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <!-- Cover Image -->
                        <div class="mb-3">
                            <label for="cover_image" class="form-label">Cover Image (Optional)</label>
                            <input type="file" class="form-control" id="cover_image" name="cover_image" accept="image/*">
                            <small class="form-text text-muted">Max 5MB. JPG, PNG, GIF formats only.</small>
                            
                            <?php if (isset($cover_image) && !empty($cover_image)): ?>
                                <div class="mt-2">
                                    <img src="../uploads/<?php echo $cover_image; ?>" alt="Cover Preview" class="img-thumbnail" width="100">
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Status Notice -->
                        <div class="alert alert-warning">
                            <small>
                                <strong><i class="fas fa-exclamation-triangle"></i> Note:</strong><br>
                                • All books go through review process<br>
                                • Status: <span class="badge bg-warning">Pending</span><br>
                                • You'll be notified when approved
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Submit Button -->
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-paper-plane"></i> Submit for Review
                    </button>
                    <a href="mybooks.php" class="btn btn-secondary btn-lg ms-2">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Submission Guidelines -->
    <div class="card mt-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="fas fa-clipboard-list"></i> Submission Guidelines</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Required Information:</h6>
                    <ul>
                        <li>Complete book title</li>
                        <li>Detailed book description</li>
                        <li>Valid manuscript link</li>
                        <li>Author information (auto-filled from profile)</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>Tips for Success:</h6>
                    <ul>
                        <li>Use high-quality cover images</li>
                        <li>Write compelling descriptions</li>
                        <li>Include relevant categories</li>
                        <li>Set reasonable pricing</li>
                        <li>Ensure manuscript is properly formatted</li>
                    </ul>
                </div>
            </div>
            <div class="alert alert-info mt-3">
                <small>
                    <strong><i class="fas fa-clock"></i> Processing Time:</strong><br>
                    • Review process: 3-5 business days<br>
                    • You'll receive email notification when book is published<br>
                    • Contact admin for urgent queries
                </small>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>