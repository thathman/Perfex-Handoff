<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Client extends ClientsController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('handoff/handoff_model', 'handoff_model');
    }

    public function view($projectId, $handoffId)
    {
        if (!is_client_logged_in() || !has_contact_permission('projects')) {
            set_alert('warning', _l('access_denied'));
            redirect(site_url());
        }

        $projectId = (int)$projectId;
        $handoffId = (int)$handoffId;
        $project = $this->projects_model->get($projectId, ['clientid' => get_client_user_id()]);
        if (!$project) {
            show_404();
        }

        $handoff = $this->handoff_model->byIdForClientProject($handoffId, get_client_user_id(), $projectId);
        if (!$handoff) {
            show_404();
        }

        $data['project'] = $project;
        $data['handoff'] = $handoff;
        $data['title']   = $handoff['title'];
        $this->data($data);
        $this->view('handoff_client_view');
        $this->layout();
    }
}
