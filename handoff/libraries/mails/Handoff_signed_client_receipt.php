<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Handoff_signed_client_receipt extends App_mail_template
{
    protected $for = 'customer';
    protected $contact;
    protected $dataArr;
    public $slug = 'handoff-signed-client-receipt';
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
                '{handoff_title}'     => (string) $this->dataArr['title'],
                '{handoff_signed_at}' => (string) $this->dataArr['signed_at'],
                '{handoff_reference}' => (string) $this->dataArr['reference'],
            ]);
    }
}
