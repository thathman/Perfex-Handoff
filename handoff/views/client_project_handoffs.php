<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$CI = &get_instance();
$rows = $CI->db->where('project_id', (int)$project->id)
    ->where('client_id', get_client_user_id())
    ->order_by('id', 'DESC')
    ->get(db_prefix() . 'handoffs')
    ->result_array();
?>
<?php if (empty($rows)) { ?>
<div class="alert alert-info">No handoffs are available for this project yet.</div>
<?php } else { ?>
<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Sent</th>
                <th>Signed</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row) { ?>
            <tr>
                <td><?= html_escape($row['title']); ?></td>
                <td><?= html_escape(ucfirst($row['status'])); ?></td>
                <td><?= !empty($row['sent_at']) ? _dt($row['sent_at']) : '-'; ?></td>
                <td><?= !empty($row['signed_at']) ? _dt($row['signed_at']) : '-'; ?></td>
                <td><a class="btn btn-default btn-sm" href="<?= site_url('handoff/client/view/' . $project->id . '/' . $row['id']); ?>">View</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php } ?>
