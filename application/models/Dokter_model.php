<?php
class Dokter_model extends CI_Model {

    public function getAll()
    {
        return $this->db->get('dokter')->result();
    }

    public function tambah($data)
    {
        return $this->db->insert('dokter', $data);
    }

    public function getById($id)
    {
        return $this->db->get_where('dokter', [
            'id_dokter' => $id
        ])->row();
    }

    public function update($id, $data)
    {
        $this->db->where('id_dokter', $id);
        return $this->db->update('dokter', $data);
    }

    public function hapus($id)
    {
        $this->db->where('id_dokter', $id);
        return $this->db->delete('dokter');
    }
}