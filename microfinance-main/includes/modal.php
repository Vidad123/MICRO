<?php
// Shared generic modal include for vendor pages.
// Path: microfinance-main/includes/modal.php
?>
<!-- Generic Modal (shared) -->
<style>
/* Inline modal styles to ensure popup fits viewport and fields scroll internally.
   You can move these rules into your CSS files (e.g. css/dashboard.modal-fix.css) if preferred. */
#genericModalOverlay {
  position: fixed;
  inset: 0;
  display: none;
  align-items: center;
  justify-content: center;
  background: rgba(0,0,0,0.45);
  z-index: 10000;
  padding: 16px;
  box-sizing: border-box;
}
#genericModalOverlay.active {
  display: flex;
}
#genericModal {
  background: #fff;
  width: 94%;
  max-width: 900px;
  border-radius: 6px;
  box-shadow: 0 8px 24px rgba(0,0,0,0.2);
  box-sizing: border-box;
  overflow: hidden; /* overall overflow hidden; fields scroll inside */
  display: flex;
  flex-direction: column;
  position: relative;
  z-index: 2;
  max-height: calc(100vh - 48px); /* fallback, overridden by JS fitModal */
}

/* Header */
.otp-header {
  padding: 12px 16px;
  border-bottom: 1px solid #eee;
  flex: 0 0 auto;
}
.otp-header h2 { margin: 0; font-size: 1.125rem; }

/* Fields container (scrollable) */
.otp-inputs {
  padding: 12px 16px;
  overflow-y: auto;
  flex: 1 1 auto;
  display: flex;
  flex-direction: column;
  gap: 12px;
}

/* Footer / actions */
.otp-actions {
  padding: 10px 16px;
  border-top: 1px solid #eee;
  display: flex;
  gap: 8px;
  justify-content: flex-end;
  flex: 0 0 auto;
}

/* Close button */
.close-otp {
  position: absolute;
  right: 10px;
  top: 8px;
  background: transparent;
  border: none;
  font-size: 1.1rem;
  cursor: pointer;
}

/* Ensure inputs are usable on small screens */
@media (max-width: 480px) {
  #genericModal { width: 98%; max-width: none; max-height: calc(100vh - 24px); }
  .otp-inputs { padding: 10px; }
}
</style>

<div id="genericModalOverlay" class="otp-overlay" aria-hidden="true" tabindex="-1">
  <div id="genericModal" class="otp-popup" role="dialog" aria-modal="true" aria-labelledby="genericModalTitle">
    <button id="genericModalClose" class="close-otp" aria-label="Close">
      <i data-lucide="x"></i>
    </button>

    <div class="otp-header">
      <h2 id="genericModalTitle">Modal Title</h2>
    </div>

    <form id="genericModalForm" novalidate>
      <div id="genericModalFields" class="otp-inputs">
        <!-- dynamic fields rendered here by vendor.js -->
      </div>

      <div id="genericModalFooter" class="otp-actions">
        <button type="button" id="genericModalCancel" class="btn btn-outline">Cancel</button>
        <button type="submit" id="genericModalSubmit" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
  // Local Cancel handler (closes via VendorModal)
  (function(){
    const cancel = document.getElementById('genericModalCancel');
    if (cancel) cancel.addEventListener('click', () => { if (window.VendorModal) window.VendorModal.hide(); });
  })();
</script>