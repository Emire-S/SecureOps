
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Security_Reports extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library('form_validation');
        $this->load->model('Security_reports_model', 'reports_model');

        // Admin giriş kontrolü
        if (!$this->session->userdata('adminsession')) {
            redirect('adminlogin');
        }
    }

    // Raporları listele
    public function index()
    {
        $data['Security_Reports'] =
            $this->reports_model->get_all_reports();

        $this->load->view('admin/includes/header');
        $this->load->view('admin/Security_Reports', $data);
        $this->load->view('admin/includes/footer');
    }

    // Rapor detaylarını göster
    public function view($id)
    {
        $data['report'] = $this->reports_model->get_report($id);

        if (!$data['report']) {
            show_404();
        }

        $this->load->view('admin/includes/header');
        $this->load->view('admin/view_report', $data);
        $this->load->view('admin/includes/footer');
    }

    // Raporun bütün bilgilerini düzenle
    public function edit($id)
    {
        $data['report'] = $this->reports_model->get_report($id);

        if (!$data['report']) {
            show_404();
        }

        $allowed_statuses = array(
            'pending',
            'under review',
            'resolved',
            'rejected'
        );

        if ($this->input->method(TRUE) == 'POST') {

            // Form doğrulamaları
            $this->form_validation->set_rules(
                'report_title',
                'Report Title',
                'required|trim'
            );

            $this->form_validation->set_rules(
                'threat_type',
                'Threat Type',
                'required|trim'
            );

            $this->form_validation->set_rules(
                'severity',
                'Severity',
                'required|trim'
            );

            $this->form_validation->set_rules(
                'description',
                'Description',
                'required|trim'
            );

            $this->form_validation->set_rules(
                'status',
                'Report Status',
                'required'
            );

            if ($this->form_validation->run() == FALSE) {

                $this->load->view('admin/includes/header');
                $this->load->view('admin/edit_report', $data);
                $this->load->view('admin/includes/footer');
                return;
            }

            $status = $this->input->post('status', TRUE);

            // Geçerli durum kontrolü
            if (!in_array($status, $allowed_statuses, TRUE)) {

                $this->session->set_flashdata(
                    'error',
                    'Invalid report status.'
                );

                redirect('security_reports/edit/'.$id);
                return;
            }

            // Güncellenecek bilgiler
            $update_data = array(
                'report_title' => $this->input->post('report_title', TRUE),
                'threat_type'  => $this->input->post('threat_type', TRUE),
                'severity'     => $this->input->post('severity', TRUE),
                'description'  => $this->input->post('description', TRUE),
                'status'       => $status
            );

            // Veritabanını güncelle
            if ($this->reports_model->update_report($id, $update_data)) {

                $this->session->set_flashdata(
                    'success',
                    'Security report updated successfully.'
                );

                redirect('security_reports');
                return;

            } else {

                $this->session->set_flashdata(
                    'error',
                    'Report could not be updated.'
                );
            }
        }

        $this->load->view('admin/includes/header');
        $this->load->view('admin/edit_report', $data);
        $this->load->view('admin/includes/footer');
    }
}
