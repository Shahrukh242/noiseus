<?php 
require_once 'includes/admin_header.php'; 
?>

<style>
.msg-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 2rem;
}
.msg-card {
    background: var(--panel-bg);
    border: 1px solid rgba(255,255,255,0.05);
    border-radius: 20px;
    padding: 2.2rem;
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    display: flex;
    flex-direction: column;
    transition: transform 0.3s;
}
.msg-card:hover {
    transform: translateY(-8px);
    border-color: rgba(59, 130, 246, 0.4);
}
.mc-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    padding-bottom: 1.2rem;
    margin-bottom: 1.2rem;
}
.mc-header h3 {
    color: #fff;
    font-size: 1.3rem;
    font-weight: 800;
    margin-bottom: 0.4rem;
}
.mc-header .date {
    font-size: 0.8rem;
    color: var(--text-muted);
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
}
.mc-service {
    margin-bottom: 1.5rem;
}
.mc-contact-details {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.mc-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 1rem;
    color: #e2e8f0;
}
.mc-item i {
    color: var(--primary);
    width: 20px;
    text-align: center;
    font-size: 1.1rem;
}
.mc-item a {
    color: #e2e8f0;
    text-decoration: none;
    transition: color 0.3s;
}
.mc-item a:hover {
    color: var(--primary);
}
.mc-body {
    background: rgba(0,0,0,0.25);
    padding: 1.5rem;
    border-radius: 12px;
    color: #cbd5e1;
    font-size: 0.95rem;
    line-height: 1.6;
    flex-grow: 1;
    border: 1px solid rgba(255,255,255,0.02);
}
.mc-body strong {
    color: #fff;
    display: block;
    margin-bottom: 0.8rem;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 5rem;
    background: var(--panel-bg);
    border-radius: 20px;
    color: var(--text-muted);
}
</style>

<div class="page-header">
    <h1>Lead Submissions</h1>
</div>

<div class="msg-grid">
    <?php
    if(isset($conn)){
        $res = @mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC");
        if($res && mysqli_num_rows($res) > 0){
            while($row = mysqli_fetch_assoc($res)){
                $date = isset($row['created_at']) ? date('M j, Y - g:i A', strtotime($row['created_at'])) : 'Unknown Date';
                $name = htmlspecialchars($row['name']);
                $email = htmlspecialchars($row['email']);
                $phone = !empty($row['phone']) ? htmlspecialchars($row['phone']) : 'No phone provided';
                $address = !empty($row['address']) ? htmlspecialchars($row['address']) : 'No address provided';
                $service = htmlspecialchars($row['service']);
                $message = !empty($row['message']) ? nl2br(htmlspecialchars($row['message'])) : '<i>No message provided.</i>';
                
                echo "
                <div class='msg-card'>
                    <div class='mc-header'>
                        <div>
                            <h3>$name</h3>
                        </div>
                        <span class='date'><i class='fa-regular fa-clock'></i> $date</span>
                    </div>
                    
                    <div class='mc-service'>
                        <span class='badge new'>$service</span>
                    </div>
                    
                    <div class='mc-contact-details'>
                        <div class='mc-item'>
                            <i class='fa-solid fa-envelope'></i>
                            <a href='mailto:$email'>$email</a>
                        </div>
                        <div class='mc-item'>
                            <i class='fa-solid fa-phone'></i>
                            <a href='tel:$phone'>$phone</a>
                        </div>
                        <div class='mc-item'>
                            <i class='fa-solid fa-location-dot'></i>
                            <span>$address</span>
                        </div>
                    </div>
                    
                    <div class='mc-body'>
                        <strong><i class='fa-solid fa-quote-left'></i> Message Content</strong>
                        $message
                    </div>
                </div>";
            }
        } else {
            echo "<div class='empty-state'><h2>No Form Submissions Yet</h2><p>Check back later once marketing is live!</p></div>";
        }
    } else {
        echo "<div class='empty-state'>Database connection missing.</div>";
    }
    ?>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
