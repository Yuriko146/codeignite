<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="page-header">
    <div class="page-title">
        <?= htmlspecialchars($titulo) ?>
        <small>Complete los datos del nuevo vehículo</small>
    </div>
    <a href="<?= base_url('vehiculos') ?>" class="btn btn-secondary">← Volver</a>
</div>

<div class="form-card">
    <?= form_open('vehiculos/guardar') ?>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="marca">Marca *</label>
                <input type="text" id="marca" name="marca" class="form-control"
                       placeholder="ej. Toyota"
                       value="<?= set_value('marca') ?>" required>
                <?= form_error('marca') ?>
            </div>
            <div class="form-group">
                <label class="form-label" for="modelo">Modelo *</label>
                <input type="text" id="modelo" name="modelo" class="form-control"
                       placeholder="ej. Hilux"
                       value="<?= set_value('modelo') ?>" required>
                <?= form_error('modelo') ?>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="placa">Placa *</label>
                <input type="text" id="placa" name="placa" class="form-control"
                       placeholder="ej. ABC-123"
                       value="<?= set_value('placa') ?>"
                       style="text-transform:uppercase" required>
                <?= form_error('placa') ?>
            </div>
            <div class="form-group">
                <label class="form-label" for="anio_fabricacion">Año de Fabricación *</label>
                <input type="number" id="anio_fabricacion" name="anio_fabricacion"
                       class="form-control"
                       placeholder="<?= date('Y') ?>"
                       min="1900" max="<?= date('Y') ?>"
                       value="<?= set_value('anio_fabricacion') ?>" required>
                <?= form_error('anio_fabricacion') ?>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">💾 Guardar Vehículo</button>
            <a href="<?= base_url('vehiculos') ?>" class="btn btn-secondary">Cancelar</a>
        </div>

    <?= form_close() ?>
</div>
