<?php
class Blokir extends CI_Controller{
    
    
    function index(){
        $this->template->load('template','auth/blokir_akses');
    }
}