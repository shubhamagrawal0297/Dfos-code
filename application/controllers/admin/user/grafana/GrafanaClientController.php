<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
//@bhavesh@29092026#grafanaclient
class GrafanaClientController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $session = $this->session->userdata("is_user_logged_in");
        $role = is_array($session) ? (int) ($session['USER_ROLE'] ?? 0) : 0;
        if ($role !== 1) {
            redirect('login', 'refresh');
            exit;
        }
    }

    public function index()
    {
        $editId = (int) $this->input->get('id');
        $data['clients'] = $this->clientRows();
        $data['edit_client'] = null;
        $data['edit_client_id_mask'] = '';
        $data['edit_client_secret_mask'] = '';
        if ($editId > 0) {
            $data['edit_client'] = $this->Sitefunction->fetchDataSingleRow('grafana_clients', array('id' => $editId));
            if ($data['edit_client']) {
                $data['edit_client_id_mask'] = $this->maskValue($data['edit_client']->client_id);
                $data['edit_client_secret_mask'] = $this->maskValue($data['edit_client']->client_secret);
            }
        }
        $this->load->view('grafana/client_list', $data);
    }

    public function store()
    {
        $id = (int) $this->input->post('id');
        $url = $this->cleanUrl($this->input->post('redirect_uri'));
        if ($url === '') {
            $this->session->set_flashdata('error', 'Enter a valid Grafana URL using http or https, up to 150 characters.');
            redirect('admin/grafana/clients');
            return;
        }
        if ($this->urlExists($url, $id)) {
            $this->session->set_flashdata('error', 'This Grafana URL is already saved.');
            redirect('admin/grafana/clients' . ($id > 0 ? '?id=' . $id : ''));
            return;
        }

        if ($id > 0) {
            $this->updateClient($id, $url);
            return;
        }
        $this->createClient($url);
    }

    private function createClient($url)
    {
        $this->Sitefunction->insertData('grafana_clients', array(
            'client_id' => $this->newClientId(),
            'client_secret' => $this->newSecret(),
            'redirect_uri' => $url
        ));
        $this->session->set_flashdata('success', 'Grafana client created. Copy the client id and secret into that Grafana.');
        redirect('admin/grafana/clients');
    }

    private function updateClient($id, $url)
    {
        $existing = $this->Sitefunction->fetchDataSingleRow('grafana_clients', array('id' => $id));
        if (!$existing) {
            $this->session->set_flashdata('error', 'Grafana client was not found.');
            redirect('admin/grafana/clients');
            return;
        }

        $update = array('redirect_uri' => $url);
        $regenerate = (string) $this->input->post('regenerate_secret') === '1';
        if ($regenerate) {
            $update['client_secret'] = $this->newSecret();
        }
        $this->Sitefunction->updateData('grafana_clients', 'id', $id, $update);

        $message = $regenerate
            ? 'Grafana URL updated and a new secret was generated. Copy the new secret into Grafana.'
            : 'Grafana URL updated.';
        $this->session->set_flashdata('success', $message);
        redirect('admin/grafana/clients?id=' . $id);
    }

    private function clientRows()
    {
        $rows = $this->db->order_by('id', 'DESC')->get('grafana_clients')->result();
        $clients = array();
        foreach ($rows as $row) {
            $clients[] = array(
                'id' => (int) $row->id,
                'redirect_uri' => (string) $row->redirect_uri,
                'client_id' => (string) $row->client_id,
                'client_secret' => (string) $row->client_secret,
                'client_id_mask' => $this->maskValue($row->client_id),
                'client_secret_mask' => $this->maskValue($row->client_secret)
            );
        }
        return $clients;
    }

    private function urlExists($url, $ignoreId)
    {
        $existing = $this->Sitefunction->fetchDataSingleRow('grafana_clients', array('redirect_uri' => $url));
        if (!$existing) {
            return false;
        }
        return (int) $existing->id !== $ignoreId;
    }

    private function cleanUrl($url)
    {
        $url = trim((string) $url);
        if ($url === '' || strlen($url) > 150) {
            return '';
        }
        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return '';
        }
        $parts = parse_url($url);
        $scheme = isset($parts['scheme']) ? strtolower($parts['scheme']) : '';
        if (($scheme !== 'http' && $scheme !== 'https') || empty($parts['host'])) {
            return '';
        }
        return $url;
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
