<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Handoff_model extends App_Model
{
    private $table;

    public function __construct()
    {
        parent::__construct();
        $this->table = db_prefix() . 'handoffs';
    }

    public function all()
    {
        return $this->db->select('h.*,c.company,p.name as project_name,ct.subject as contract_subject')
            ->from($this->table . ' h')
            ->join(db_prefix() . 'clients c', 'c.userid=h.client_id', 'left')
            ->join(db_prefix() . 'projects p', 'p.id=h.project_id', 'left')
            ->join(db_prefix() . 'contracts ct', 'ct.id=h.contract_id', 'left')
            ->order_by('h.id', 'DESC')->get()->result_array();
    }

    public function byId($id)
    {
        return $this->db->where('id', (int)$id)->get($this->table)->row_array();
    }

    public function byIdForClientProject($id, $clientId, $projectId)
    {
        return $this->db->where('id', (int) $id)
            ->where('client_id', (int) $clientId)
            ->where('project_id', (int) $projectId)
            ->get($this->table)
            ->row_array();
    }

    public function create(array $data)
    {
        $payload = [
            'client_id' => (int)$data['client_id'],
            'project_id' => !empty($data['project_id']) ? (int)$data['project_id'] : null,
            'contract_id' => !empty($data['contract_id']) ? (int)$data['contract_id'] : null,
            'title' => trim((string)$data['title']),
            'description' => (string)($data['description'] ?? ''),
            'status' => 'draft',
            'created_at' => date('Y-m-d H:i:s'),
        ];
        $this->db->insert($this->table, $payload);
        return (int)$this->db->insert_id();
    }

    public function update($id, array $data)
    {
        $payload = [
            'client_id' => (int)$data['client_id'],
            'project_id' => !empty($data['project_id']) ? (int)$data['project_id'] : null,
            'contract_id' => !empty($data['contract_id']) ? (int)$data['contract_id'] : null,
            'title' => trim((string)$data['title']),
            'description' => (string)($data['description'] ?? ''),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $this->db->where('id', (int)$id)->update($this->table, $payload);
        return $this->db->affected_rows() >= 0;
    }

    public function updateFileMeta($id, array $meta)
    {
        $this->db->where('id', (int)$id)->update($this->table, [
            'file_name' => $meta['file_name'] ?? null,
            'file_path' => $meta['file_path'] ?? null,
            'file_size' => $meta['file_size'] ?? null,
            'mime_type' => $meta['mime_type'] ?? null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function send($id)
    {
        $row = $this->byId($id);
        if (!$row) return ['ok' => false, 'msg' => 'Handoff not found'];

        $contact = $this->db->where('userid', (int)$row['client_id'])->where('active', 1)
            ->order_by('is_primary', 'DESC')->order_by('id', 'ASC')->get(db_prefix() . 'contacts')->row();
        if (!$contact || empty($contact->email)) {
            return ['ok' => false, 'msg' => 'No active contact email found'];
        }

        $staffId = get_staff_user_id();
        $staff = $this->db->select('firstname,lastname')->where('staffid', (int)$staffId)->get(db_prefix() . 'staff')->row();
        $deliveredBy = trim((string)(($staff->firstname ?? '') . ' ' . ($staff->lastname ?? '')));
        if ($deliveredBy === '') {
            $deliveredBy = 'Admin';
        }
        $client = $this->db->select('company')->where('userid', (int)$row['client_id'])->get(db_prefix() . 'clients')->row();
        $acceptedDisplay = trim((string)($client->company ?? ''));
        if ($acceptedDisplay === '') {
            $acceptedDisplay = trim((string)(($contact->firstname ?? '') . ' ' . ($contact->lastname ?? '')));
        }
        if ($acceptedDisplay === '') {
            $acceptedDisplay = 'Client';
        }
        $signatureImage = (string)get_option('signature_image');
        $deliveredSignature = $signatureImage !== '' ? 'uploads/company/' . ltrim($signatureImage, '/') : null;

        $token = 'ho_' . bin2hex(random_bytes(24));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+7 days'));
        $this->db->where('id', (int)$id)->update($this->table, [
            'token_hash' => hash('sha256', $token),
            'expires_at' => $expiresAt,
            'sent_to_contact_id' => (int)$contact->id,
            'sent_to_email' => $contact->email,
            'sent_at' => date('Y-m-d H:i:s'),
            'sent_by' => $staffId,
            'delivered_by_name' => $deliveredBy,
            'delivered_signature_path' => $deliveredSignature,
            'accepted_display_name' => $acceptedDisplay,
            'accepted_date' => null,
            'status' => 'sent',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $sent = send_mail_template('handoff_signoff_request', HANDOFF_MODULE, $contact, [
            'title' => $row['title'],
            'url' => site_url('handoff/handoff_sign/sign?token=' . urlencode($token)),
            'expires_at' => $expiresAt,
        ]);

        return ['ok' => (bool)$sent, 'msg' => $sent ? 'Handoff sent.' : 'Handoff saved but email failed.'];
    }

    public function byToken($token)
    {
        return $this->db->where('token_hash', hash('sha256', (string)$token))->get($this->table)->row_array();
    }

    public function sign(array $handoff, array $data)
    {
        $signerName = trim((string)($data['signer_name'] ?? ''));
        if ($signerName === '') {
            $signerName = trim((string)($handoff['accepted_display_name'] ?? ''));
        }
        if ($signerName === '') {
            $signerName = 'Client Signer';
        }
        $signerEmail = trim((string)($data['signer_email'] ?? ''));
        if ($signerEmail === '') {
            $signerEmail = (string)($handoff['sent_to_email'] ?? 'unknown@local');
        }

        $sigPath = null;
        if (!empty($data['signature_data']) && strpos($data['signature_data'], 'data:image/png;base64,') === 0) {
            $raw = base64_decode(substr($data['signature_data'], strlen('data:image/png;base64,')));
            if ($raw !== false) {
                $dir = module_dir_path(HANDOFF_MODULE, 'uploads/signatures');
                if (!is_dir($dir)) @mkdir($dir, 0755, true);
                $file = 'handoff-' . (int)$handoff['id'] . '-' . time() . '.png';
                file_put_contents($dir . '/' . $file, $raw);
                $sigPath = 'modules/' . HANDOFF_MODULE . '/uploads/signatures/' . $file;
            }
        }

        $signedAt = date('Y-m-d H:i:s');

        $this->db->insert(db_prefix() . 'handoff_signoffs', [
            'handoff_id' => (int)$handoff['id'],
            'signer_name' => $signerName,
            'signer_email' => $signerEmail,
            'signature_path' => $sigPath,
            'notes' => (string)($data['notes'] ?? ''),
            'ip_address' => $this->input->ip_address(),
            'user_agent' => substr((string)$this->input->user_agent(), 0, 255),
            'signed_at' => $signedAt,
        ]);

        $this->db->where('id', (int)$handoff['id'])->update($this->table, [
            'status' => 'signed',
            'accepted_date' => $signedAt,
            'signed_at' => $signedAt,
            'updated_at' => $signedAt,
        ]);

        $note = 'Handoff signed: #' . (int)$handoff['id'] . ' - ' . $handoff['title'] . ' by ' . $signerName . ' (' . $signerEmail . ')';
        if (!empty($handoff['project_id'])) {
            $this->addNote((int)$handoff['project_id'], 'project', $note);
        }
        if (!empty($handoff['contract_id'])) {
            $this->addNote((int)$handoff['contract_id'], 'contract', $note);
        }

        $this->sendSignedNotifications($handoff, $signerEmail, $signedAt);
    }

    public function updatePackageMeta($id, array $meta)
    {
        $payload = [
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        if (array_key_exists('render_file_path', $meta)) {
            $payload['render_file_path'] = $meta['render_file_path'];
        }
        if (array_key_exists('extracted_dir', $meta)) {
            $payload['extracted_dir'] = $meta['extracted_dir'];
        }
        $this->db->where('id', (int)$id)->update($this->table, $payload);
    }

    private function addNote($relId, $relType, $description)
    {
        $this->db->insert(db_prefix() . 'notes', [
            'rel_id' => (int)$relId,
            'rel_type' => (string)$relType,
            'description' => (string)$description,
            'date_contacted' => null,
            'addedfrom' => 0,
            'dateadded' => date('Y-m-d H:i:s'),
        ]);
    }

    private function sendSignedNotifications(array $handoff, $signerEmail, $signedAt)
    {
        $reference = [];
        if (!empty($handoff['project_id'])) {
            $reference[] = 'Project #' . (int) $handoff['project_id'];
        }
        if (!empty($handoff['contract_id'])) {
            $reference[] = 'Contract #' . (int) $handoff['contract_id'];
        }
        if (empty($reference)) {
            $reference[] = 'Client #' . (int) $handoff['client_id'];
        }

        $payload = [
            'title'       => $handoff['title'],
            'signer_email'=> $signerEmail,
            'signed_at'   => _dt($signedAt),
            'reference'   => implode(' | ', $reference),
            'admin_url'   => admin_url('handoff'),
        ];

        if (!empty($handoff['sent_by'])) {
            $staff = $this->db->select('staffid,email')->where('staffid', (int) $handoff['sent_by'])->get(db_prefix() . 'staff')->row();
            if ($staff && !empty($staff->email)) {
                send_mail_template('handoff_signed_sender_notice', HANDOFF_MODULE, $staff, $payload);
            }
        }

        if (!empty($handoff['sent_to_contact_id'])) {
            $contact = $this->db->where('id', (int) $handoff['sent_to_contact_id'])->get(db_prefix() . 'contacts')->row();
            if ($contact && !empty($contact->email)) {
                send_mail_template('handoff_signed_client_receipt', HANDOFF_MODULE, $contact, $payload);
            }
        }
    }
}
