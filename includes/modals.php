<!-- Status Lookup Modal -->
<div class="modal-overlay" id="statusModal">
  <div class="modal-container" style="max-width: 520px;">
    <div class="modal-header">
      <div style="display: flex; align-items: center; gap: 0.75rem;">
        <i class="fa fa-search text-gold"></i>
        <h3 style="margin: 0; color: #FFFFFF;">Check Request Status</h3>
      </div>
      <button type="button" class="modal-close" onclick="closeStatusModal()">&times;</button>
    </div>

    <div class="modal-body">
      <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.25rem;">
        Enter your official reference number (e.g. <code style="background: #F1F5F9; padding: 2px 5px; border-radius: 4px;">AFL-QT-2026-1001</code> or <code style="background: #F1F5F9; padding: 2px 5px; border-radius: 4px;">AFL-ENQ-2026-8801</code>) to check the verified status recorded in our database.
      </p>

      <form id="statusSearchForm" style="display: flex; gap: 0.5rem; margin-bottom: 1.5rem;">
        <input type="text" id="statusSearchInput" class="form-control" placeholder="Enter Reference Code" style="text-transform: uppercase; font-family: monospace;" required>
        <button type="submit" class="btn btn-primary" style="white-space: nowrap;">
          <i class="fa fa-search"></i> Check
        </button>
      </form>

      <!-- Error alert -->
      <div id="statusError" style="display: none; background: #FEF2F2; color: #991B1B; padding: 0.85rem; border-radius: 8px; font-size: 0.85rem; border: 1px solid #FECACA; margin-bottom: 1rem;"></div>

      <!-- Result Card -->
      <div id="statusResult" style="display: none; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 1.25rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #E2E8F0; padding-bottom: 0.65rem; margin-bottom: 0.75rem;">
          <strong class="status-ref-no" style="font-family: monospace; color: var(--primary-navy); font-size: 0.95rem;"></strong>
          <span class="status-badge" style="background: #FEF3C7; color: #92400E; font-size: 0.75rem; font-weight: 800; padding: 0.2rem 0.65rem; border-radius: 9999px;"></span>
        </div>

        <div style="font-size: 0.85rem; display: flex; flex-direction: column; gap: 0.4rem;">
          <div style="display: flex; justify-content: space-between;">
            <span style="color: var(--text-muted);">Client / Consignee:</span>
            <strong class="status-client" style="color: var(--text-main);"></strong>
          </div>
          <div style="display: flex; justify-content: space-between;">
            <span style="color: var(--text-muted);">Service / Request:</span>
            <span class="status-service" style="font-weight: 600;"></span>
          </div>
          <div style="display: flex; justify-content: space-between;">
            <span style="color: var(--text-muted);">Logged Date:</span>
            <span class="status-date"></span>
          </div>
          <div class="status-cost-row" style="display: none; justify-content: space-between; border-top: 1px solid #E2E8F0; padding-top: 0.4rem; color: #047857; font-weight: 800;">
            <span>Estimated Duty & Freight Rate:</span>
            <span class="status-cost"></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
