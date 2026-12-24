<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Page extends MY_Controller {

	function __construct()
	{
        parent::__construct();
        $this->load->model('Model_common');
        $this->load->model('Model_portfolio');
        $this->load->model('Model_page');
    }

	public function index($slug = 'kodiaq')
	{
		if($slug == 'kodiaq') {
			$data['setting'] = $this->Model_common->all_setting();
			$data['page_about'] = $this->Model_common->all_page_about();
			$data['comment'] = $this->Model_common->all_comment();
			$data['social'] = $this->Model_common->all_social();
			$data['all_news'] = $this->Model_common->all_news();
	
			$data['portfolio_footer'] = $this->Model_portfolio->get_portfolio_data();
	
			$data['page_dynamic_detail'] = $this->Model_page->dynamic_page_by_slug($slug);
			$data['pdf_url'] = base_url().'public/uploads/file-61.pdf';

			$this->load->view('view_header',$data);
			$this->load->view('view_page_dynamic_kodiaq',$data);
			$this->load->view('view_footer',$data);
		}else if($slug == 'kushaq') {
			$data['pdf_url'] = base_url().'public/uploads/file-62.pdf';
			$data['setting'] = $this->Model_common->all_setting();
			$data['page_about'] = $this->Model_common->all_page_about();
			$data['comment'] = $this->Model_common->all_comment();
			$data['social'] = $this->Model_common->all_social();
			$data['all_news'] = $this->Model_common->all_news();
	
			$data['portfolio_footer'] = $this->Model_portfolio->get_portfolio_data();
	
			$data['page_dynamic_detail'] = $this->Model_page->dynamic_page_by_slug($slug);
	
			$this->load->view('view_header',$data);
			$this->load->view('view_page_dynamic_kushaq',$data);
			$this->load->view('view_footer',$data);
		}else if($slug == 'kylaq') {
			$data['pdf_url'] = base_url().'public/uploads/file-87.pdf';
			$data['setting'] = $this->Model_common->all_setting();
			$data['page_about'] = $this->Model_common->all_page_about();
			$data['comment'] = $this->Model_common->all_comment();
			$data['social'] = $this->Model_common->all_social();
			$data['all_news'] = $this->Model_common->all_news();
	
			$data['portfolio_footer'] = $this->Model_portfolio->get_portfolio_data();
	
			$data['page_dynamic_detail'] = $this->Model_page->dynamic_page_by_slug($slug);
	
			$this->load->view('view_header',$data);
			$this->load->view('view_page_dynamic_kylaq',$data);
			$this->load->view('view_footer',$data);
		}else if($slug == 'slavia') {
			$data['pdf_url'] = base_url().'public/uploads/file-86.pdf';
			$data['setting'] = $this->Model_common->all_setting();
			$data['page_about'] = $this->Model_common->all_page_about();
			$data['comment'] = $this->Model_common->all_comment();
			$data['social'] = $this->Model_common->all_social();
			$data['all_news'] = $this->Model_common->all_news();
	
			$data['portfolio_footer'] = $this->Model_portfolio->get_portfolio_data();
	
			$data['page_dynamic_detail'] = $this->Model_page->dynamic_page_by_slug($slug);
	
			$this->load->view('view_header',$data);
			$this->load->view('view_page_dynamic_slavia',$data);
			$this->load->view('view_footer',$data);
		}else if($slug == 'skoda-download-brochure') {
			$model = $this->input->get('model', true);
			if($model == 'kodiaq') {
				$data['bg'] = 'page-dynamic-banner-6.webp';
				$data['mobile_bg'] = 'file-33.webp';
				$data['heading'] = 'Kodiaq Brochure';
				$data['description'] = 'Meet the kind of luxury, that stays with you. In the way your seat offers a gentle massage when you need it. The way a simple touch opens the roof to a slice of sky. In how the Canton speakers make the world outside fade. In the quiet assurance of being looked after, with lane assist, proximity alert, 9 airbags and more. Because luxury was never meant to be loud. It was always meant to feel right.';
				$data['pdf_url'] = base_url().'public/uploads/file-61.pdf';
			}else if($model == 'kushaq') {
				$data['bg'] = 'file-59.webp';
				$data['mobile_bg'] = 'file-60.webp';
				$data['heading'] = 'Kushaq Brochure';
				$data['description'] = 'Presenting the new Škoda Kushaq compact SUV with illuminated grille, LED lights, turbo engines, panoramic sunroof, digital cockpit, and 5-star GNCAP safety. Discover what makes the Kushaq easy to love. Download the brochure now.';
				$data['pdf_url'] = base_url().'public/uploads/file-62.pdf';
			}else if($model == 'kylaq') {
				$data['bg'] = 'file-87.webp';
				$data['mobile_bg'] = 'file-60.webp';
				$data['heading'] = 'Kylaq Brochure';
				$data['description'] = 'Presenting the new Škoda Kylaq compact SUV with illuminated grille, LED lights, turbo engines, panoramic sunroof, digital cockpit, and 5-star GNCAP safety. Discover what makes the Kushaq easy to love. Download the brochure now.';
				$data['pdf_url'] = base_url().'public/uploads/file-87.pdf';
			}else if($model == 'slavia') {
				$data['bg'] = 'file-86.webp';
				$data['mobile_bg'] = 'file-60.webp';
				$data['heading'] = 'Slavia Brochure';
				$data['description'] = 'Presenting the new Škoda Slavia Sedan with illuminated grille, LED lights, turbo engines, panoramic sunroof, digital cockpit, and 5-star GNCAP safety. Discover what makes the Kushaq easy to love. Download the brochure now.';
				$data['pdf_url'] = base_url().'public/uploads/file-86.pdf';
			}
			$data['setting'] = $this->Model_common->all_setting();
			$data['page_about'] = $this->Model_common->all_page_about();
			$data['comment'] = $this->Model_common->all_comment();
			$data['social'] = $this->Model_common->all_social();
			$data['all_news'] = $this->Model_common->all_news();
	
			$data['portfolio_footer'] = $this->Model_portfolio->get_portfolio_data();
	
			$data['page_dynamic_detail'] = $this->Model_page->dynamic_page_by_slug($slug);
	
			$this->load->view('view_header',$data);
			$this->load->view('view_page_kodiaq_brochure',$data);
			$this->load->view('view_footer',$data);
		}else{
			$data['setting'] = $this->Model_common->all_setting();
			$data['page_about'] = $this->Model_common->all_page_about();
			$data['comment'] = $this->Model_common->all_comment();
			$data['social'] = $this->Model_common->all_social();
			$data['all_news'] = $this->Model_common->all_news();
	
			$data['portfolio_footer'] = $this->Model_portfolio->get_portfolio_data();
	
			$data['page_dynamic_detail'] = $this->Model_page->dynamic_page_by_slug($slug);
	
			$this->load->view('view_header',$data);
			$this->load->view('view_page_dynamic',$data);
			$this->load->view('view_footer',$data);
		}
	}


	public function thank_you()
	{
		$data['pdf'] = $this->session->userdata('download_pdf');
		$data['model'] = $this->session->userdata('model');

		$data['setting'] = $this->Model_common->all_setting();
		$data['page_about'] = $this->Model_common->all_page_about();
		$data['comment'] = $this->Model_common->all_comment();
		$data['social'] = $this->Model_common->all_social();
		$data['all_news'] = $this->Model_common->all_news();

		$data['portfolio_footer'] = $this->Model_portfolio->get_portfolio_data();


		$this->load->view('view_header', $data);
		$this->load->view('view_thank_you', $data);
		$this->load->view('view_footer', $data);
	}
}