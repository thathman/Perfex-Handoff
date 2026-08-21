<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Handoff_sign extends App_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('handoff/handoff_model', 'handoff_model');
    }

    public function sign()
    {
        $token = trim((string)$this->input->get('token', true));
        if ($token === '') show_404();
        $handoff = $this->handoff_model->byToken($token);
        if (!$handoff) show_404();

        if ($handoff['status'] === 'signed') {
            $this->load->view('handoff/sign_done', [
                'already'    => true,
                'handoff'    => $handoff,
                'portal_url' => $this->getPortalProjectUrl($handoff),
            ]);
            return;
        }
        if (!empty($handoff['expires_at']) && strtotime($handoff['expires_at']) < time()) {
            $this->load->view('handoff/sign_done', [
                'expired'    => true,
                'handoff'    => $handoff,
                'portal_url' => $this->getPortalProjectUrl($handoff),
            ]);
            return;
        }

        if ($this->input->post()) {
            $signerEmail = $this->input->post('signer_email', true);
            if ($signerEmail === null || trim($signerEmail) === '') {
                $signerEmail = $this->input->post('email', true);
            }
            if ($signerEmail === null || trim($signerEmail) === '') {
                $signerEmail = $handoff['sent_to_email'] ?? '';
            }

            $this->handoff_model->sign($handoff, [
                'signer_name' => (string)($handoff['accepted_display_name'] ?? ''),
                'signer_email' => $signerEmail,
                'notes' => $this->input->post('notes', true),
                'signature_data' => $this->input->post('signature_data', false),
            ]);

            $handoff = $this->handoff_model->byId((int)$handoff['id']);
            if ($handoff && !empty($handoff['render_file_path'])) {
                $this->render_html_sign_page($handoff, $token);
                return;
            }
            $this->load->view('handoff/sign_done', [
                'success'    => true,
                'handoff'    => $handoff,
                'portal_url' => $this->getPortalProjectUrl($handoff),
            ]);
            return;
        }

        if (!empty($handoff['render_file_path'])) {
            $this->render_html_sign_page($handoff, $token);
            return;
        }

        $this->load->view('handoff/sign', ['handoff' => $handoff, 'token' => $token]);
    }

    public function download()
    {
        $token = trim((string)$this->input->get('token', true));
        if ($token === '') show_404();
        $handoff = $this->handoff_model->byToken($token);
        if (!$handoff || empty($handoff['file_path'])) show_404();
        if (!empty($handoff['expires_at']) && strtotime($handoff['expires_at']) < time()) show_404();

        $abs = FCPATH . ltrim($handoff['file_path'], '/');
        if (!file_exists($abs)) show_404();
        header('Content-Type: ' . ($handoff['mime_type'] ?: 'application/octet-stream'));
        header('Content-Disposition: attachment; filename="' . basename($handoff['file_name']) . '"');
        readfile($abs);
        exit;
    }

    private function render_html_sign_page(array $handoff, $token)
    {
        $rel = ltrim((string)$handoff['render_file_path'], '/');
        $abs = FCPATH . $rel;
        if (!is_file($abs)) {
            log_message('debug', 'Handoff render missing, attempting restore. handoff_id=' . (int)$handoff['id'] . ' rel=' . $rel);
            if ($this->try_restore_render_file($handoff)) {
                $handoff = $this->handoff_model->byId((int)$handoff['id']) ?: $handoff;
                $rel = ltrim((string)$handoff['render_file_path'], '/');
                $abs = FCPATH . $rel;
                log_message('debug', 'Handoff restore attempted. handoff_id=' . (int)$handoff['id'] . ' new_rel=' . $rel . ' exists=' . (is_file($abs) ? '1' : '0'));
            }
        }
        if (!is_file($abs)) {
            $this->load->view('handoff/sign', ['handoff' => $handoff, 'token' => $token]);
            return;
        }

        $html = @file_get_contents($abs);
        if ($html === false || trim($html) === '') {
            $this->load->view('handoff/sign', ['handoff' => $handoff, 'token' => $token]);
            return;
        }

        $dirUrl = rtrim(site_url(dirname($rel)), '/') . '/';
        if (stripos($html, '<head') !== false && stripos($html, '<base ') === false) {
            $html = preg_replace('/<head([^>]*)>/i', '<head$1><base href="' . html_escape($dirUrl) . '">', $html, 1);
        }

        $ctx = $this->build_render_context($handoff, $token);
        $html = $this->apply_template_tokens($html, $ctx);
        $html = $this->inject_signoff_layout_fix_css($html);
        if (!$ctx['token_detected']) {
            $html = $this->append_label_fallback_script($html, $ctx);
            $html = $this->append_signoff_section_if_missing($html, $ctx);
        }

        header('Content-Type: text/html; charset=UTF-8');
        echo $html;
        exit;
    }

    private function build_render_context(array $handoff, $token)
    {
        $deliveredBy = trim((string)($handoff['delivered_by_name'] ?? ''));
        if ($deliveredBy === '' && !empty($handoff['sent_by'])) {
            $staff = $this->db->select('firstname,lastname')->where('staffid', (int)$handoff['sent_by'])->get(db_prefix() . 'staff')->row();
            $deliveredBy = trim((string)(($staff->firstname ?? '') . ' ' . ($staff->lastname ?? '')));
        }
        if ($deliveredBy === '') {
            $deliveredBy = 'Admin';
        }

        $acceptedBy = trim((string)($handoff['accepted_display_name'] ?? ''));
        if ($acceptedBy === '') {
            $client = $this->db->select('company')->where('userid', (int)$handoff['client_id'])->get(db_prefix() . 'clients')->row();
            $acceptedBy = trim((string)($client->company ?? 'Client'));
        }

        $sigPath = trim((string)($handoff['delivered_signature_path'] ?? ''));
        if ($sigPath === '') {
            $opt = trim((string)get_option('signature_image'));
            if ($opt !== '') {
                $sigPath = 'uploads/company/' . ltrim($opt, '/');
            }
        }
        $sigUrl = $sigPath !== '' ? base_url(ltrim($sigPath, '/')) : '';

        $signAction = site_url('handoff/handoff_sign/sign?token=' . urlencode($token));
        $csrfField = '<input type="hidden" name="' . html_escape($this->security->get_csrf_token_name()) . '" value="' . html_escape($this->security->get_csrf_hash()) . '">';
        $emailValue = html_escape((string)($handoff['sent_to_email'] ?? ''));
        $isSigned = ((string)($handoff['status'] ?? '') === 'signed');
        $acceptedDate = !empty($handoff['accepted_date']) ? _d($handoff['accepted_date']) : '';
        $deliveredDate = !empty($handoff['sent_at']) ? _d($handoff['sent_at']) : _d(date('Y-m-d'));
        $clientSignatureHtml = '';
        if ($isSigned) {
            $signoff = $this->db->select('signature_path')->where('handoff_id', (int)$handoff['id'])->get(db_prefix() . 'handoff_signoffs')->row();
            if (!empty($signoff->signature_path)) {
                $clientSignatureHtml = '<img src="' . html_escape(base_url(ltrim((string)$signoff->signature_path, '/'))) . '" alt="Accepted signature" style="max-height:34px;max-width:180px;display:inline-block;vertical-align:middle;margin-left:8px;">';
            }
        }

        return [
            'delivered_by_name' => html_escape($deliveredBy),
            'delivered_date' => html_escape($deliveredDate),
            'accepted_by_name' => html_escape($acceptedBy),
            'accepted_date' => html_escape($acceptedDate),
            'admin_signature_html' => $sigUrl !== '' ? '<img src="' . html_escape($sigUrl) . '" alt="Delivered signature" style="max-height:34px;max-width:180px;display:inline-block;vertical-align:middle;margin-left:8px;">' : '',
            'client_email_input' => '<input type="email" name="signer_email" value="' . $emailValue . '" required style="width:100%;padding:10px;">',
            'client_signature_canvas' => $isSigned ? '<p style="color:#1f6f43;margin:0;">Signed.</p>' : '<p style="margin:0 0 8px;color:#666;">You can sign using your mouse or your finger on a touch screen.</p><canvas id="handoff-sign-canvas" style="border:1px solid #bbb;width:100%;height:180px;touch-action:none"></canvas><br><button type="button" onclick="handoffClearSig()">Clear</button><input type="hidden" name="signature_data" id="handoff_signature_data" />',
            'signoff_submit_button' => $isSigned ? '' : '<button type="submit" onclick="return handoffBeforeSubmit()" style="background:#2563eb;color:#fff;border:none;padding:10px 14px;border-radius:6px;cursor:pointer;">Submit Sign-Off</button>',
            'client_signature_image' => $clientSignatureHtml,
            'csrf_field' => $csrfField,
            'sign_action' => html_escape($signAction),
            'is_signed' => $isSigned,
            'token_detected' => false,
        ];
    }

    private function apply_template_tokens($html, array &$ctx)
    {
        $tokens = [
            '{{DELIVERED_BY_NAME}}' => $ctx['delivered_by_name'],
            '{{DELIVERED_DATE}}' => $ctx['delivered_date'],
            '{{ACCEPTED_BY_NAME}}' => $ctx['accepted_by_name'],
            '{{ACCEPTED_DATE}}' => $ctx['accepted_date'],
            '{{ADMIN_SIGNATURE_IMAGE}}' => $ctx['admin_signature_html'],
            '{{CLIENT_EMAIL_INPUT}}' => $ctx['client_email_input'],
            '{{CLIENT_SIGNATURE_CANVAS}}' => $ctx['client_signature_canvas'],
            '{{SIGNOFF_SUBMIT_BUTTON}}' => $ctx['signoff_submit_button'],
            '{{CLIENT_SIGNATURE_IMAGE}}' => $ctx['client_signature_image'],
        ];
        foreach ($tokens as $k => $v) {
            if (strpos($html, $k) !== false) {
                $ctx['token_detected'] = true;
                $html = str_replace($k, $v, $html);
            }
        }
        if ($ctx['token_detected']) {
            $formOpen = '<form method="post" action="' . $ctx['sign_action'] . '" id="handoff-inline-sign-form">' . $ctx['csrf_field'];
            $formClose = '</form>';
            if (stripos($html, '</body>') !== false) {
                $html = preg_replace('/<\/body>/i', $formClose . $this->signature_canvas_script() . '</body>', $html, 1);
                $html = preg_replace('/<body([^>]*)>/i', '<body$1>' . $formOpen, $html, 1);
            } else {
                $html .= $formOpen . $formClose . $this->signature_canvas_script();
            }
        }
        return $html;
    }

    private function append_label_fallback_script($html, array $ctx)
    {
        $js = '
<script>
(function(){
  var deliveredBy = ' . json_encode(html_entity_decode($ctx['delivered_by_name'], ENT_QUOTES, 'UTF-8')) . ';
  var deliveredDate = ' . json_encode(html_entity_decode($ctx['delivered_date'], ENT_QUOTES, 'UTF-8')) . ';
  var acceptedBy = ' . json_encode(html_entity_decode($ctx['accepted_by_name'], ENT_QUOTES, 'UTF-8')) . ';
  var acceptedDate = ' . json_encode(html_entity_decode($ctx['accepted_date'], ENT_QUOTES, 'UTF-8')) . ';
  var sigHtml = ' . json_encode($ctx['admin_signature_html']) . ';
  var clientSignature = ' . json_encode($ctx['client_signature_image']) . ';
  var signoff = document.querySelector(".signoff");
  if (!signoff) return;
  var fields = signoff.querySelectorAll(".field");
  var dateCount = 0;
  fields.forEach(function(f){
    var labEl = f.querySelector(".lab");
    var lnEl = f.querySelector(".ln");
    if(!labEl || !lnEl) return;
    var t = (labEl.textContent || "").toLowerCase();
    if (t.indexOf("delivered by") !== -1) {
      lnEl.innerHTML = "<span>" + deliveredBy + "</span>" + sigHtml;
      return;
    }
    if (t.indexOf("accepted by") !== -1) {
      lnEl.innerHTML = "<span>" + acceptedBy + "</span>" + clientSignature;
      return;
    }
    if (t === "date" || t.indexOf("date") !== -1) {
      dateCount++;
      lnEl.innerHTML = "<span>" + (dateCount === 1 ? deliveredDate : acceptedDate) + "</span>";
    }
  });
})();
</script>';
        if (stripos($html, '</body>') !== false) {
            return preg_replace('/<\/body>/i', $js . '</body>', $html, 1);
        }
        return $html . $js;
    }

    private function append_signoff_section_if_missing($html, array $ctx)
    {
        if ($ctx['is_signed']) {
            return $html;
        }
        if (stripos($html, 'id="handoff-sign-controls"') !== false || stripos($html, "id='handoff-sign-controls'") !== false) {
            return $html;
        }
        $injected = '
<section id="handoff-sign-controls" style="max-width:760px;margin:24px 0 0;clear:both;padding:16px;border:1px solid #ddd;border-radius:8px;background:#fff;">
  <h3 style="margin:0 0 12px 0;">Sign-Off</h3>
  <form method="post" action="' . $ctx['sign_action'] . '" style="display:block;">
    ' . $ctx['csrf_field'] . '
    <p><label>Email</label><br>' . $ctx['client_email_input'] . '</p>
    <p><label>Signature</label><br>' . $ctx['client_signature_canvas'] . '</p>
    ' . $ctx['signoff_submit_button'] . '
  </form>
</section>' . $this->signature_canvas_script();

        if (stripos($html, '</body>') !== false) {
            return preg_replace('/<\/body>/i', $injected . '</body>', $html, 1);
        }
        return $html . $injected;
    }

    private function signature_canvas_script()
    {
        return '
<script>
(function(){
  var c=document.getElementById("handoff-sign-canvas"); if(!c) return;
  var x=c.getContext("2d"), d=false;
  function rs(){ c.width=c.offsetWidth; c.height=180; x.lineWidth=2; x.lineCap="round"; x.strokeStyle="#111"; }
  function p(e){ var r=c.getBoundingClientRect(); var t=e.touches?e.touches[0]:e; return {x:t.clientX-r.left,y:t.clientY-r.top};}
  function dn(e){ d=true; var a=p(e); x.beginPath(); x.moveTo(a.x,a.y); }
  function mv(e){ if(!d) return; if(e.preventDefault) e.preventDefault(); var a=p(e); x.lineTo(a.x,a.y); x.stroke(); }
  function up(){ d=false; }
  c.addEventListener("mousedown",dn); c.addEventListener("mousemove",mv); window.addEventListener("mouseup",up);
  c.addEventListener("touchstart",dn,{passive:false}); c.addEventListener("touchmove",mv,{passive:false}); window.addEventListener("touchend",up);
  window.handoffClearSig=function(){ x.clearRect(0,0,c.width,c.height); };
  window.handoffBeforeSubmit=function(){ var i=document.getElementById("handoff_signature_data"); if(i){ i.value=c.toDataURL("image/png"); } return true; };
  window.addEventListener("resize",rs); rs();
})();
</script>';
    }

    private function inject_signoff_layout_fix_css($html)
    {
        $css = '<style id="handoff-signoff-fix-css">.signoff .field .ln{height:auto !important;min-height:38px;display:flex;align-items:flex-end;gap:8px;flex-wrap:wrap;padding:4px 0 2px;line-height:1.25}#handoff-sign-controls{clear:both;display:block}</style>';
        if (stripos($html, '</head>') !== false) {
            return preg_replace('/<\/head>/i', $css . '</head>', $html, 1);
        }
        if (stripos($html, '<body') !== false) {
            return preg_replace('/<body([^>]*)>/i', '<body$1>' . $css, $html, 1);
        }
        return $css . $html;
    }

    private function getPortalProjectUrl($handoff)
    {
        if (empty($handoff['project_id'])) {
            return '';
        }

        return site_url('clients/project/' . (int) $handoff['project_id'] . '?group=project_handoffs');
    }

    private function try_restore_render_file(array $handoff)
    {
        if (empty($handoff['file_path'])) {
            log_message('debug', 'Handoff restore skipped: empty file_path for handoff_id=' . (int)$handoff['id']);
            return false;
        }
        $source = FCPATH . ltrim((string)$handoff['file_path'], '/');
        if (!is_file($source)) {
            log_message('debug', 'Handoff restore skipped: source file missing for handoff_id=' . (int)$handoff['id'] . ' source=' . $source);
            return false;
        }
        if (strtolower((string)pathinfo($source, PATHINFO_EXTENSION)) !== 'zip') {
            log_message('debug', 'Handoff restore skipped: source is not zip for handoff_id=' . (int)$handoff['id'] . ' source=' . $source);
            return false;
        }
        if (!class_exists('ZipArchive')) {
            log_message('error', 'Handoff restore failed: ZipArchive class missing for handoff_id=' . (int)$handoff['id']);
            return false;
        }

        $extractRoot = module_dir_path(HANDOFF_MODULE, 'uploads/handoffs/extracted');
        if (!is_dir($extractRoot)) {
            @mkdir($extractRoot, 0755, true);
        }
        $folder = 'handoff_' . (int)$handoff['id'] . '_' . time();
        $target = rtrim($extractRoot, '/\\') . '/' . $folder;
        if (!is_dir($target)) {
            @mkdir($target, 0755, true);
        }

        $zip = new ZipArchive();
        if ($zip->open($source) !== true) {
            log_message('error', 'Handoff restore failed: cannot open zip for handoff_id=' . (int)$handoff['id'] . ' source=' . $source);
            return false;
        }
        $zip->extractTo($target);
        $zip->close();

        $entry = $this->find_html_entry($target);
        if (!$entry) {
            log_message('error', 'Handoff restore failed: no html entry found for handoff_id=' . (int)$handoff['id'] . ' target=' . $target);
            return false;
        }

        if (!empty($handoff['extracted_dir'])) {
            $old = FCPATH . ltrim((string)$handoff['extracted_dir'], '/');
            if (is_dir($old)) {
                $this->delete_dir_recursive($old);
            }
        }

        $renderRel = 'modules/' . HANDOFF_MODULE . '/uploads/handoffs/extracted/' . $folder . '/' . ltrim(str_replace('\\', '/', substr($entry, strlen($target))), '/');
        $dirRel = 'modules/' . HANDOFF_MODULE . '/uploads/handoffs/extracted/' . $folder;
        $this->handoff_model->updatePackageMeta((int)$handoff['id'], [
            'render_file_path' => $renderRel,
            'extracted_dir' => $dirRel,
        ]);
        log_message('debug', 'Handoff restore success: handoff_id=' . (int)$handoff['id'] . ' render=' . $renderRel);

        return true;
    }

    private function find_html_entry($root)
    {
        $candidates = [];
        $iter = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS));
        foreach ($iter as $f) {
            if (!$f->isFile()) {
                continue;
            }
            $ext = strtolower((string)pathinfo($f->getFilename(), PATHINFO_EXTENSION));
            if ($ext !== 'html' && $ext !== 'htm') {
                continue;
            }
            $name = strtolower((string)$f->getFilename());
            if ($name === 'index.html' || $name === 'index.htm') {
                return $f->getPathname();
            }
            $candidates[] = $f->getPathname();
        }
        return !empty($candidates) ? $candidates[0] : null;
    }

    private function delete_dir_recursive($dir)
    {
        $items = @scandir($dir);
        if ($items === false) {
            return;
        }
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $dir . DIRECTORY_SEPARATOR . $item;
            if (is_dir($path)) {
                $this->delete_dir_recursive($path);
            } else {
                @unlink($path);
            }
        }
        @rmdir($dir);
    }
}
