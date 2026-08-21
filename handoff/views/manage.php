<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper"><div class="content"><div class="panel_s"><div class="panel-body">
<h4 class="no-margin">Handoffs</h4><hr class="hr-panel-heading" />
<a href="<?php echo admin_url('handoff/create'); ?>" class="btn btn-primary mbottom15">New Handoff</a>
<table class="table table-striped"><thead><tr><th>ID</th><th>Title</th><th>Client</th><th>Project</th><th>Contract</th><th>Status</th><th>Sent</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($rows as $r) { ?>
<tr>
<td><?php echo (int)$r['id']; ?></td>
<td><?php echo html_escape($r['title']); ?></td>
<td><?php echo html_escape($r['company']); ?></td>
<td><?php echo html_escape($r['project_name'] ?: '-'); ?></td>
<td><?php echo html_escape($r['contract_subject'] ?: '-'); ?></td>
<td><?php echo html_escape($r['status']); ?></td>
<td><?php echo html_escape($r['sent_to_email'] ?: '-'); ?></td>
<td>
<?php if (!empty($r['file_path'])) { ?><a class="btn btn-default btn-sm" href="<?php echo admin_url('handoff/download/' . (int)$r['id']); ?>">File</a><?php } ?>
<a class="btn btn-info btn-sm" href="<?php echo admin_url('handoff/edit/' . (int)$r['id']); ?>">Edit</a>
<?php if ($r['status'] !== 'signed') { ?><a class="btn btn-primary btn-sm" href="<?php echo admin_url('handoff/send/' . (int)$r['id']); ?>">Send</a><?php } ?>
<a class="btn btn-danger btn-sm" href="<?php echo admin_url('handoff/delete/' . (int)$r['id']); ?>" onclick="return confirm('Delete this handoff? This cannot be undone.');">Delete</a>
</td>
</tr>
<?php } ?>
</tbody></table>
</div></div></div></div>
<?php init_tail(); ?>
