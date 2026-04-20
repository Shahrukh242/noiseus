<?php 
require_once 'includes/admin_header.php'; 

// Fetch basic stats
$count_messages = 0;
if(isset($conn)){
    // create table if it doesnt exist to prevent crashes
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255),
        email VARCHAR(255),
        phone VARCHAR(100),
        address VARCHAR(255),
        service VARCHAR(255),
        message TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $res = @mysqli_query($conn, "SELECT COUNT(*) as c FROM contact_messages");
    if($res) { $row = mysqli_fetch_assoc($res); $count_messages = $row['c']; }
}
?>

<div class="page-header">
    <h1>Workspace Dashboard</h1>
</div>

<div class="card-grid">
    <div class="stat-card">
        <h3>Total Submissions</h3>
        <div class="val"><?php echo $count_messages; ?></div>
    </div>
    <div class="stat-card">
        <h3>Active Services</h3>
        <div class="val">6</div>
    </div>
    <div class="stat-card">
        <h3>Active Projects</h3>
        <div class="val">14</div>
    </div>
</div>

<div class="table-container">
    <div style="padding: 1.5rem 2rem; border-bottom: 1px solid rgba(255,255,255,0.05); display: flex; justify-content: space-between; align-items:center;">
        <h2 style="font-size: 1.2rem; margin:0;">Recent Form Submissions</h2>
        <a href="messages.php" style="color:var(--primary); text-decoration:none; font-weight:600; font-size:0.9rem;">View All <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Client Name</th>
                <th>Service Area</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if(isset($conn)){
                $res = @mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC LIMIT 5");
                if($res && mysqli_num_rows($res) > 0){
                    while($row = mysqli_fetch_assoc($res)){
                        echo "<tr>";
                        echo "<td>".(isset($row['created_at']) ? date('M j, Y', strtotime($row['created_at'])) : 'Today')."</td>";
                        echo "<td style='font-weight:600; color:#fff;'>".htmlspecialchars($row['name'])."</td>";
                        echo "<td>".htmlspecialchars($row['service'])."</td>";
                        echo "<td><span class='badge new'>New Lead</span></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center; padding: 3rem; color:var(--text-muted);'>No form submissions recorded yet.</td></tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center; padding: 3rem; color:var(--text-muted);'>Database connection missing.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
