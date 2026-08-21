<?php

defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: Handoff
Description: Project/contract handoff sender with client sign-off
Version: 1.0.0
Requires at least: 3.0.*
*/

define('HANDOFF_MODULE', 'handoff');

hooks()->add_action('admin_init', 'handoff_module_init_menu_items');
hooks()->add_action('admin_init', 'handoff_permissions');
hooks()->add_action('clients_init', 'handoff_sync_client_theme_templates');
hooks()->add_action('after_customers_area_project_overview_tab', 'handoff_client_project_tab');

register_activation_hook(HANDOFF_MODULE, 'handoff_module_activation_hook');
function handoff_module_activation_hook()
{
    require_once(__DIR__ . '/install.php');
}

function handoff_permissions()
{
    $capabilities = [];
    $capabilities['capabilities'] = [
        'view'   => _l('permission_view'),
        'create' => _l('permission_create'),
    ];
    register_staff_capabilities('handoff', $capabilities, 'Handoff');
}

function handoff_module_init_menu_items()
{
    $CI = &get_instance();
    if (!staff_can('view', 'handoff') && !staff_can('create', 'handoff') && !is_admin()) {
        return;
    }
    $CI->app_menu->add_sidebar_menu_item('handoff', [
        'name'     => 'Handoffs',
        'href'     => admin_url('handoff'),
        'position' => 36,
        'icon'     => 'fa fa-file-signature',
    ]);
}

function handoff_sync_client_theme_templates()
{
    $theme = active_clients_theme();
    $projectsDir = APPPATH . 'views/themes/' . $theme . '/template_parts/projects/';
    $projectTarget = $projectsDir . 'project_handoffs.php';
    $projectSource = module_dir_path(HANDOFF_MODULE, 'views/client_project_handoffs.php');
    $viewsDir = APPPATH . 'views/themes/' . $theme . '/views/';
    $viewTarget = $viewsDir . 'handoff_client_view.php';
    $viewSource = module_dir_path(HANDOFF_MODULE, 'views/client_handoff.php');

    if (!is_dir($projectsDir)) {
        @mkdir($projectsDir, 0755, true);
    }
    if (!is_dir($viewsDir)) {
        @mkdir($viewsDir, 0755, true);
    }

    if (!file_exists($projectTarget) || md5_file($projectTarget) !== md5_file($projectSource)) {
        @copy($projectSource, $projectTarget);
    }
    if (!file_exists($viewTarget) || md5_file($viewTarget) !== md5_file($viewSource)) {
        @copy($viewSource, $viewTarget);
    }
}

function handoff_client_project_tab($project)
{
    $CI = &get_instance();
    $count = $CI->db->where('project_id', (int)$project->id)->count_all_results(db_prefix() . 'handoffs');
    if ($count < 1) {
        return;
    }
    echo '<li role="presentation" class="project_tab_handoffs">';
    echo '<a data-group="project_handoffs" href="' . site_url('clients/project/' . $project->id . '?group=project_handoffs') . '" role="tab">';
    echo '<i class="fa fa-file-signature menu-icon" aria-hidden="true"></i> Handoffs</a>';
    echo '</li>';
}
