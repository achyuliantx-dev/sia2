<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dashboard_model');
        $this->load->library('template');
    }

    public function index() {
        $data['total_penjualan_per_item'] = $this->Dashboard_model->getTotalPenjualanPerItem();
        $this->template->load('template', 'dashboard', $data);
    }

}
