<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
//@bhavesh@29092026#grafanaclient
class GrafanaClientController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $session = $this->session->userdata("is_user_logged_in");
        $session = is_array($session) ? $session : array();
        $role = (int) ($session['USER_ROLE'] ?? 0);
        if (!isset($session['USER_ID'])) {
            redirect('login');
            exit;
        }
        //@Nilesh@27112026## - A refresh redirect to login is an empty HTTP 200. Send a signed-in non-super-admin to the dashboard.
        if ($role !== 1) {
            $this->UrlAccessModel->allowAccessForSuperAdmin(array(1));
        }
    }

    public function index()
    {
        $data['clients'] = $this->clientRows();
        $data['can_create'] = count($data['clients']) === 0;
        $this->load->view('grafana/client_list', $data);
    }

    public function store()
    {
        $name = $this->cleanName($this->input->post('client_name'));
        if ($name === '') {
            $this->session->set_flashdata('error', 'Enter a name up to 150 characters.');
            redirect('admin/grafana/clients');
            return;
        }
        $this->createClient($name);
    }

    private function createClient($name)
    {
        if ($this->clientCount() > 0) {
            $this->session->set_flashdata('error', 'Only one Grafana client can be created.');
            redirect('admin/grafana/clients');
            return;
        }

        $this->Sitefunction->insertData('grafana_clients', array(
            'client_name' => $name,
            'client_id' => $this->newClientId(),
            'client_secret' => $this->newSecret()
        ));
        $this->session->set_flashdata('success', 'Grafana client created. Use View to copy the client id and secret into Grafana.');
        redirect('admin/grafana/clients');
    }

    private function clientRows()
    {
        $rows = $this->db->order_by('id', 'DESC')->get('grafana_clients')->result();
        $clients = array();
        foreach ($rows as $row) {
            $clients[] = array(
                'client_name' => $this->displayName($row),
                'client_id' => (string) $row->client_id,
                'client_secret' => (string) $row->client_secret,
                'client_id_mask' => $this->maskValue($row->client_id),
                'client_secret_mask' => $this->maskValue($row->client_secret)
            );
        }
        return $clients;
    }

    private function displayName($row)
    {
        $name = trim((string) ($row->client_name ?? ''));
        if ($name !== '') {
            return $name;
        }
        $url = trim((string) ($row->redirect_uri ?? ''));
        if ($url !== '') {
            return $url;
        }
        return 'Grafana client';
    }

    private function clientCount()
    {
        return (int) $this->db->count_all('grafana_clients');
    }

    private function cleanName($name)
    {
        $name = trim(strip_tags((string) $name));
        if ($name === '' || mb_strlen($name, 'UTF-8') > 150) {
            return '';
        }
        return $name;
    }

    private function newClientId()
    {
        return 'dfos' . bin2hex(random_bytes(8));
    }

    private function newSecret()
    {
        return bin2hex(random_bytes(24));
    }

    private function maskValue($value)
    {
        $value = (string) $value;
        $length = strlen($value);
        if ($length <= 8) {
            return str_repeat('•', $length);
        }
        return substr($value, 0, 4) . str_repeat('•', $length - 8) . substr($value, -4);
    }
}
