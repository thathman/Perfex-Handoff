<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="panel_s">
    <div class="panel-body">
        <div class="tw-flex tw-items-center tw-justify-between tw-mb-4">
            <div>
                <h4 class="tw-my-0"><?= html_escape($handoff['title']); ?></h4>
                <p class="text-muted tw-mt-1"><?= html_escape(ucfirst($handoff['status'])); ?><?php if (!empty($handoff['signed_at'])) { ?> · Signed <?= _dt($handoff['signed_at']); ?><?php } ?></p>
            </div>
            <a class="btn btn-default" href="<?= site_url('clients/project/' . $project->id . '?group=project_handoffs'); ?>">Back to Handoffs</a>
        </div>

        <?php if (!empty($handoff['render_file_path'])) { ?>
        <iframe src="<?= base_url($handoff['render_file_path']); ?>" style="width:100%;min-height:900px;border:1px solid #ddd;border-radius:6px;"></iframe>
        <?php } elseif (!empty($handoff['file_path'])) { ?>
        <div class="alert alert-info">Document preview is unavailable for this file type in the portal.</div>
        <?php } else { ?>
        <div class="alert alert-warning">This handoff document is not available right now.</div>
        <?php } ?>
    </div>
</div>
