<?php
class ControllerModuleUpdatedbthai extends Controller {
	private $error = array();

	public function index() {
		$this->load->language('module/updatedbthai');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('extension/updatedbthai');
        $result = $this->model_extension_updatedbthai->chk_translate();
        if (isset($result['name'])) {
			$data['thai_translated'] = 'yes';
        } else {
			 $data['thai_translated'] = 'no';
		}
		if (($this->request->server['REQUEST_METHOD'] == 'POST')  ) {
		      $this->model_extension_updatedbthai->addlanguage();
			 $this->model_extension_updatedbthai->update();
		 
			$this->cache->delete('product');

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('extension/module', 'token=' . $this->session->data['token'], 'SSL'));
		}

		$data['heading_title'] = $this->language->get('heading_title');
		 
        $data['text_update'] = $this->language->get('text_update');
		 $data['text_translated'] = $this->language->get('text_translated');
		$data['button_save'] = $this->language->get('button_save');
		$data['button_cancel'] = $this->language->get('button_cancel');


		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'token=' . $this->session->data['token'], 'SSL')
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_module'),
			'href' => $this->url->link('extension/module', 'token=' . $this->session->data['token'], 'SSL')
		);

		if (!isset($this->request->get['module_id'])) {
			$data['breadcrumbs'][] = array(
				'text' => $this->language->get('heading_title'),
				'href' => $this->url->link('module/special', 'token=' . $this->session->data['token'], 'SSL')
			);
		} else {
			$data['breadcrumbs'][] = array(
				'text' => $this->language->get('heading_title'),
				'href' => $this->url->link('module/special', 'token=' . $this->session->data['token'] . '&module_id=' . $this->request->get['module_id'], 'SSL')
			);			
		}

	 
		$data['action'] = $this->url->link('module/updatedbthai', 'token=' . $this->session->data['token'], 'SSL');
		 
		 
		
		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('module/updatedbthai.tpl', $data));
	}
 
}