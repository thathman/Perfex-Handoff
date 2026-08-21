<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Handoff_signed_sender_notice extends App_mail_template
{
    protected $for = 'staff';
    protected $staff;
    protected $dataArr;
    public $slug = 'handoff-signed-sender-notice';
    public $rel_type = 'staff';

    public function __construct($staff, $dataArr)
    {
        parent::__construct();
        $this->staff = $staff;
        $this->dataArr = $dataArr;
    }

    public function build()
    {
        $this->to($this->staff->email)
            ->set_rel_id($this->staff->staffid)
            ->set_merge_fields([
                '{handoff_title}'        => (string) $this->dataArr['title'],
                '{handoff_signer_email}' => (string) $this->dataArr['signer_email'],
                '{handoff_signed_at}'    => (string) $this->dataArr['signed_at'],
                '{handoff_reference}'    => (string) $this->dataArr['reference'],
                '{handoff_admin_url}'    => (string) $this->dataArr['admin_url'],
            ]);
    }
}
