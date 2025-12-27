<?php if ($show_popup): ?>
<div id="loginPopup" class="fixed inset-0 flex items-center justify-center bg-gray-950/50 z-50 hidden">
  <?php include 'RegisterForm.php'; ?>
</div>
<script>
    // Delay the popup by 3 seconds
    setTimeout(() => {
        document.getElementById('loginPopup').classList.remove('hidden');
    }, 3000); // 3000ms = 3 seconds
</script>
<?php endif; ?>
