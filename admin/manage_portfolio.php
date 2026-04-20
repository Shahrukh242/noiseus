<?php require_once 'includes/admin_header.php'; 

// Check if table exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_name VARCHAR(255),
    category VARCHAR(100),
    image_url VARCHAR(500),
    date_added VARCHAR(100)
)");

// Handle Delete
if(isset($_GET['delete_id'])){
    $del = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM portfolio WHERE id = $del");
    header("Location: manage_portfolio.php?msg=deleted");
    exit;
}

// Handle Add / Edit
$edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : 0;
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $project_name = mysqli_real_escape_string($conn, $_POST['project_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);
    $date_added = date('M j, Y');
    
    if($edit_id > 0){
        mysqli_query($conn, "UPDATE portfolio SET project_name='$project_name', category='$category', image_url='$image_url' WHERE id=$edit_id");
    } else {
        mysqli_query($conn, "INSERT INTO portfolio (project_name, category, image_url, date_added) VALUES ('$project_name', '$category', '$image_url', '$date_added')");
    }
    header("Location: manage_portfolio.php?msg=saved");
    exit;
}

$edit_data = ['project_name'=>'', 'category'=>'', 'image_url'=>''];
if($edit_id > 0){
    $res = mysqli_query($conn, "SELECT * FROM portfolio WHERE id=$edit_id");
    if($res && mysqli_num_rows($res)>0) $edit_data = mysqli_fetch_assoc($res);
}
?>
<div class="page-header">
    <h1>Portfolio & Case Studies Data</h1>
</div>

<div class="card-grid" style="grid-template-columns: 1fr;">
    <div class="stat-card" style="padding: 2rem;">
        <h2 style="color:#fff; margin-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 1rem;">
            <?php echo $edit_id > 0 ? "Edit Portfolio Project" : "Add New Project"; ?>
        </h2>
        <form action="manage_portfolio.php<?php echo $edit_id > 0 ? '?edit_id='.$edit_id : ''; ?>" method="POST">
            <div style="display:flex; gap:1rem;">
                <div class="form-group" style="flex:1;">
                    <label>Project Title / Name</label>
                    <input type="text" name="project_name" class="form-control" value="<?php echo htmlspecialchars($edit_data['project_name']); ?>" required>
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Category Tag (e.g. Web Design)</label>
                    <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($edit_data['category']); ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Image URL Location (Upload to assets/img or paste URL here)</label>
                <input type="text" name="image_url" class="form-control" value="<?php echo htmlspecialchars($edit_data['image_url']); ?>" required>
            </div>
            
            <button type="submit" class="btn-primary" style="width:auto; padding: 1rem 3rem;">Save Project Asset</button>
            <?php if($edit_id > 0): ?>
                <a href="manage_portfolio.php" style="margin-left: 1rem; color: #a855f7;">Cancel Edit</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Thumbnail</th>
                <th>Project Name</th>
                <th>Category Tag</th>
                <th>Date Added</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM portfolio ORDER BY id DESC");
            if($res && mysqli_num_rows($res) > 0){
                while($row = mysqli_fetch_assoc($res)){
                    echo "<tr>
                        <td><img src='".htmlspecialchars($row['image_url'])."' style='width: 70px; height: 50px; object-fit: cover; border-radius:8px; display:block;' onerror=\"this.src='https://via.placeholder.com/70x50';\"></td>
                        <td style='color:#fff;font-weight:600;'>".htmlspecialchars($row['project_name'])."</td>
                        <td><span class='badge read'>".htmlspecialchars($row['category'])."</span></td>
                        <td>".htmlspecialchars($row['date_added'])."</td>
                        <td>
                            <a href='manage_portfolio.php?edit_id=".$row['id']."' style='color:#a855f7; font-weight:700; text-decoration:none;'><i class='fa-solid fa-pen-to-square'></i> Edit</a> &nbsp;|&nbsp; 
                            <a href='manage_portfolio.php?delete_id=".$row['id']."' onclick='return confirm(\"Are you sure?\");' style='color:#ef4444; font-weight:700; text-decoration:none;'><i class='fa-solid fa-trash'></i> Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No projects found! Please add one above.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
