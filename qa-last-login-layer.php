<?php

class qa_html_theme_layer extends qa_html_theme_base
{

	public function nav($navtype, $level = null)
	{
		if (
			$navtype == 'sub' &&
			qa_get_logged_in_level() >= QA_USER_LEVEL_ADMIN &&
			qa_request_part(0) == 'admin'
		) {
			if (!isset($this->content['navigation']['sub']) || !is_array($this->content['navigation']['sub'])) {
				$this->content['navigation']['sub'] = array();
			}
			$this->content['navigation']['sub']['last-login-list'] = array(
				'label' => 'Last Login',
				'url' => qa_path_html('admin/last-login-list'),
				'selected' => qa_request() == 'admin/last-login-list',
			);
		}

		parent::nav($navtype, $level);
	}
}
