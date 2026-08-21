<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Handoff_signoff_request extends App_mail_template
{
    protected $for = 'customer';
    protected $contact;
    protected $dataArr;
    public $slug = 'handoff-signoff-request';
    public $rel_type = 'contact';

    public function __construct($contact, $dataArr)
    {
        parent::__construct();
        $this->contact = $contact;
        $this->dataArr = $dataArr;
    }

    public function build()
    {
        $this->ci->load->library('merge_fields/client_merge_fields');
        $this->to($this->contact->email)
            ->set_rel_id($this->contact->id)
            ->set_merge_fields('client_merge_fields', $this->contact->userid, $this->contact->id)
            ->set_merge_fields([
                '{handoff_title}' => (string)$this->dataArr['title'],
                '{handoff_sign_url}' => (string)$this->dataArr['url'],
                '{handoff_expires_at}' => (string)$this->dataArr['expires_at'],
            ]);
    }
}