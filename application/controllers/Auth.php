<?php
Class Auth extends CI_Controller {
    function index() {
        $this->load->view('auth/login');
    }
    
    function cheklogin() {
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        
        $user = $this->db->get_where('tbl_user', array('email' => $email))->row_array();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $this->session->set_userdata($user);
                echo '1';
            } else {
                echo '0';
            }
        } else {
            echo '0';
        }
    }
    
    function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
?>
