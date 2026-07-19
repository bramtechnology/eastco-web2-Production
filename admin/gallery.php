<?php
// =============================================
// Gallery Management (CRUD) - FIXED PATHS
// =============================================

require_once 'includes/config.php';

requireLogin();

$pageTitle = 'Gallery';
$conn = getDBConnection();

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'add' || $action === 'edit') {
        $id = $action === 'edit' ? intval($_POST['id']) : 0;
        $image_title = isset($_POST['image_title']) ? sanitize($_POST['image_title']) : '';
        $alt_text = isset($_POST['alt_text']) ? sanitize($_POST['alt_text']) : '';
        $category = isset($_POST['category']) ? sanitize($_POST['category']) : 'general';
        $event_id = !empty($_POST['event_id']) ? intval($_POST['event_id']) : null;
        
        // Handle image upload
        $image_path = isset($_POST['current_image']) ? $_POST['current_image'] : '';
        $uploadError = false;
        $uploadErrorMsg = '';
        
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = getUploadDir('gallery');
            
            $result = uploadFile($_FILES['image_file'], $uploadDir);
            if ($result['success']) {
                // Store relative path from root - FIXED
                $image_path = 'assets/images/gallery/' . $result['filename'];
                // Delete old image if exists
                if (!empty($_POST['current_image']) && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $_POST['current_image'])) {
                    deleteFile($_POST['current_image']);
                }
            } else {
                $uploadError = true;
                $uploadErrorMsg = $result['error'];
            }
        } elseif ($action === 'add') {
            $uploadError = true;
            $uploadErrorMsg = 'Please select an image file to upload';
        }
        
        if ($uploadError) {
            header('Location: gallery.php?error=' . urlencode($uploadErrorMsg));
            exit();
        }
        
        if ($action === 'add') {
            $sql = "INSERT INTO gallery (image_title, image_path, alt_text, category, event_id) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssi", $image_title, $image_path, $alt_text, $category, $event_id);
            
            if ($stmt->execute()) {
                logActivity($_SESSION['admin_id'], 'Add Gallery Image', "Added: $image_title");
                header('Location: gallery.php?success=Image added successfully');
                exit();
            } else {
                header('Location: gallery.php?error=' . urlencode($conn->error));
                exit();
            }
        } else {
            $sql = "UPDATE gallery SET image_title=?, image_path=?, alt_text=?, category=?, event_id=? 
                    WHERE gallery_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssii", $image_title, $image_path, $alt_text, $category, $event_id, $id);
            
            if ($stmt->execute()) {
                logActivity($_SESSION['admin_id'], 'Edit Gallery Image', "Edited: $image_title");
                header('Location: gallery.php?success=Image updated successfully');
                exit();
            } else {
                header('Location: gallery.php?error=' . urlencode($conn->error));
                exit();
            }
        }
    } elseif ($action === 'delete') {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        
        if ($id > 0) {
            // Get image path to delete
            $imgSql = "SELECT image_path FROM gallery WHERE gallery_id = ?";
            $imgStmt = $conn->prepare($imgSql);
            $imgStmt->bind_param("i", $id);
            $imgStmt->execute();
            $imgResult = $imgStmt->get_result();
            if ($imgRow = $imgResult->fetch_assoc()) {
                if (!empty($imgRow['image_path'])) {
                    // Try both paths
                    $fullPath = $_SERVER['DOCUMENT_ROOT'] . '/' . $imgRow['image_path'];
                    if (file_exists($fullPath) && is_file($fullPath)) {
                        @unlink($fullPath);
                    } elseif (file_exists($imgRow['image_path']) && is_file($imgRow['image_path'])) {
                        @unlink($imgRow['image_path']);
                    }
                }
            }
            
            $sql = "DELETE FROM gallery WHERE gallery_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                logActivity($_SESSION['admin_id'], 'Delete Gallery Image', "Deleted ID: $id");
                header('Location: gallery.php?success=Image deleted successfully');
                exit();
            } else {
                header('Location: gallery.php?error=' . urlencode($conn->error));
                exit();
            }
        }
    }
}

// Fetch gallery images
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$perPage = 12;
$offset = ($page - 1) * $perPage;

$countSql = "SELECT COUNT(*) as total FROM gallery";
$countResult = $conn->query($countSql);
$total = $countResult->fetch_assoc()['total'] ?? 0;
$pagination = getPaginationData($total, $page, $perPage);

$sql = "SELECT * FROM gallery ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$images = $stmt->get_result();

// Get events for dropdown
$eventsSql = "SELECT event_id, event_title FROM events ORDER BY event_date DESC";
$eventsResult = $conn->query($eventsSql);

include 'includes/header.php';
?>

<!-- =============================================
ADD/EDIT MODAL
============================================= -->
<div class="modal fade" id="galleryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Image</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="editId" value="">
                    <input type="hidden" name="current_image" id="currentImage" value="">
                    
                    <div class="form-group">
                        <label for="image_title">Image Title <span class="required">*</span></label>
                        <input type="text" id="image_title" name="image_title" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="alt_text">Alt Text (Description)</label>
                        <input type="text" id="alt_text" name="alt_text" class="form-control" placeholder="Describe the image for accessibility">
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category" class="form-control">
                            <option value="general">General</option>
                            <option value="campus">Campus</option>
                            <option value="events">Events</option>
                            <option value="leaders">Leaders</option>
                            <option value="activities">Activities</option>
                            <option value="sports">Sports</option>
                            <option value="academic">Academic</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="event_id">Related Event</label>
                        <select id="event_id" name="event_id" class="form-control">
                            <option value="">None</option>
                            <?php if ($eventsResult && $eventsResult->num_rows > 0): ?>
                                <?php while ($event = $eventsResult->fetch_assoc()): ?>
                                    <option value="<?php echo $event['event_id']; ?>">
                                        <?php echo htmlspecialchars($event['event_title']); ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="image_file">Image File <span class="required" id="fileRequired">*</span></label>
                        <input type="file" id="image_file" name="image_file" class="form-control-file" accept="image/*">
                        <small class="form-text text-muted">Max size: 5MB. Supported: JPG, PNG, GIF, WebP</small>
                        <div id="imagePreview" class="mt-2"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =============================================
DELETE MODAL
============================================= -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteId" value="">
                    <p><i class="fas fa-exclamation-triangle" style="color: #ef4444; font-size: 1.5rem;"></i></p>
                    <p>Are you sure you want to delete this image? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =============================================
CONTENT
============================================= -->
<div class="table-toolbar">
    <div class="toolbar-left">
        <h2>Manage Gallery</h2>
        <span class="text-muted">Total: <?php echo $total; ?> images</span>
    </div>
    <div class="toolbar-right">
        <button class="btn btn-primary" onclick="openAddModal()">
            <i class="fas fa-upload"></i> Upload Image
        </button>
    </div>
</div>

<div class="gallery-grid">
    <?php if ($images && $images->num_rows > 0): ?>
        <?php while ($row = $images->fetch_assoc()): ?>
            <div class="gallery-item">
                <?php 
                // FIXED: Build correct image path for admin
                $imagePath = $row['image_path'];
                
                // Check if path starts with assets/ or not
                if (strpos($imagePath, 'assets/') === 0) {
                    // If stored as assets/images/gallery/filename.jpg
                    $imgSrc = '../' . $imagePath;
                } elseif (strpos($imagePath, 'images/') === 0) {
                    // If stored as images/gallery/filename.jpg
                    $imgSrc = '../' . $imagePath;
                } else {
                    // Fallback
                    $imgSrc = '../assets/images/gallery/' . $imagePath;
                }
                
                // Check if file exists
                $fullPath = $_SERVER['DOCUMENT_ROOT'] . '/' . $imagePath;
                if (!file_exists($fullPath)) {
                    // Try alternative path
                    $altFullPath = $_SERVER['DOCUMENT_ROOT'] . '/WEB-DESIGN/' . $imagePath;
                    if (!file_exists($altFullPath)) {
                        // If still not found, use placeholder
                        $imgSrc = 'images/placeholder.jpg';
                    }
                }
                ?>
                <img src="<?php echo htmlspecialchars($imgSrc); ?>" 
                     alt="<?php echo htmlspecialchars($row['alt_text'] ?? $row['image_title']); ?>"
                     loading="lazy"
                     onerror="this.src='images/placeholder.jpg'">
                <div class="gallery-item-overlay">
                    <h4><?php echo htmlspecialchars($row['image_title']); ?></h4>
                    <span class="badge badge-secondary"><?php echo htmlspecialchars($row['category'] ?? 'General'); ?></span>
                    <div class="gallery-item-actions">
                        <button class="btn btn-sm btn-primary" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="openDeleteModal(<?php echo $row['gallery_id']; ?>)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="no-data" style="grid-column: 1 / -1; text-align: center; padding: 60px;">
            <i class="fas fa-images" style="font-size: 4rem; color: #ddd; margin-bottom: 20px;"></i>
            <h3>No images in gallery</h3>
            <p style="color: #999;">Click "Upload Image" to add your first image.</p>
        </div>
    <?php endif; ?>
</div>

<?php echo generatePagination($pagination['page'], $pagination['totalPages'], 'gallery.php?'); ?>

<!-- =============================================
STYLES
============================================= -->
<style>
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    aspect-ratio: 1;
    background: #f8f9fa;
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-item:hover img {
    transform: scale(1.05);
}

.gallery-item-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    color: white;
    padding: 20px;
    transform: translateY(100%);
    transition: transform 0.3s ease;
}

.gallery-item:hover .gallery-item-overlay {
    transform: translateY(0);
}

.gallery-item-overlay h4 {
    font-size: 0.9rem;
    margin-bottom: 5px;
}

.gallery-item-actions {
    margin-top: 10px;
    display: flex;
    gap: 8px;
}

.gallery-item-actions .btn {
    padding: 4px 10px;
    font-size: 0.8rem;
}

.required {
    color: #ef4444;
}

.text-muted {
    color: #999;
    font-size: 0.85rem;
    margin-left: 10px;
}

.form-text {
    font-size: 0.85rem;
    color: #6b7280;
    margin-top: 4px;
}

.mt-2 {
    margin-top: 10px;
}

#imagePreview img {
    max-width: 150px;
    max-height: 150px;
    border-radius: 8px;
    border: 2px solid #ddd;
    object-fit: cover;
}

.no-data {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px;
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

@media (max-width: 768px) {
    .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 10px;
    }
}
</style>

<!-- =============================================
JAVASCRIPT
============================================= -->
<script>
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Upload Image';
    document.getElementById('formAction').value = 'add';
    document.getElementById('editId').value = '';
    document.getElementById('currentImage').value = '';
    document.getElementById('image_title').value = '';
    document.getElementById('alt_text').value = '';
    document.getElementById('category').value = 'general';
    document.getElementById('event_id').value = '';
    document.getElementById('imagePreview').innerHTML = '';
    document.getElementById('image_file').required = true;
    document.getElementById('fileRequired').style.display = 'inline';
    document.getElementById('saveBtn').disabled = false;
    document.getElementById('galleryModal').style.display = 'block';
}

function openEditModal(data) {
    document.getElementById('modalTitle').textContent = 'Edit Image';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('editId').value = data.gallery_id;
    document.getElementById('currentImage').value = data.image_path;
    document.getElementById('image_title').value = data.image_title;
    document.getElementById('alt_text').value = data.alt_text || '';
    document.getElementById('category').value = data.category || 'general';
    document.getElementById('event_id').value = data.event_id || '';
    document.getElementById('image_file').required = false;
    document.getElementById('fileRequired').style.display = 'none';
    document.getElementById('saveBtn').disabled = false;
    
    if (data.image_path) {
        // Build correct image path for preview
        let imgPath = data.image_path;
        if (imgPath.indexOf('assets/') === 0) {
            imgPath = '../' + imgPath;
        } else if (imgPath.indexOf('images/') === 0) {
            imgPath = '../' + imgPath;
        } else {
            imgPath = '../assets/images/gallery/' + imgPath;
        }
        document.getElementById('imagePreview').innerHTML = `<img src="${imgPath}" alt="Preview" onerror="this.src='images/placeholder.jpg'">`;
    }
    document.getElementById('galleryModal').style.display = 'block';
}

function openDeleteModal(id) {
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteModal').style.display = 'block';
}

// Image preview
document.getElementById('image_file').addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
        };
        reader.readAsDataURL(this.files[0]);
    } else {
        preview.innerHTML = '';
    }
});

// Close modals
document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) this.style.display = 'none';
    });
});

document.querySelectorAll('.close').forEach(btn => {
    btn.addEventListener('click', function() {
        this.closest('.modal').style.display = 'none';
    });
});

// Keyboard shortcut - Escape to close modals
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal').forEach(modal => {
            if (modal.style.display === 'block') {
                modal.style.display = 'none';
            }
        });
    }
});

// Form validation before submit
document.querySelector('#galleryModal form').addEventListener('submit', function(e) {
    const action = document.getElementById('formAction').value;
    const imageFile = document.getElementById('image_file');
    
    if (action === 'add' && (!imageFile.files || imageFile.files.length === 0)) {
        e.preventDefault();
        alert('Please select an image file to upload.');
        imageFile.focus();
        return false;
    }
});
</script>

<?php include 'includes/footer.php'; ?>
