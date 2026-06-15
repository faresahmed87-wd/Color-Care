<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('admin_feedback_title'); ?> - <?php echo e(APP_NAME); ?></title>
    <link rel="icon" type="image/jpeg" href="<?php echo faviconUrl(); ?>">
    <link rel="shortcut icon" href="<?php echo faviconUrl(); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
    <div class="site-background">
        <div class="site-bg-gradient site-bg-gradient-1"></div>
        <div class="site-bg-gradient site-bg-gradient-2"></div>
        <div class="site-bg-gradient site-bg-gradient-3"></div>
    </div>

    <?php include BASE_PATH . '/includes/navbar.php'; ?>

    <section class="features-section" style="padding: 120px 0 60px;">
        <div class="features-container" style="max-width: 1100px; margin: 0 auto;">
            <div class="features-header" style="text-align: center;">
                <h2 class="features-title"><?php echo t('admin_feedback_title'); ?></h2>
                <p style="color: #64748b; margin-top: 10px; font-size: 1.05rem;">
                    <?php echo t('admin_feedback_only_admin'); ?>
                </p>
            </div>

            <div style="margin-top: 40px;">
                <div class="feature-card" style="padding: 24px; border-radius: 0;">
                    <?php if (empty($items)): ?>
                        <p style="color:#64748b; text-align:center; margin: 0;">
                            <?php echo t('admin_feedback_empty'); ?>
                        </p>
                    <?php else: ?>
                        <!-- Bulk Actions (hidden until selection) -->
                        <div id="bulkActionsBar" style="display:none; margin-bottom: 14px; padding: 12px; border-radius: 14px; background: rgba(37, 99, 235, 0.06); border: 1px solid rgba(37, 99, 235, 0.15); align-items: center; justify-content: space-between; gap: 12px;">
                            <div style="color:#1e40af; font-weight: 700;">
                                <span id="selectedCount">0</span> <?php echo t('admin_feedback_selected'); ?>
                            </div>
                            <form method="post" action="<?php echo baseUrl('admin/feedback'); ?>" id="bulkActionForm" style="display:flex; gap: 8px; flex-wrap: wrap; align-items:center;">
                                <input type="hidden" name="action" id="bulkActionInput" value="">
                                <span id="bulkIdsContainer"></span>
                                <button type="button" class="signin-btn" id="pinSelectedBtn" style="padding: 8px 12px; font-size: 0.85rem; margin-left: 0;">
                                    <?php echo t('admin_feedback_pin'); ?>
                                </button>
                                <button type="button" class="signin-btn" id="unpinSelectedBtn" style="padding: 8px 12px; font-size: 0.85rem; margin-left: 0; display:none;">
                                    <?php echo t('admin_feedback_unpin'); ?>
                                </button>
                                <button type="button" class="signin-btn" id="replySelectedBtn" style="padding: 8px 12px; font-size: 0.85rem; margin-left: 0;">
                                    <?php echo t('admin_feedback_reply'); ?>
                                </button>
                                <button type="button" class="signin-btn" id="deleteSelectedBtn" style="padding: 8px 12px; font-size: 0.85rem; margin-left: 0; background: #dc2626; animation: none;">
                                    <?php echo t('admin_feedback_delete'); ?>
                                </button>
                            </form>
                        </div>

                        <div style="overflow: hidden; width: 100%;">
                            <table style="width:100%; border-collapse: collapse; font-size: 0.95rem; table-layout: fixed;">
                                <thead>
                                    <tr style="text-align:left; border-bottom: 1px solid rgba(37, 99, 235, 0.15);">
                                        <th style="padding: 10px 8px; width: 40px;">
                                            <input type="checkbox" id="selectAllFeedback" class="fb-checkbox">
                                        </th>
                                        <th style="padding: 10px 8px; width: 140px;"><?php echo t('admin_feedback_col_date'); ?></th>
                                        <th style="padding: 10px 8px; width: 100px;"><?php echo t('admin_feedback_col_type'); ?></th>
                                        <th style="padding: 10px 8px; width: 120px;"><?php echo t('admin_feedback_col_name'); ?></th>
                                        <th style="padding: 10px 8px; width: 180px;"><?php echo t('admin_feedback_col_email'); ?></th>
                                        <th style="padding: 10px 8px;"><?php echo t('admin_feedback_col_message'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $it): ?>
                                        <tr class="fb-message-row" data-fb-id="<?php echo e($it['id'] ?? ''); ?>" style="border-bottom: 1px solid rgba(148, 163, 184, 0.35); vertical-align: top; cursor: pointer;">
                                            <td style="padding: 10px 8px; white-space: nowrap;" onclick="event.stopPropagation();">
                                                <input
                                                    type="checkbox"
                                                    class="fb-select fb-checkbox"
                                                    value="<?php echo e($it['id'] ?? ''); ?>"
                                                    data-pinned="<?php echo !empty($it['pinned']) ? '1' : '0'; ?>"
                                                    data-email="<?php echo e($it['email'] ?? ''); ?>"
                                                >
                                            </td>
                                            <td style="padding: 10px 8px; color:#64748b; white-space: nowrap; font-size: 0.85rem;"><?php echo e($it['created_at'] ?? ''); ?></td>
                                            <td style="padding: 10px 8px; color:#1e40af; font-weight: 700;">
                                                <?php echo !empty($it['pinned']) ? '📌 ' : ''; ?><?php echo e($it['type'] ?? ''); ?>
                                            </td>
                                            <td style="padding: 10px 8px; word-wrap: break-word;"><?php echo e($it['name'] ?? ''); ?></td>
                                            <td style="padding: 10px 8px; word-wrap: break-word;">
                                                <?php if (!empty($it['email'])): ?>
                                                    <a href="mailto:<?php echo e($it['email']); ?>?subject=<?php echo rawurlencode(t('admin_feedback_mail_subject')); ?>" style="color:#2563eb; text-decoration:none; word-break: break-all;">
                                                        <?php echo e($it['email']); ?>
                                                    </a>
                                                <?php else: ?>
                                                    —
                                                <?php endif; ?>
                                            </td>
                                            <td style="padding: 10px 8px; color:#334155; word-wrap: break-word; word-break: break-word;">
                                                <?php echo nl2br(e($it['message'] ?? '')); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div style="text-align: center; margin-top: 40px;">
                <a href="<?php echo baseUrl('/'); ?>" class="signin-btn" style="display: inline-block;">
                    <?php echo t('contact_return_home'); ?>
                </a>
            </div>
        </div>
    </section>

    <?php include BASE_PATH . '/includes/footer.php'; ?>

    <script>
    (function() {
        const bar = document.getElementById('bulkActionsBar');
        const countEl = document.getElementById('selectedCount');
        const selectAll = document.getElementById('selectAllFeedback');
        const checkboxes = Array.from(document.querySelectorAll('.fb-select'));
        const idsContainer = document.getElementById('bulkIdsContainer');
        const actionInput = document.getElementById('bulkActionInput');
        const form = document.getElementById('bulkActionForm');

        const pinBtn = document.getElementById('pinSelectedBtn');
        const unpinBtn = document.getElementById('unpinSelectedBtn');
        const replyBtn = document.getElementById('replySelectedBtn');
        const deleteBtn = document.getElementById('deleteSelectedBtn');

        function selected() {
            return checkboxes.filter(cb => cb.checked);
        }

        function renderHiddenIds(ids) {
            idsContainer.innerHTML = '';
            ids.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                idsContainer.appendChild(input);
            });
        }

        function refreshUI() {
            const selectedBoxes = selected();
            const ids = selectedBoxes.map(cb => cb.value).filter(Boolean);
            const n = ids.length;
            countEl.textContent = String(n);
            bar.style.display = n > 0 ? 'flex' : 'none';
            renderHiddenIds(ids);

            // Determine if any pinned / any unpinned / any email
            let hasPinned = false;
            let hasUnpinned = false;
            let hasEmail = false;
            selectedBoxes.forEach(cb => {
                if (cb.dataset.pinned === '1') hasPinned = true;
                if (cb.dataset.pinned !== '1') hasUnpinned = true;
                if ((cb.dataset.email || '').trim() !== '') hasEmail = true;
            });

            pinBtn.style.display = hasUnpinned && n > 0 ? 'inline-flex' : 'none';
            unpinBtn.style.display = hasPinned && n > 0 ? 'inline-flex' : 'none';
            // Show Reply only when exactly one item is selected (one customer to reply to)
            replyBtn.style.display = hasEmail && n === 1 ? 'inline-flex' : 'none';

            if (selectAll) {
                selectAll.checked = n > 0 && n === checkboxes.length;
                selectAll.indeterminate = n > 0 && n < checkboxes.length;
            }
        }

        if (selectAll) {
            selectAll.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = selectAll.checked);
                refreshUI();
            });
        }

        checkboxes.forEach(cb => cb.addEventListener('change', refreshUI));

        // Make entire row clickable to toggle selection (so bar appears reliably when clicking anywhere on message)
        document.querySelectorAll('.fb-message-row').forEach(function(row) {
            row.addEventListener('click', function(e) {
                // Skip if clicking a link, button, or the checkbox cell (already handled)
                if (e.target.closest('a') || e.target.closest('button') || e.target.type === 'checkbox') return;
                const cb = row.querySelector('.fb-select');
                if (cb) {
                    cb.checked = !cb.checked;
                    refreshUI();
                }
            });
        });

        pinBtn.addEventListener('click', function() {
            actionInput.value = 'pin_many';
            form.submit();
        });

        unpinBtn.addEventListener('click', function() {
            actionInput.value = 'unpin_many';
            form.submit();
        });

        replyBtn.addEventListener('click', function() {
            const selectedBoxes = selected();
            const emails = [];
            selectedBoxes.forEach(cb => {
                const em = (cb.dataset.email || '').trim();
                if (em && !emails.includes(em)) {
                    emails.push(em);
                }
            });
            if (emails.length === 0) {
                return;
            }
            const subject = encodeURIComponent('<?php echo t('admin_feedback_mail_subject'); ?>');
            const body = encodeURIComponent('<?php echo t('admin_feedback_mail_body'); ?>');
            window.location.href = 'mailto:' + emails.join(',') + '?subject=' + subject + '&body=' + body;
        });

        deleteBtn.addEventListener('click', function() {
            if (confirm('<?php echo e(t('admin_feedback_delete_confirm')); ?>')) {
                actionInput.value = 'delete_many';
                form.submit();
            }
        });

        refreshUI();
    })();
    </script>
</body>
</html>

