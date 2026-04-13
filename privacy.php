<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Privacy & Policy';
require_once __DIR__ . '/includes/layout_public_header.php';
?>

<section class="gel-section gel-policy">
    <div class="gel-section-inner">
        <h1>Privacy & Policy</h1>
        <p class="gel-lead">Your privacy is important to us. It is <?= gel_h(SITE_NAME) ?>'s policy to respect your privacy regarding any information we may collect from you across our website.</p>
        
        <div class="glass-panel gel-policy-content">
            <h3>1. Information We Collect</h3>
            <p>We only ask for personal information when we truly need it to provide a service to you. We collect it by fair and lawful means, with your knowledge and consent.</p>

            <h3>2. Data Storage</h3>
            <p>We only retain collected information for as long as necessary to provide you with your requested service. What data we store, we’ll protect within commercially acceptable means to prevent loss and theft.</p>

            <h3>3. Third-Party Sharing</h3>
            <p>We don’t share any personally identifying information publicly or with third-parties, except when required to by law.</p>
            
            <p>If you have any questions about how we handle user data and personal information, feel free to contact us at <?= gel_h(CONTACT_EMAIL) ?>.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/layout_public_footer.php'; ?>
