<?php require_once 'includes/admin_header.php'; 

// Check if table exists
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS pricing_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(255),
    plan_name VARCHAR(255),
    price VARCHAR(100),
    badge VARCHAR(100),
    description VARCHAR(255),
    features TEXT,
    is_popular TINYINT(1) DEFAULT 0
)");

// Quick seeding to prevent empty live page on first load
$count_chk = @mysqli_query($conn, "SELECT COUNT(*) as c FROM pricing_plans");
if($count_chk) {
    if(mysqli_fetch_assoc($count_chk)['c'] <= 2) {
        // Clear and fully re-seed to ensure all original legacy mockups are imported.
        mysqli_query($conn, "TRUNCATE TABLE pricing_plans");
        
        $seed_data = [
            // SEO
            ['Search Engine Optimization', 'Growth SEO', '$999<span>/mo</span>', '', 'Perfect for startups looking to dominate local search.', "<li><i class='fa-solid fa-check'></i> Initial SEO Audit & Strategy</li><li><i class='fa-solid fa-check'></i> Keyword Research (Up to 50 targeted words)</li><li><i class='fa-solid fa-check'></i> Monthly Ranking & Traffic Report</li>", 0],
            ['Search Engine Optimization', 'Dominance SEO', '$1,899<span>/mo</span>', 'Most Popular', 'Advanced strategy for national reach and high competition.', "<li><i class='fa-solid fa-check'></i> Deep Competitor & Gap Analysis</li><li><i class='fa-solid fa-check'></i> Comprehensive Technical SEO fixes</li><li><i class='fa-solid fa-check'></i> 10+ High-Authority Backlinks per month</li>", 1],
            // SMM
            ['Social Media Management', 'Social Starter', '$799<span>/mo</span>', '', 'Establish a professional and engaging social presence.', "<li><i class='fa-solid fa-check'></i> 2 Platforms (e.g., Instagram, Facebook)</li><li><i class='fa-solid fa-check'></i> 12 High-Quality Posts Per Month</li><li><i class='fa-solid fa-check'></i> Monthly Analytics & Insights Report</li>", 0],
            ['Social Media Management', 'Brand Authority', '$1,499<span>/mo</span>', 'Most Popular', 'Full-scale management for viral growth and engagement.', "<li><i class='fa-solid fa-check'></i> Up to 4 Platforms managed</li><li><i class='fa-solid fa-check'></i> 24 Posts + 8 Short-form Videos</li><li><i class='fa-solid fa-check'></i> Social Media Ad Management Included</li>", 1],
            // PM
            ['Performance Marketing', 'Lead Gen Ads', '$1,200<span>/mo</span>', '', 'Drive targeted traffic and capture qualified leads.', "<li><i class='fa-solid fa-check'></i> Google search or Meta Ads</li><li><i class='fa-solid fa-check'></i> Up to $5,000 Ad Spend Management</li><li><i class='fa-solid fa-check'></i> Conversion Tracking Setup</li>", 0],
            ['Performance Marketing', 'Scale & ROAS', '$2,500<span>/mo</span>', 'Omni-Channel', 'Aggressive multi-channel marketing to maximize ROAS.', "<li><i class='fa-solid fa-check'></i> Google, Meta, TikTok & LinkedIn Ads</li><li><i class='fa-solid fa-check'></i> Unlimited Ad Spend Management</li><li><i class='fa-solid fa-check'></i> Advanced Retargeting Funnels</li>", 1],
            // Web
            ['Website Development', 'Business Site', '$2,499<span>/one-time</span>', '', 'A beautiful, responsive website to establish your brand.', "<li><i class='fa-solid fa-check'></i> Up to 5 Custom Pages</li><li><i class='fa-solid fa-check'></i> Mobile-Responsive UI/UX</li><li><i class='fa-solid fa-check'></i> Basic SEO Setup</li>", 0],
            ['Website Development', 'Digital Platform', '$5,999+<span>/one-time</span>', 'E-Commerce / Custom', 'Complex applications and fully optimized web platforms.', "<li><i class='fa-solid fa-check'></i> Unlimited Pages & Custom CMS</li><li><i class='fa-solid fa-check'></i> Full E-Commerce Functionality</li><li><i class='fa-solid fa-check'></i> API Integrations (CRM, ERP, etc.)</li>", 1],
            // AI
            ['AI Video Creation', 'Short-Form AI', '$899<span>/mo</span>', '', 'High-volume shorts for Tiktok, Reels, and YouTube.', "<li><i class='fa-solid fa-check'></i> 15 AI-Generated Short Videos</li><li><i class='fa-solid fa-check'></i> Dynamic Captions & Effects</li><li><i class='fa-solid fa-check'></i> Professional AI Voiceovers</li>", 0],
            ['AI Video Creation', 'Brand Story', '$1,999<span>/project</span>', 'Cinematic AI', 'High-end AI commercials and long-form brand content.', "<li><i class='fa-solid fa-check'></i> 1 Premium 2-Minute Brand Video</li><li><i class='fa-solid fa-check'></i> Hyper-Realistic AI Avatars & Scenes</li><li><i class='fa-solid fa-check'></i> Cinematic grading & Editing</li>", 1],
            // Content
            ['Content Creation', 'Blog Core', '$599<span>/mo</span>', '', 'Consistent, high-quality articles to build organic authority.', "<li><i class='fa-solid fa-check'></i> 4 SEO-Optimized Articles Per Month</li><li><i class='fa-solid fa-check'></i> Up to 1,200 words per article</li><li><i class='fa-solid fa-check'></i> Royalty-Free Featured Images</li>", 0],
            ['Content Creation', 'Content Leader', '$1,499<span>/mo</span>', 'Authority Content', 'Dominate your niche with comprehensive content assets.', "<li><i class='fa-solid fa-check'></i> 8 Deep-Dive Articles (1,500+ words)</li><li><i class='fa-solid fa-check'></i> 1 Lead Magnet (eBook) per Quarter</li><li><i class='fa-solid fa-check'></i> Technical SEO Formatting</li>", 1]
        ];

        foreach($seed_data as $s) {
            $cat = mysqli_real_escape_string($conn, $s[0]);
            $pn = mysqli_real_escape_string($conn, $s[1]);
            $pr = mysqli_real_escape_string($conn, $s[2]);
            $bdg = mysqli_real_escape_string($conn, $s[3]);
            $desc = mysqli_real_escape_string($conn, $s[4]);
            $ft = mysqli_real_escape_string($conn, $s[5]);
            $pop = $s[6];
            mysqli_query($conn, "INSERT INTO pricing_plans (category, plan_name, price, badge, description, features, is_popular) VALUES ('$cat', '$pn', '$pr', '$bdg', '$desc', '$ft', $pop)");
        }
    }
}

// Handle Delete
if(isset($_GET['delete_id'])){
    $del = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM pricing_plans WHERE id = $del");
    header("Location: manage_pricing.php?msg=deleted");
    exit;
}

// Handle Add / Edit
$edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : 0;
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $plan_name = mysqli_real_escape_string($conn, $_POST['plan_name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $badge = mysqli_real_escape_string($conn, $_POST['badge']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $features = mysqli_real_escape_string($conn, $_POST['features']);
    $is_popular = isset($_POST['is_popular']) ? 1 : 0;
    
    if($edit_id > 0){
        mysqli_query($conn, "UPDATE pricing_plans SET category='$category', plan_name='$plan_name', price='$price', badge='$badge', description='$description', features='$features', is_popular=$is_popular WHERE id=$edit_id");
    } else {
        mysqli_query($conn, "INSERT INTO pricing_plans (category, plan_name, price, badge, description, features, is_popular) VALUES ('$category', '$plan_name', '$price', '$badge', '$description', '$features', $is_popular)");
    }
    header("Location: manage_pricing.php?msg=saved");
    exit;
}

$edit_data = ['category'=>'', 'plan_name'=>'', 'price'=>'', 'badge'=>'', 'description'=>'', 'features'=>'', 'is_popular'=>0];
if($edit_id > 0){
    $res = @mysqli_query($conn, "SELECT * FROM pricing_plans WHERE id=$edit_id");
    if($res && mysqli_num_rows($res)>0) $edit_data = mysqli_fetch_assoc($res);
}
?>

<div class="page-header" style="display:flex; justify-content:space-between; align-items:center;">
    <h1>Pricing Plans Data</h1>
    <a href="manage_pricing.php?add=1" style="background:#a855f7; color:#fff; padding:0.6rem 1.2rem; border-radius:6px; text-decoration:none; font-weight:600;"><i class="fa-solid fa-plus"></i> Add New Plan</a>
</div>

<?php if($edit_id > 0 || isset($_GET['add'])): ?>
<div class="card-grid" style="grid-template-columns: 1fr; margin-bottom: 2rem;">
    <div class="stat-card" style="padding: 2rem;">
        <h2 style="color:#fff; margin-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 1rem;">
            <?php echo $edit_id > 0 ? "Edit Pricing Plan" : "Add New Pricing Plan"; ?>
        </h2>
        <form action="manage_pricing.php<?php echo $edit_id > 0 ? '?edit_id='.$edit_id : ''; ?>" method="POST">
            <div style="display:flex; gap:1rem;">
                <div class="form-group" style="flex:1;">
                    <label>Category (Controls generating Tabs, e.g. "SEO", "Web Design")</label>
                    <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($edit_data['category']); ?>" required>
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Plan Title (e.g. Growth SEO)</label>
                    <input type="text" name="plan_name" class="form-control" value="<?php echo htmlspecialchars($edit_data['plan_name']); ?>" required>
                </div>
            </div>
            
            <div style="display:flex; gap:1rem;">
                <div class="form-group" style="flex:1;">
                    <label>Price & Interval (HTML Ok) (e.g. $999&lt;span&gt;/mo&lt;/span&gt;)</label>
                    <input type="text" name="price" class="form-control" value="<?php echo htmlspecialchars($edit_data['price']); ?>" required>
                </div>
                <div class="form-group" style="flex:1;">
                    <label>Highlight Badge Text (e.g. Most Popular)</label>
                    <input type="text" name="badge" class="form-control" value="<?php echo htmlspecialchars($edit_data['badge']); ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Summary Description Subtitle</label>
                <input type="text" name="description" class="form-control" value="<?php echo htmlspecialchars($edit_data['description']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Features Bullet List (Use HTML &lt;li&gt; blocks)</label>
                <textarea name="features" class="form-control" rows="5" required placeholder="<li><i class='fa-solid fa-check'></i> Feature 1</li>..."><?php echo htmlspecialchars($edit_data['features']); ?></textarea>
            </div>
            
            <div class="form-group" style="display:flex; align-items:center; gap:0.5rem;">
                <input type="checkbox" name="is_popular" id="is_popular" value="1" <?php echo $edit_data['is_popular'] ? 'checked' : ''; ?> style="width:20px; height:20px;">
                <label for="is_popular" style="margin:0; color:#fff;">Highlight as Popular Plan (Adds visual priority background)</label>
            </div>
            
            <button type="submit" class="btn-primary" style="width:auto; padding: 1rem 3rem; margin-top:2rem;">Save Pricing Plan</button>
            <a href="manage_pricing.php" style="margin-left: 1rem; color: #a855f7;">Cancel</a>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Category Tab</th>
                <th>Plan Name</th>
                <th>Price</th>
                <th>Highlights</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = @mysqli_query($conn, "SELECT * FROM pricing_plans ORDER BY category ASC, is_popular ASC");
            if($res && mysqli_num_rows($res) > 0){
                while($row = mysqli_fetch_assoc($res)){
                    $high = $row['is_popular'] ? "<span class='badge new' style='background:rgba(219,39,119,0.2); color:#f472b6;'>Popular</span>" : "";
                    echo "<tr>
                        <td><span class='badge read'>".htmlspecialchars($row['category'])."</span></td>
                        <td style='color:#fff;font-weight:600;'>".htmlspecialchars($row['plan_name'])." $high</td>
                        <td>".htmlspecialchars($row['price'])."</td>
                        <td>".htmlspecialchars($row['badge'])."</td>
                        <td>
                            <a href='manage_pricing.php?edit_id=".$row['id']."' style='color:#a855f7; font-weight:700; text-decoration:none;'><i class='fa-solid fa-pen-to-square'></i> Edit</a> &nbsp;|&nbsp; 
                            <a href='manage_pricing.php?delete_id=".$row['id']."' onclick='return confirm(\"Are you sure you want to delete this pricing plan?\");' style='color:#ef4444; font-weight:700; text-decoration:none;'><i class='fa-solid fa-trash'></i> Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No pricing plans generated yet.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
