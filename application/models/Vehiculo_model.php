<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model: Vehiculo_model
 * Tabla: vehiculos
 * Operaciones CRUD - Gestión de Flota
 */
class Vehiculo_model extends CI_Model {

    protected $table = 'vehiculos';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // ─── READ: Obtener todos los vehículos ───────────────────────────────
    public function get_all()
    {
        return $this->db
            ->order_by('id', 'DESC')
            ->get($this->table)
            ->result();
    }

    // ─── READ: Obtener un vehículo por ID ────────────────────────────────
    public function get_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->get($this->table)
            ->row();
    }

    // ─── CREATE: Insertar nuevo vehículo ─────────────────────────────────
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // ─── UPDATE: Actualizar vehículo existente ───────────────────────────
    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    // ─── DELETE: Eliminar vehículo ───────────────────────────────────────
    public function delete($id)
    {
        return $this->db->delete($this->table, ['id' => $id]);
    }

    // ─── Verificar placa duplicada (excluyendo id en edición) ────────────
    public function placa_exists($placa, $exclude_id = NULL)
    {
        $this->db->where('placa', $placa);
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->count_all_results($this->table) > 0;
    }
}
