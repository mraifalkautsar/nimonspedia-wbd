<script>
  window.__USER__ = <?php echo json_encode($_SESSION['user'] ?? null); ?>;
</script>
<div id="chat-root"></div>
<script src="/assets/js/chat.bundle.js"></script>