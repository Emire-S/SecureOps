<?php
/**
 * @property CI_Input $input
 * @property CI_Model $CM
 */
class Adminlogin extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('CM');
    }
    public function index(){
        if($this->session->userdata('adminsession')) {
           redirect(base_url('admin'));
        return false;
            
        }
        $this->load->view('admin-login');
    }
    public function login(){
        $data = $this->input->post();
        $resp = $this->CM->select_data('secureops_admin','*',$data);
        if(count($resp)>0) {
            $this->session->set_userdata('adminsession',$resp[0]);
            echo json_encode(array('status'=>'true','message'=>'success'));
        } else {
            echo json_encode(array('status'=>'false','message'=>'Invalid username or password'));
        }
    }
}
?>