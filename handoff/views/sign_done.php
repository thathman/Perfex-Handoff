<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Handoff</title></head><body style="font-family:Arial,sans-serif;max-width:680px;margin:30px auto;padding:0 12px">
<?php if (!empty($success)) { ?><h2>Thank you. Handoff signed successfully.</h2><p>Your sign-off has been recorded.</p><?php } ?>
<?php if (!empty($already)) { ?><h2>This handoff has already been signed.</h2><p>This sign link is now read-only.</p><?php } ?>
<?php if (!empty($expired)) { ?><h2>This handoff link has expired.</h2><p>Please request a fresh handoff link if you still need to complete sign-off.</p><?php } ?>
<?php if (!empty($handoff['title'])) { ?><p><strong><?php echo html_escape($handoff['title']); ?></strong></p><?php } ?>
<?php if (!empty($portal_url)) { ?><p><a href="<?php echo $portal_url; ?>">Open project handoffs in the client portal</a></p><?php } ?>
</body></html>
