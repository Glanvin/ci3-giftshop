<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tag_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_all()
	{
		return $this->db->select('id, name')->order_by('name', 'ASC')->get('tags')->result_array();
	}

	public function get_by_id($id)
	{
		return $this->db->get_where('tags', array('id' => (int) $id))->row_array();
	}

	public function get_id_by_name($name)
	{
		$row = $this->db->select('id')->get_where('tags', array('name' => trim((string) $name)))->row_array();
		return $row ? (int) $row['id'] : NULL;
	}

	public function ensure_others()
	{
		$id = $this->get_id_by_name('Others');
		if ($id !== NULL) {
			return $id;
		}
		$this->db->insert('tags', array('name' => 'Others'));
		return (int) $this->db->insert_id();
	}

	public function ensure_for_category_name($name)
	{
		$name = trim((string) $name);
		if ($name === '') {
			return $this->ensure_others();
		}
		$id = $this->get_id_by_name($name);
		if ($id !== NULL) {
			return $id;
		}
		$this->db->insert('tags', array('name' => $name));
		return (int) $this->db->insert_id();
	}

	public function sync_from_categories()
	{
		$categories = $this->db->select('name')->order_by('display_order', 'ASC')->get('categories')->result_array();
		foreach ($categories as $category) {
			$this->ensure_for_category_name($category['name']);
		}
		$this->ensure_others();
	}
}
