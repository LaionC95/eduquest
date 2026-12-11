<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
    <h2 style="font-size: 20px; font-weight: 800;">👥 Gestión de Usuarios</h2>
    <button class="btn btn-primary" onclick="openUserModal()">+ Nuevo Usuario</button>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>Cédula</th>
                <th>Nombre Completo</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Último Acceso</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td style="font-weight: 600;"><?= e($u['cedula']) ?></td>
                <td>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div class="user-avatar" style="width: 32px; height: 32px; font-size: 12px; border-radius: 8px;">
                            <?= initials($u['nombres'], $u['apellidos']) ?>
                        </div>
                        <?= e($u['apellidos'] . ' ' . $u['nombres']) ?>
                    </div>
                </td>
                <td style="color: var(--text-muted);"><?= e($u['email'] ?? '-') ?></td>
                <td>
                    <?php
                    $rolBadge = ['administrador' => 'badge-red', 'docente' => 'badge-green', 'estudiante' => 'badge-blue'];
                    ?>
                    <span class="badge <?= $rolBadge[$u['rol_nombre']] ?? 'badge-purple' ?>"><?= e(ucfirst($u['rol_nombre'])) ?></span>
                </td>
                <td>
                    <span class="badge <?= $u['activo'] ? 'badge-green' : 'badge-red' ?>">
                        <?= $u['activo'] ? 'Activo' : 'Inactivo' ?>
                    </span>
                </td>
                <td style="font-size: 13px; color: var(--text-muted);"><?= $u['ultimo_acceso'] ? formatDate($u['ultimo_acceso']) : 'Nunca' ?></td>
                <td>
                    <div style="display: flex; gap: 6px;">
                        <button class="btn btn-secondary btn-sm" onclick='editUser(<?= json_encode($u) ?>)'>✏️</button>
                        <?php if ($u['id'] != Session::userId()): ?>
                        <button class="btn btn-danger btn-sm" onclick="deleteUser(<?= $u['id'] ?>)">🗑</button>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Usuario -->
<div class="modal-overlay" id="userModal">
    <div class="modal">
        <div class="modal-header">
            <h2 id="userModalTitle">Nuevo Usuario</h2>
            <button class="modal-close" onclick="document.getElementById('userModal').classList.remove('active')">✕</button>
        </div>
        <form method="POST" action="<?= url('admin/usuarios/save') ?>">
            <?= csrfField() ?>
            <input type="hidden" name="id" id="user_id" value="0">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Cédula</label>
                    <input type="text" name="cedula" id="user_cedula" class="form-control" required maxlength="20">
                </div>
                <div class="form-group">
                    <label>Rol</label>
                    <select name="rol_id" id="user_rol_id" class="form-control" required>
                        <?php foreach ($roles as $r): ?>
                        <option value="<?= $r['id'] ?>"><?= e(ucfirst($r['nombre'])) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label>Nombres</label>
                    <input type="text" name="nombres" id="user_nombres" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" id="user_apellidos" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="user_email" class="form-control">
            </div>
            <div class="form-group">
                <label>Contraseña <span id="passHint" style="font-weight: 400; color: var(--text-muted);"></span></label>
                <input type="password" name="password" id="user_password" class="form-control" placeholder="Dejar vacío para no cambiar">
            </div>
            <input type="hidden" name="activo" value="1">

            <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('userModal').classList.remove('active')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
function openUserModal() {
    document.getElementById('userModalTitle').textContent = 'Nuevo Usuario';
    document.getElementById('user_id').value = 0;
    document.getElementById('user_cedula').value = '';
    document.getElementById('user_nombres').value = '';
    document.getElementById('user_apellidos').value = '';
    document.getElementById('user_email').value = '';
    document.getElementById('user_password').value = '';
    document.getElementById('user_password').required = true;
    document.getElementById('passHint').textContent = '(requerida)';
    document.getElementById('userModal').classList.add('active');
}

function editUser(u) {
    document.getElementById('userModalTitle').textContent = 'Editar Usuario';
    document.getElementById('user_id').value = u.id;
    document.getElementById('user_cedula').value = u.cedula;
    document.getElementById('user_nombres').value = u.nombres;
    document.getElementById('user_apellidos').value = u.apellidos;
    document.getElementById('user_email').value = u.email || '';
    document.getElementById('user_rol_id').value = u.rol_id;
    document.getElementById('user_password').value = '';
    document.getElementById('user_password').required = false;
    document.getElementById('passHint').textContent = '(dejar vacío para no cambiar)';
    document.getElementById('userModal').classList.add('active');
}

function deleteUser(id) {
    if (!confirm('¿Desactivar este usuario?')) return;
    const fd = new FormData();
    fd.append('id', id);
    fd.append('_csrf_token', document.querySelector('meta[name="csrf-token"]').content);
    fetch('<?= url('admin/usuarios/delete') ?>', {
        method: 'POST', body: fd,
        headers: {'X-Requested-With': 'XMLHttpRequest'}
    }).then(r => r.json()).then(d => {
        if (d.success) location.reload();
        else alert(d.message);
    });
}
</script>
