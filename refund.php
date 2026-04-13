<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Refund & Cancellation Policy';
require_once __DIR__ . '/includes/layout_public_header.php';
?>

<section class="gel-section gel-policy">
    <div class="gel-section-inner">
        <h1>Refund & Cancellation Policy</h1>
        <p class="gel-lead">Our commitment is to provide transparent and fair services to all our clients.</p>
        
        <div class="glass-panel gel-policy-content">
            <h3>1. Cancellation</h3>
            <p>Cancellations for logistics services must be made at least 24 hours prior to the scheduled pickup time. Cancellations made within less than 24 hours may be subject to a cancellation fee.</p>

            <h3>2. Refunds</h3>
            <p>Refunds will be processed within 7-10 working days after a valid cancellation request is approved. Any service charges already incurred (such as documentation or processing fees) may be non-refundable.</p>

            <h3>3. Disputes</h3>
            <p>In case of any dispute regarding service quality or delivery, please reach out to us at <?= gel_h(CONTACT_PHONE_PRIMARY) ?> within 48 hours of service completion.</p>
            
            <p>For more details, email us at <?= gel_h(CONTACT_EMAIL) ?>.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/layout_public_footer.php'; ?>
