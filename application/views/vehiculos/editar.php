<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="page-header">
    <div class="page-title">
        <?= htmlspecialchars($titulo) ?>
        <small>Vehículo ID #<?= $vehiculo->id ?> — <?= htmlspecialchars($vehiculo->marca . ' ' . $vehiculo->modelo) ?></small>
    </div>
    <a href="<?= base_url('vehiculos') ?>" class="btn btn-secondary">← Volver</a>
</div>

<div class="form-card">
    <?= form_open('vehiculos/actualizar/' . $vehiculo->id) ?>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="marca">Marca *</label>
                <input type="text" id="marca" name="marca" class="form-control"
                       value="<?= set_value('marca', $vehiculo->marca) ?>" required>
                <?= form_error('marca') ?>
            </div>
            <div class="form-group">
                <label class="form-label" for="modelo">Modelo *</label>
                <input type="text" id="modelo" name="modelo" class="form-control"
                       value="<?= set_value('modelo', $vehiculo->modelo) ?>" required>
                <?= form_error('modelo') ?>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="placa">Placa *</label>
                <input type="text" id="placa" name="placa" class="form-control"
                       value="<?= set_value('placa', $vehiculo->placa) ?>"
                       style="text-transform:uppercase" required>
                <?= form_error('placa') ?>
            </div>
            <div class="form-group">
                <label class="form-label" for="anio_fabricacion">Año de Fabricación *</label>
                <input type="number" id="anio_fabricacion" name="anio_fabricacion"
                       class="form-control"
                       min="1900" max="<?= date('Y') ?>"
                       value="<?= set_value('anio_fabricacion', $vehiculo->anio_fabricacion) ?>" required>
                <?= form_error('anio_fabricacion') ?>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">✔ Actualizar Vehículo</button>
            <a href="<?= base_url('vehiculos') ?>" class="btn btn-secondary">Cancelar</a>
        </div>

    <?= form_close() ?>
</div>
