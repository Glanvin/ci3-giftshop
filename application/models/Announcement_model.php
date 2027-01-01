<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Announcement_model extends CI_Model {

    public function get_featured()
    {
        return $this->db
            ->where('type', 'featured')
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get('announcements')
            ->row_array();
    }

    public function get_latest_updates($limit = 3)
    {
        return $this->db
            ->where('type', 'update')
            ->order_by('event_date', 'DESC')
            ->order_by('id', 'DESC')
            ->limit($limit)
            ->get('announcements')
            ->result_array();
    }

    public function get_all()
    {
        return $this->db
            ->order_by('type', 'ASC')
            ->order_by('event_date', 'DESC')
            ->order_by('id', 'DESC')
            ->get('announcements')
            ->result_array();
    }

    public function add($data)
    {
        return $this->db->insert('announcements', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', (int) $id)->update('announcements', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', (int) $id)->delete('announcements');
    }
}