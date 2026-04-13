<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Terms and Conditions';
require_once __DIR__ . '/includes/layout_public_header.php';
?>

<section class="gel-section gel-policy">
    <div class="gel-section-inner">
        <h1>Terms and Conditions</h1>
        <p class="gel-lead">Welcome to <?= gel_h(SITE_NAME) ?>. These terms and conditions outline the rules and regulations for the use of our website.</p>
        
        <div class="glass-panel gel-policy-content">
            <h3>1. Introduction</h3>
            <p>By accessing this website we assume you accept these terms and conditions. Do not continue to use <?= gel_h(SITE_NAME) ?> if you do not agree to take all of the terms and conditions stated on this page.</p>

            <h3>2. Intellectual Property Rights</h3>
            <p>Other than the content you own, under these Terms, <?= gel_h(SITE_NAME) ?> and/or its licensors own all the intellectual property rights and materials contained in this Website.</p>

            <h3>3. Restrictions</h3>
            <p>You are specifically restricted from all of the following: publishing any Website material in any other media; selling, sublicensing and/or otherwise commercializing any Website material; publicly performing and/or showing any Website material; using this Website in any way that is or may be damaging to this Website; using this Website in any way that impacts user access to this Website.</p>
            
            <p>Please contact us at <?= gel_h(CONTACT_EMAIL) ?> for any further questions.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/layout_public_footer.php'; ?>
