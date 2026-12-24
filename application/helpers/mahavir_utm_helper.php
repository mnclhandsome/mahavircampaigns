<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('mahavir_sanitize_utm_source')) {
	function mahavir_sanitize_utm_source($value)
	{
		$value = trim(strip_tags((string) $value));
		$value = preg_replace('/[^\p{L}\p{N}\-\._~\s%+]/u', '', $value);
		if (function_exists('mb_substr')) {
			return mb_substr($value, 0, 255);
		}
		return substr($value, 0, 255);
	}
}

if (!function_exists('mahavir_get_utm_source')) {
	function mahavir_get_utm_source()
	{
		$CI =& get_instance();
		$posted = $CI->input->post('utm_source', true);
		if ($posted !== null && $posted !== '') {
			return mahavir_sanitize_utm_source($posted);
		}

		$session_value = $CI->session->userdata('utm_source');
		if (!empty($session_value)) {
			return mahavir_sanitize_utm_source($session_value);
		}

		$cookie_value = $CI->input->cookie('mahavir_utm_source', true);
		if (!empty($cookie_value)) {
			return mahavir_sanitize_utm_source($cookie_value);
		}

		return '';
	}
}
