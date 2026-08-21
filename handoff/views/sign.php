<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Handoff Sign-Off</title>
<style>body{font-family:Arial,sans-serif;max-width:980px;margin:20px auto;padding:0 12px}.box{border:1px solid #ddd;border-radius:8px;padding:16px}.sig{border:1px solid #bbb;width:100%;height:180px;touch-action:none}.btn{background:#2563eb;color:#fff;border:none;padding:10px 14px;border-radius:6px;cursor:pointer}.muted{color:#666}.render-wrap{margin:14px 0}.render-frame{width:100%;min-height:640px;border:1px solid #ddd;border-radius:8px}</style>
</head><body>
<div class="box">
<h2><?php echo html_escape($handoff['title']); ?></h2>
<p class="muted"><?php echo nl2br(html_escape($handoff['description'])); ?></p>
<?php if (!empty($handoff['render_file_path'])) { ?>
<div class="render-wrap">
<h4>Handoff Document Preview</h4>
<iframe class="render-frame" src="<?php echo base_url($handoff['render_file_path']); ?>"></iframe>
</div>
<?php } ?>
<?php if (!empty($handoff['file_path'])) { ?><p><a href="<?php echo site_url('handoff/handoff_sign/download?token=' . urlencode($token)); ?>">Download Handoff File</a></p><?php } ?>
<form method="post">
<input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
<p><label>Email</label><br><input type="email" name="signer_email" required style="width:100%"></p>
<p class="muted">You can sign using your mouse or your finger on a touch screen.</p>
<p><label>Signature</label><br><canvas id="sig" class="sig"></canvas><br><button type="button" onclick="clearSig()">Clear</button></p>
<input type="hidden" name="signature_data" id="signature_data" />
<button class="btn" type="submit" onclick="return beforeSubmit()">Sign Off</button>
</form>
</div>
<script>
const c=document.getElementById('sig'),x=c.getContext('2d');let d=false;function rs(){c.width=c.offsetWidth;c.height=180;x.lineWidth=2;x.lineCap='round';x.strokeStyle='#111'}
function p(e){const r=c.getBoundingClientRect();const t=e.touches?e.touches[0]:e;return {x:t.clientX-r.left,y:t.clientY-r.top}}
function dn(e){d=true;const a=p(e);x.beginPath();x.moveTo(a.x,a.y)}
function mv(e){if(!d)return;e.preventDefault();const a=p(e);x.lineTo(a.x,a.y);x.stroke()}
function up(){d=false}
c.addEventListener('mousedown',dn);c.addEventListener('mousemove',mv);window.addEventListener('mouseup',up);
c.addEventListener('touchstart',dn,{passive:false});c.addEventListener('touchmove',mv,{passive:false});window.addEventListener('touchend',up);
function clearSig(){x.clearRect(0,0,c.width,c.height)}
function beforeSubmit(){document.getElementById('signature_data').value=c.toDataURL('image/png');return true}
window.addEventListener('resize',rs);rs();
</script>
</body></html>
