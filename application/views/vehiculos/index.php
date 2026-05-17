<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php if (isset($flash) && $flash): ?>
    <div class="flash <?= $flash['tipo'] ?>">
        <?= $flash['texto'] ?>
    </div>
<?php endif; ?>

<div class="page-header">
    <div class="page-title">
        <?= htmlspecialchars($titulo) ?>
        <small><?= count($vehiculos) ?> vehículo(s) registrado(s)</small>
    </div>
    <a href="<?= base_url('vehiculos/crear') ?>" class="btn btn-primary">
        ＋ Nuevo Vehículo
    </a>
</div>

<div class="card">
    <?php if (empty($vehiculos)): ?>
        <div class="empty-state">
            <div class="icon">🚗</div>
            <p>No hay vehículos registrados aún.</p>
            <a href="<?= base_url('vehiculos/crear') ?>" class="btn btn-primary">Registrar el primero</a>
        </div>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Placa</th>
                <th>Año Fab.</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($vehiculos as $v): ?>
            <tr>
                <td class="td-id"><?= $v->id ?></td>
                <td><strong><?= htmlspecialchars($v->marca) ?></strong></td>
                <td><?= htmlspecialchars($v->modelo) ?></td>
                <td class="td-placa"><?= htmlspecialchars($v->placa) ?></td>
                <td><?= htmlspecialchars($v->anio_fabricacion) ?></td>
                <td>
                    <div class="actions">
                        <a href="<?= base_url('vehiculos/editar/' . $v->id) ?>"
                           class="btn btn-edit btn-sm">✏️ Editar</a>
                        <a href="<?= base_url('vehiculos/eliminar/' . $v->id) ?>"
                           class="btn btn-danger btn-sm btn-delete">🗑️ Eliminar</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
