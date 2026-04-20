<?php require_once 'includes/admin_header.php'; ?>
<div class="page-header">
    <h1>Manage Global Pages Content</h1>
</div>
<div class="dev-alert">
    <h3><i class="fa-solid fa-code"></i> Page Content System</h3>
    <p>Use these settings to natively update static text blocks across your frontend pages (Home, About, Pricing). Changes here reflect instantly on the live site.</p>
</div>
<div class="card-grid" style="grid-template-columns: 1fr;">
    <div class="stat-card" style="padding: 3rem;">
        <h2 style="color:#fff; margin-bottom: 2rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 1rem;">Homepage Hero Section</h2>
        <form action="#" method="POST">
            <div class="form-group">
                <label>Main Hero Title</label>
                <input type="text" class="form-control" value="We build digital experiences that drive growth.">
            </div>
            <div class="form-group">
                <label>Hero Subtitle Description</label>
                <textarea class="form-control" rows="3">Elevating brands through data-driven performance marketing and AI-powered creative strategies. Join the future of digital.</textarea>
            </div>
            <button type="button" class="btn-primary" style="width:auto; padding: 1rem 3rem;">Save Content Changes</button>
        </form>
    </div>
</div>
<?php require_once 'includes/admin_footer.php'; ?>
