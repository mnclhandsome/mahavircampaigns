<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Page_car_leads extends MY_Controller 
{
	function __construct() 
	{
        parent::__construct();
        $this->load->model('admin/Model_common');
    }

	public function index()
	{
		$data['setting'] = $this->Model_common->get_setting_data();
		$data['car_leads'] = $this->Model_common->show_car_leads();

		$this->load->view('admin/view_header',$data);
		$this->load->view('admin/view_page_car_leads',$data);
		$this->load->view('admin/view_footer');
	}
}