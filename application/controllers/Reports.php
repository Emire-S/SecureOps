
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Security_reports_model', 'reports_model');
        $this->load->library('form_validation');
    }

    // Rapor gönderme sayfası
    public function index()
    {
        $this->load->view('report_form');
    }

    // Raporu veritabanına kaydet
    public function submit()
    {
        $this->form_validation->set_rules(
            'reported_by',
            'Name',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'reporter_email',
            'Email',
            'required|trim|valid_email'
        );

        $this->form_validation->set_rules(
            'report_title',
            'Report Title',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'threat_type',
            'Threat Type',
            'required'
        );

        $this->form_validation->set_rules(
            'severity',
            'Severity',
            'required'
        );

        $this->form_validation->set_rules(
            'description',
            'Description',
            'required|trim'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('report_form');
            return;
        }

        $data = array(
            'reported_by'   => $this->input->post('reported_by', TRUE),
            'reporter_email'=> $this->input->post('reporter_email', TRUE),
            'report_title'  => $this->input->post('report_title', TRUE),
            'threat_type'   => $this->input->post('threat_type', TRUE),
            'severity'      => $this->input->post('severity', TRUE),
            'description'   => $this->input->post('description', TRUE),
            'status'        => 'pending'
        );

        if ($this->reports_model->insert_report($data)) {

            $this->session->set_flashdata(
                'success',
                'Your security report has been submitted successfully.'
            );

            redirect('reports');
        } else {

            $this->session->set_flashdata(
                'error',
                'Report could not be submitted. Please try again.'
            );

            redirect('reports');
        }
    }
}
