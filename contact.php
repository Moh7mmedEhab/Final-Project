<?php
$pageTitle = 'Contact Us';
$sent = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if (!$name || !$email || !$message) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {

        $sent = true;
    }
}
include 'includes/header.php';
?>

<div class="page-header">
  <div class="breadcrumb">
    <a href="index.php">Home</a>
    <i class="bi bi-chevron-right" style="font-size:.7rem"></i>
    <span>Contact</span>
  </div>
  <h1>Get in Touch</h1>
  <p>We'd love to hear from you. Fill out the form and we'll get back to you within 24 hours.</p>
</div>

<div class="contact-grid">

  <div>
    <?php if ($sent): ?>
    <div class="alert alert-success" style="padding:20px 24px;font-size:.95rem">
      <i class="bi bi-check-circle" style="font-size:1.4rem"></i>
      <div>
        <strong>Message sent!</strong><br>
        <span style="font-size:.85rem">Thanks <?php echo htmlspecialchars($_POST['name']); ?>! We'll reply to <?php echo htmlspecialchars($_POST['email']); ?> within 24 hours.</span>
      </div>
    </div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card">
      <div class="card-header">Send us a Message</div>
      <div class="card-body">
        <form method="POST" novalidate>
          <div class="row-2">
            <div class="form-group">
              <label class="form-label">Your Name *</label>
              <input type="text" name="name" class="form-control" placeholder="John Doe" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label">Email Address *</label>
              <input type="email" name="email" class="form-control" placeholder="john@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Subject</label>
            <select name="subject" class="form-select">
              <option value="">Select a topic…</option>
              <option <?php echo ($_POST['subject']??'')==='order'?'selected':''; ?>>Order Issue</option>
              <option <?php echo ($_POST['subject']??'')==='return'?'selected':''; ?>>Return / Refund</option>
              <option <?php echo ($_POST['subject']??'')==='shipping'?'selected':''; ?>>Shipping Query</option>
              <option <?php echo ($_POST['subject']??'')==='product'?'selected':''; ?>>Product Question</option>
              <option <?php echo ($_POST['subject']??'')==='other'?'selected':''; ?>>Other</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Message *</label>
            <textarea name="message" class="form-control" rows="5" placeholder="Describe your inquiry in detail…" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-full">
            <i class="bi bi-send"></i> Send Message
          </button>
        </form>
      </div>
    </div>
  </div>

  <div>
    <div class="card" style="margin-bottom:20px">
      <div class="card-header">Contact Information</div>
      <div class="card-body" style="padding:24px">
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="bi bi-envelope"></i></div>
          <div class="contact-info-text">
            <h5>Email</h5>
            <p>pro.mohammedehab@gmail.com</p>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="bi bi-telephone"></i></div>
          <div class="contact-info-text">
            <h5>Phone</h5>
            <p>+201062089220</p>
          </div>
        </div>
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="bi bi-geo-alt"></i></div>
          <div class="contact-info-text">
            <h5>Address</h5>
            <p>123 Egypt<br>El-Behira, BH 10001</p>
          </div>
        </div>
        <div class="contact-info-item" style="margin-bottom:0">
          <div class="contact-info-icon"><i class="bi bi-clock"></i></div>
          <div class="contact-info-text">
            <h5>Business Hours</h5>
            <p>Mon – Fri: 9:00 AM – 6:00 PM EST<br>Weekend: 10:00 AM – 4:00 PM EST</p>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">Quick Links</div>
      <div class="card-body" style="padding:20px;display:flex;flex-direction:column;gap:10px">
        <a href="#" style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--c-surface2);border-radius:8px;text-decoration:none;color:var(--c-text);font-size:.85rem;transition:background .2s" onmouseover="this.style.background='rgba(255,107,53,0.08)'" onmouseout="this.style.background='var(--c-surface2)'">
          <i class="bi bi-question-circle" style="color:var(--c-accent)"></i> Frequently Asked Questions
        </a>
        <a href="#" style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--c-surface2);border-radius:8px;text-decoration:none;color:var(--c-text);font-size:.85rem;transition:background .2s" onmouseover="this.style.background='rgba(255,107,53,0.08)'" onmouseout="this.style.background='var(--c-surface2)'">
          <i class="bi bi-truck" style="color:var(--c-accent)"></i> Shipping Information
        </a>
        <a href="#" style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--c-surface2);border-radius:8px;text-decoration:none;color:var(--c-text);font-size:.85rem;transition:background .2s" onmouseover="this.style.background='rgba(255,107,53,0.08)'" onmouseout="this.style.background='var(--c-surface2)'">
          <i class="bi bi-arrow-counterclockwise" style="color:var(--c-accent)"></i> Returns & Refunds
        </a>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
