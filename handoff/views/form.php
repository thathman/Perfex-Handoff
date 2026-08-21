<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper"><div class="content"><div class="panel_s"><div class="panel-body">
<?php
$isEdit = isset($mode) && $mode === 'edit' && !empty($row);
$action = $isEdit ? admin_url('handoff/edit/' . (int)$row['id']) : admin_url('handoff/create');
?>
<h4 class="no-margin"><?php echo $isEdit ? 'Edit Handoff' : 'New Handoff'; ?></h4><hr class="hr-panel-heading" />
<?php echo form_open_multipart($action); ?>
<div class="row">
<div class="col-md-4"><?php echo render_select('client_id', $clients, ['userid','company'], 'Client', $isEdit ? (int)$row['client_id'] : ''); ?></div>
<div class="col-md-4"><label>Project</label><select class="form-control" name="project_id"><option value="">-- none --</option><?php foreach($projects as $p){ ?><option value="<?php echo (int)$p['id']; ?>" <?php echo ($isEdit && (int)$row['project_id'] === (int)$p['id']) ? 'selected' : ''; ?>><?php echo html_escape($p['name']); ?></option><?php } ?></select></div>
<div class="col-md-4"><label>Contract</label><select class="form-control" name="contract_id"><option value="">-- none --</option><?php foreach($contracts as $c){ ?><option value="<?php echo (int)$c['id']; ?>" <?php echo ($isEdit && (int)$row['contract_id'] === (int)$c['id']) ? 'selected' : ''; ?>><?php echo html_escape($c['subject']); ?></option><?php } ?></select></div>
</div>
<?php echo render_input('title', 'Title', $isEdit ? $row['title'] : ''); ?>
<?php echo render_textarea('description', 'Description', $isEdit ? $row['description'] : ''); ?>
<div class="form-group">
<label>Handoff File</label>
<input type="file" name="handoff_file" class="form-control" accept=".zip,.pdf,.doc,.docx,.txt,.html,.htm" <?php echo $isEdit ? '' : 'required'; ?>>
<p class="text-muted mtop5">Upload ZIP to render an HTML handoff page directly in the sign-off screen. <?php if($isEdit){ ?>Leave empty to keep current file.<?php } ?></p>
<?php if($isEdit && !empty($row['file_name'])){ ?><p class="text-muted">Current: <?php echo html_escape($row['file_name']); ?></p><?php } ?>
</div>
<button class="btn btn-primary" type="submit"><?php echo $isEdit ? 'Update Handoff' : 'Create Handoff'; ?></button>
<?php echo form_close(); ?>
</div></div></div></div>
<?php init_tail(); ?>
