<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller: Vehiculos
 * CRUD completo para gestión de flota vehicular
 * Práctica 2 - Leonardo Roque Limachi Machaca
 */
class Vehiculos extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Vehiculo_model', 'vehiculo');
        $this->load->library(['form_validation', 'session']);
        $this->load->helper(['url', 'form']);
    }

    // ─── INDEX: Listar todos los vehículos ───────────────────────────────
    public function index()
    {
        $data['titulo']    = 'Gestión de Flota Vehicular';
        $data['vehiculos'] = $this->vehiculo->get_all();
        $data['flash']     = $this->session->flashdata('mensaje');

        $this->load->view('templates/header', $data);
        $this->load->view('vehiculos/index', $data);
        $this->load->view('templates/footer');
    }

    // ─── CREAR: Mostrar formulario de creación ───────────────────────────
    public function crear()
    {
        $data['titulo'] = 'Registrar Vehículo';

        $this->load->view('templates/header', $data);
        $this->load->view('vehiculos/crear', $data);
        $this->load->view('templates/footer');
    }

    // ─── GUARDAR: Procesar creación ──────────────────────────────────────
    public function guardar()
    {
        $this->_set_validation_rules();

        if ($this->form_validation->run() === FALSE) {
            $data['titulo'] = 'Registrar Vehículo';
            $this->load->view('templates/header', $data);
            $this->load->view('vehiculos/crear', $data);
            $this->load->view('templates/footer');
        } else {
            $placa = strtoupper($this->input->post('placa'));

            if ($this->vehiculo->placa_exists($placa)) {
                $this->session->set_flashdata('mensaje', [
                    'tipo'  => 'error',
                    'texto' => 'La placa <strong>' . $placa . '</strong> ya está registrada.'
                ]);
                redirect('vehiculos/crear');
                return;
            }

            $datos = [
                'marca'           => $this->input->post('marca'),
                'modelo'          => $this->input->post('modelo'),
                'placa'           => $placa,
                'anio_fabricacion'=> $this->input->post('anio_fabricacion'),
            ];

            if ($this->vehiculo->insert($datos)) {
                $this->session->set_flashdata('mensaje', [
                    'tipo'  => 'success',
                    'texto' => 'Vehículo registrado correctamente.'
                ]);
            } else {
                $this->session->set_flashdata('mensaje', [
                    'tipo'  => 'error',
                    'texto' => 'Ocurrió un error al registrar el vehículo.'
                ]);
            }
            redirect('vehiculos');
        }
    }

    // ─── EDITAR: Mostrar formulario de edición ───────────────────────────
    public function editar($id)
    {
        $data['vehiculo'] = $this->vehiculo->get_by_id($id);

        if ( ! $data['vehiculo']) {
            show_404();
        }

        $data['titulo'] = 'Editar Vehículo';
        $this->load->view('templates/header', $data);
        $this->load->view('vehiculos/editar', $data);
        $this->load->view('templates/footer');
    }

    // ─── ACTUALIZAR: Procesar edición ────────────────────────────────────
    public function actualizar($id)
    {
        $this->_set_validation_rules();

        if ($this->form_validation->run() === FALSE) {
            $data['vehiculo'] = $this->vehiculo->get_by_id($id);
            $data['titulo']   = 'Editar Vehículo';
            $this->load->view('templates/header', $data);
            $this->load->view('vehiculos/editar', $data);
            $this->load->view('templates/footer');
        } else {
            $placa = strtoupper($this->input->post('placa'));

            if ($this->vehiculo->placa_exists($placa, $id)) {
                $this->session->set_flashdata('mensaje', [
                    'tipo'  => 'error',
                    'texto' => 'La placa <strong>' . $placa . '</strong> pertenece a otro vehículo.'
                ]);
                redirect('vehiculos/editar/' . $id);
                return;
            }

            $datos = [
                'marca'           => $this->input->post('marca'),
                'modelo'          => $this->input->post('modelo'),
                'placa'           => $placa,
                'anio_fabricacion'=> $this->input->post('anio_fabricacion'),
            ];

            if ($this->vehiculo->update($id, $datos)) {
                $this->session->set_flashdata('mensaje', [
                    'tipo'  => 'success',
                    'texto' => 'Vehículo actualizado correctamente.'
                ]);
            } else {
                $this->session->set_flashdata('mensaje', [
                    'tipo'  => 'error',
                    'texto' => 'No se pudo actualizar el vehículo.'
                ]);
            }
            redirect('vehiculos');
        }
    }

    // ─── ELIMINAR: Borrar vehículo ───────────────────────────────────────
    public function eliminar($id)
    {
        if ($this->vehiculo->delete($id)) {
            $this->session->set_flashdata('mensaje', [
                'tipo'  => 'success',
                'texto' => 'Vehículo eliminado correctamente.'
            ]);
        } else {
            $this->session->set_flashdata('mensaje', [
                'tipo'  => 'error',
                'texto' => 'No se pudo eliminar el vehículo.'
            ]);
        }
        redirect('vehiculos');
    }

    // ─── PRIVADO: Reglas de validación ───────────────────────────────────
    private function _set_validation_rules()
    {
        $this->form_validation->set_rules('marca',  'Marca',  'required|trim|max_length[100]');
        $this->form_validation->set_rules('modelo', 'Modelo', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('placa',  'Placa',  'required|trim|max_length[20]');
        $this->form_validation->set_rules(
            'anio_fabricacion',
            'Año de Fabricación',
            'required|integer|greater_than[1900]|less_than_equal_to[' . date('Y') . ']'
        );
        $this->form_validation->set_error_delimiters(
            '<div class="alert-error">',
            '</div>'
        );
    }
}
