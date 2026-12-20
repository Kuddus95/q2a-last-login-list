<?php

class qa_last_login_page
{
	const REQUEST = 'admin/last-login-list';
	const PAGE_SIZE = 50;

	public function match_request($request)
	{
		return $request === self::REQUEST;
	}

	public function process_request($request)
	{
		require_once QA_INCLUDE_DIR . 'app/admin.php';
		require_once QA_INCLUDE_DIR . 'app/format.php';

		if (function_exists('qa_set_template')) {
			qa_set_template('admin');
		}

		$qa_content = qa_content_prepare();

		if (qa_get_logged_in_level() < QA_USER_LEVEL_ADMIN) {
			$qa_content['error'] = 'You are not allowed to view this page.';
			return $qa_content;
		}

		$qa_content['title'] = 'Last Login History';
		$qa_content['navigation']['sub'] = qa_admin_sub_navigation();

		$start = qa_get_start();
		$pagesize = self::PAGE_SIZE;

		$count = (int) qa_db_read_one_value(qa_db_query_sub('SELECT COUNT(*) FROM ^users'));

		$users = qa_db_read_all_assoc(qa_db_query_sub(
			'SELECT userid, handle, email, flags, avatarblobid, avatarwidth, avatarheight, loggedin, written,
				TIMESTAMPDIFF(SECOND, loggedin, NOW()) AS secs,
				TIMESTAMPDIFF(SECOND, written, NOW()) AS wsecs
			 FROM ^users
			 ORDER BY GREATEST(COALESCE(loggedin, \'1000-01-01\'), COALESCE(written, \'1000-01-01\')) DESC
			 LIMIT #, #',
			$start, $pagesize
		));

		$html = '<div style="overflow-x:auto">';
		$html .= '<table class="qa-last-login-table" style="width:100%;border-collapse:collapse">';
		$html .= '<thead><tr>';
		foreach (array('SL', 'Users', 'Photo', 'Login Time', 'Last Active') as $th) {
			$html .= '<th style="border:1px solid #ccc;padding:8px;background:#f2f2f2;text-align:left">' . $th . '</th>';
		}
		$html .= '</tr></thead><tbody>';

		$td = 'style="border:1px solid #ddd;padding:8px;vertical-align:middle"';

		foreach ($users as $i => $user) {
			$avatar = qa_get_user_avatar_html(
				$user['flags'], $user['email'], $user['handle'],
				$user['avatarblobid'], $user['avatarwidth'], $user['avatarheight'], 40
			);
			if (!strlen((string) $avatar)) {
				$avatar = '<span style="color:#999">None</span>';
			}

			$link = '<a href="' . qa_html(qa_path_html('user/' . $user['handle'])) . '">' . qa_html($user['handle']) . '</a>';

			if ($user['loggedin'] === null) {
				$time = '<span style="color:#999">Never Login/span>';
			} else {
				$time = qa_html($this->time_ago((int) $user['secs'])) .
					'<br><small style="color:#777">' . qa_html($this->fmt_date((int) $user['secs'])) . '</small>';
			}

			
			$best = null;
			foreach (array(array('secs', 'loggedin'), array('wsecs', 'written')) as $f) {
				if ($user[$f[1]] !== null && ($best === null || (int) $user[$f[0]] < $best[0])) {
					$best = array((int) $user[$f[0]], $user[$f[1]]);
				}
			}
			if ($best === null) {
				$active = '<span style="color:#999">No Information</span>';
			} else {
				$active = qa_html($this->time_ago($best[0])) .
					'<br><small style="color:#777">' . qa_html($this->fmt_date($best[0])) . '</small>';
			}

			$html .= '<tr>';
			$html .= '<td ' . $td . '>' . $this->bn($start + $i + 1) . '</td>';
			$html .= '<td ' . $td . '>' . $link . '</td>';
			$html .= '<td ' . $td . '>' . $avatar . '</td>';
			$html .= '<td ' . $td . '>' . $time . '</td>';
			$html .= '<td ' . $td . '>' . $active . '</td>';
			$html .= '</tr>';
		}

		if (!count($users)) {
			$html .= '<tr><td colspan="5" ' . $td . '>No User found</td></tr>';
		}

		$html .= '</tbody></table></div>';

		$qa_content['custom'] = $html;
		$qa_content['page_links'] = qa_html_page_links(qa_request(), $start, $pagesize, $count, qa_opt('pages_prev_next'));

		return $qa_content;
	}

	//Time zone setting
	private function fmt_date($secs_ago)
	{
		$d = new DateTime('@' . (time() - (int) $secs_ago));
		$d->setTimezone(new DateTimeZone('Asia/Dhaka'));
		return $d->format('d-m-Y h:i:s A');
	}

	private function time_ago($secs)
	{
		if ($secs < 0) $secs = 0;
		if ($secs < 60) return 'Just Now';

		$units = array(
			array(31536000, 'Years'),
			array(2592000, 'Months'),
			array(86400, 'Days'),
			array(3600, 'Hours'),
			array(60, 'Minutes'),
		);
		foreach ($units as $u) {
			if ($secs >= $u[0]) {
				return $this->bn((int) floor($secs / $u[0])) . ' ' . $u[1] . ' Ago';
			}
		}
		return 'Just Now';
	}
// Change Number format in own language
	private function bn($number)
	{
		return strtr((string) $number, array(
			'0' => '0', '1' => '1', '2' => '2', '3' => '3', '4' => '4',
			'5' => '5', '6' => '6', '7' => '7', '8' => '8', '9' => '9',
		));
	}
}
