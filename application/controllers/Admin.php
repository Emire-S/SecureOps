
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('adminsession')) {
            redirect(base_url('adminlogin'));
            return;
        }
    }

    // Admin Dashboard
   
public function index()
{
    // Security Reports istatistikleri
    $this->db->from('security_reports');
    $data['total_reports'] = $this->db->count_all_results();

    $this->db->where('status', 'pending');
    $this->db->from('security_reports');
    $data['pending_reports'] = $this->db->count_all_results();

    $this->db->where_in('severity', array('High', 'Critical'));
    $this->db->from('security_reports');
    $data['critical_threats'] = $this->db->count_all_results();

    $this->db->where('status', 'resolved');
    $this->db->from('security_reports');
    $data['resolved_reports'] = $this->db->count_all_results();

    // Threat Locations sayısı
    $data['total_locations'] = $this->db
        ->count_all('threat_locations');

    // Security Tools sayısı
    $data['total_tools'] = $this->db
        ->count_all('Security_Tools');

    // Son 5 rapor
    $data['recent_reports'] = $this->db
        ->order_by('date', 'DESC')
        ->limit(5)
        ->get('security_reports')
        ->result();

    // Dashboard sayfası
    $this->load->view('admin/includes/header');
    $this->load->view('admin/dashboard', $data);
    $this->load->view('admin/includes/footer');
}


    // Manage Threat Locations
    public function threat_locations($type = '')
    {
        if ($this->input->method() == 'post') {

            if ($type == 'insert') {
                $data = $this->input->post();

                $resp = $this->CM->insert_data("threat_locations", $data);

                if ($resp) {
                    echo json_encode(array(
                        "status" => "true",
                        "message" => "Success",
                        "reload" => base_url("admin/threat_locations")
                    ));
                } else {
                    echo json_encode(array(
                        "status" => "false",
                        "message" => "Please Try Again"
                    ));
                }
            } else {
                echo json_encode(array(
                    "status" => "false",
                    "message" => "Invalid request"
                ));
            }

            return;
        }

        $data['threat_locations'] = $this->db
            ->get('threat_locations')
            ->result();

        $this->load->view('admin/includes/header');
        $this->load->view('admin/threat_locations', $data);
        $this->load->view('admin/includes/footer');
    }

    // Delete Threat Location
    public function delete_threat_location($id = '')
    {
        if (empty($id) || !is_numeric($id)) {
            redirect(base_url('admin/threat_locations'));
            return;
        }

        $this->db->where('id', $id);
        $this->db->delete('threat_locations');

        redirect(base_url('admin/threat_locations'));
    }

    // Edit Threat Location
    public function edit_location($id = '')
    {
        if (empty($id) || !is_numeric($id)) {
            redirect(base_url('admin/threat_locations'));
            return;
        }

        $this->db->where('id', $id);
        $query = $this->db->get('threat_locations');

        if ($query->num_rows() == 0) {
            show_404();
            return;
        }

        if ($this->input->method() == 'post') {
            $data = array(
                'name' => $this->input->post('name', TRUE),
                'country_code' => $this->input->post('country_code', TRUE),
                'status' => $this->input->post('status')
            );

            $this->db->where('id', $id);
            $this->db->update('threat_locations', $data);

            redirect(base_url('admin/threat_locations'));
            return;
        }

        $data['location'] = $query->row();

        $this->load->view('admin/includes/header');
        $this->load->view('admin/edit_location', $data);
        $this->load->view('admin/includes/footer');
    }

    // Manage Security Tools
    public function Security_Tools($type = '')
    {
        if ($this->input->method() == 'post') {

            if ($type == 'insert') {

                $data = array(
                    'tool_name' => $this->input->post('tool_name', TRUE),
                    'category' => $this->input->post('category', TRUE),
                    'description' => $this->input->post('description', TRUE),
                    'status' => $this->input->post('status')
                );

                $resp = $this->CM->insert_data("Security_Tools", $data);

                if ($resp) {
                    echo json_encode(array(
                        "status" => "true",
                        "message" => "Security Tool Successfully Added",
                        "reload" => base_url("admin/Security_Tools")
                    ));
                } else {
                    echo json_encode(array(
                        "status" => "false",
                        "message" => "Please Try Again"
                    ));
                }

            } else {
                echo json_encode(array(
                    "status" => "false",
                    "message" => "Invalid Request"
                ));
            }

            return;
        }

        $data['security_tools'] = $this->db
            ->get('Security_Tools')
            ->result();

        $this->load->view('admin/includes/header');
        $this->load->view('admin/Security_Tools', $data);
        $this->load->view('admin/includes/footer');
    }

    // Delete Security Tool
    public function delete_security_tool($id = '')
    {
        if (empty($id) || !is_numeric($id)) {
            redirect(base_url('admin/Security_Tools'));
            return;
        }

        $this->db->where('id', $id);
        $this->db->delete('Security_Tools');

        redirect(base_url('admin/Security_Tools'));
    }

    // Edit Security Tool
    public function edit_security_tool($id = '')
    {
        if (empty($id) || !is_numeric($id)) {
            redirect(base_url('admin/Security_Tools'));
            return;
        }

        $this->db->where('id', $id);
        $query = $this->db->get('Security_Tools');

        if ($query->num_rows() == 0) {
            show_404();
            return;
        }

        if ($this->input->method() == 'post') {

            $data = array(
                'tool_name' => $this->input->post('tool_name', TRUE),
                'category' => $this->input->post('category', TRUE),
                'description' => $this->input->post('description', TRUE),
                'status' => $this->input->post('status')
            );

            $this->db->where('id', $id);
            $this->db->update('Security_Tools', $data);

            redirect(base_url('admin/Security_Tools'));
            return;
        }

        $data['tool'] = $query->row();

        $this->load->view('admin/includes/header');
        $this->load->view('admin/edit_security_tool', $data);
        $this->load->view('admin/includes/footer');
    }
    

    // Manage Security Reports
    public function Security_Reports()
    {
        $this->load->model('Security_reports_model', 'reports_model');

        $data['Security_Reports'] = $this->reports_model->get_all_reports();

        $this->load->view('admin/includes/header');
        $this->load->view('admin/Security_Reports', $data);
        $this->load->view('admin/includes/footer');
    }

    // View Security Report
    public function view_report($id)
    {
        $this->load->model('Security_reports_model', 'reports_model');

        $data['report'] = $this->reports_model->get_report($id);

        if (!$data['report']) {
            show_404();
            return;
        }

        $this->load->view('admin/includes/header');
        $this->load->view('admin/view_report', $data);
        $this->load->view('admin/includes/footer');
    }

    // Edit Security Report
    public function edit_report($id)
    {
        $this->load->model('Security_reports_model', 'reports_model');

        $data['report'] = $this->reports_model->get_report($id);

        if (!$data['report']) {
            show_404();
            return;
        }

        if ($this->input->method(TRUE) == 'POST') {

            $status = $this->input->post('status', TRUE);

            $allowed_statuses = array(
                'pending',
                'under review',
                'resolved',
                'rejected'
            );

            if (!in_array($status, $allowed_statuses, TRUE)) {
                show_error('Invalid report status.');
                return;
            }

            if ($this->reports_model->update_status($id, $status)) {

                $this->session->set_flashdata(
                    'success',
                    'Report status updated successfully.'
                );

                redirect('admin/Security_Reports');

            } else {

                $this->session->set_flashdata(
                    'error',
                    'Report status could not be updated.'
                );

                redirect('admin/edit_report/'.$id);
            }

            return;
        }

        $this->load->view('admin/includes/header');
        $this->load->view('admin/edit_report', $data);
        $this->load->view('admin/includes/footer');
    }

}


?>
