<?php
class Pasien_model extends CI_Model {

    public function getAll()
    {
        return $this->db->get('pasien')->result();
    }

    public function tambah($data)
    {
        return $this->db->insert('pasien', $data);
    }

    public function getById($id)
    {
        return $this->db->get_where('pasien', [
            'id_pasien' => $id
        ])->row();
    }

    public function update($id, $data)
    {
        $this->db->where('id_pasien', $id);
        return $this->db->update('pasien', $data);
    }

    public function hapus($id)
    {
        $this->db->where('id_pasien', $id);
        return $this->db->delete('pasien');
    }
}