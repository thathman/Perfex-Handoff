<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Handoff extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('handoff/handoff_model', 'handoff_model');
    }

    public function index()
    {
        if (!staff_can('view', 'handoff') && !is_admin()) access_denied('handoff');
        $data['title'] = 'Handoffs';
        $data['rows'] = $this->handoff_model->all();
        $this->load->view('handoff/manage', $data);
    }

    public function create()
    {
        if (!staff_can('create', 'handoff') && !is_admin()) access_denied('handoff');
        if ($this->input->post()) {
            $id = $this->handoff_model->create($this->input->post());
            if ($id > 0 && isset($_FILES['handoff_file']) && !empty($_FILES['handoff_file']['name'])) {
                $this->save_file($id);
            }
            set_alert('success', 'Handoff draft created.');
            redirect(admin_url('handoff'));
        }

        $data['title'] = 'New Handoff';
        $data['clients'] = $this->db->select('userid,company')->from(db_prefix() . 'clients')->where('active',1)->order_by('company','ASC')->get()->result_array();
        $data['projects'] = $this->db->select('id,name,clientid')->from(db_prefix() . 'projects')->order_by('id','DESC')->get()->result_array();
        $data['contracts'] = $this->db->select('id,subject,client,project_id')->from(db_prefix() . 'contracts')->order_by('id','DESC')->get()->result_array();
        $data['mode'] = 'create';
        $data['row'] = null;
        $this->load->view('handoff/form', $data);
    }

    public function edit($id)
    {
        if (!staff_can('create', 'handoff') && !is_admin()) access_denied('handoff');
        $id = (int)$id;
        $row = $this->handoff_model->byId($id);
        if (!$row) {
            show_404();
        }

        if ($this->input->post()) {
            $this->handoff_model->update($id, $this->input->post());
            if (isset($_FILES['handoff_file']) && !empty($_FILES['handoff_file']['name'])) {
                $this->remove_existing_assets($row);
                $this->save_file($id);
            }
            set_alert('success', 'Handoff updated.');
            redirect(admin_url('handoff'));
        }

        $data['title'] = 'Edit Handoff';
        $data['clients'] = $this->db->select('userid,company')->from(db_prefix() . 'clients')->where('active',1)->order_by('company','ASC')->get()->result_array();
        $data['projects'] = $this->db->select('id,name,clientid')->from(db_prefix() . 'projects')->order_by('id','DESC')->get()->result_array();
        $data['contracts'] = $this->db->select('id,subject,client,project_id')->from(db_prefix() . 'contracts')->order_by('id','DESC')->get()->result_array();
        $data['mode'] = 'edit';
        $data['row'] = $row;
        $this->load->view('handoff/form', $data);
    }

    public function send($id)
    {
        if (!staff_can('create', 'handoff') && !is_admin()) access_denied('handoff');
        $res = $this->handoff_model->send((int)$id);
        set_alert($res['ok'] ? 'success' : 'warning', $res['msg']);
        redirect(admin_url('handoff'));
    }

    public function download($id)
    {
        if (!staff_can('view', 'handoff') && !is_admin()) access_denied('handoff');
        $row = $this->handoff_model->byId((int)$id);
        if (!$row || empty($row['file_path'])) show_404();
        $abs = FCPATH . ltrim($row['file_path'], '/');
        if (!file_exists($abs)) show_404();
        header('Content-Type: ' . ($row['mime_type'] ?: 'application/octet-stream'));
        header('Content-Disposition: attachment; filename="' . basename($row['file_name']) . '"');
        readfile($abs);
        exit;
    }

    public function delete($id)
    {
        if (!staff_can('create', 'handoff') && !is_admin()) {
            access_denied('handoff');
        }

        $row = $this->handoff_model->byId((int)$id);
        if (!$row) {
            set_alert('warning', 'Handoff not found.');
            redirect(admin_url('handoff'));
        }

        $this->remove_existing_assets($row);

        $this->db->where('handoff_id', (int)$id)->delete(db_prefix() . 'handoff_signoffs');
        $this->db->where('id', (int)$id)->delete(db_prefix() . 'handoffs');

        set_alert('success', 'Handoff deleted.');
        redirect(admin_url('handoff'));
    }

    private function save_file($id)
    {
        $file = $_FILES['handoff_file'];
        $dir = module_dir_path(HANDOFF_MODULE, 'uploads/handoffs');
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        $safe = preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['name']);
        $dest = $dir . '/' . time() . '_' . $safe;
        if (move_uploaded_file($file['tmp_name'], $dest)) {
            $rel = 'modules/' . HANDOFF_MODULE . '/uploads/handoffs/' . basename($dest);
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $this->handoff_model->updateFileMeta($id, [
                'file_name' => $file['name'],
                'file_path' => $rel,
                'file_size' => filesize($dest),
                'mime_type' => $file['type'] ?? 'application/octet-stream',
            ]);
            if ($ext === 'zip') {
                $this->extract_zip_package($id, $dest);
            }
        }
    }

    private function extract_zip_package($id, $zipPath)
    {
        if (!class_exists('ZipArchive')) {
            return;
        }
        $extractRoot = module_dir_path(HANDOFF_MODULE, 'uploads/handoffs/extracted');
        if (!is_dir($extractRoot)) @mkdir($extractRoot, 0755, true);
        $folder = 'handoff_' . (int)$id . '_' . time();
        $target = rtrim($extractRoot, '/\\') . '/' . $folder;
        if (!is_dir($target)) @mkdir($target, 0755, true);

        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            return;
        }
        $zip->extractTo($target);
        $zip->close();

        $entry = $this->find_html_entry($target);
        if (!$entry) {
            return;
        }

        $renderRel = 'modules/' . HANDOFF_MODULE . '/uploads/handoffs/extracted/' . $folder . '/' . ltrim(str_replace('\\', '/', substr($entry, strlen($target))), '/');
        $dirRel = 'modules/' . HANDOFF_MODULE . '/uploads/handoffs/extracted/' . $folder;
        $this->handoff_model->updatePackageMeta((int)$id, [
            'render_file_path' => $renderRel,
            'extracted_dir' => $dirRel,
        ]);
    }

    private function find_html_entry($root)
    {
        $candidates = [];
        $iter = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS)
        );
        foreach ($iter as $f) {
            if (!$f->isFile()) {
                continue;
            }
            $ext = strtolower(pathinfo($f->getFilename(), PATHINFO_EXTENSION));
            if (!in_array($ext, ['html', 'htm'], true)) {
                continue;
            }
            $name = strtolower($f->getFilename());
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

    private function remove_existing_assets(array $row)
    {
        if (!empty($row['file_path'])) {
            $abs = FCPATH . ltrim($row['file_path'], '/');
            if (is_file($abs)) {
                @unlink($abs);
            }
        }

        if (!empty($row['extracted_dir'])) {
            $dir = FCPATH . ltrim($row['extracted_dir'], '/');
            if (is_dir($dir)) {
                $this->delete_dir_recursive($dir);
            }
        }
    }
}
