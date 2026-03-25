<?php
require 'users/users.php';

$users = getUsers();

include 'partials/header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Gestión de Usuarios</h2>
        <a class="btn btn-success shadow-sm" href="create.php">
            <i class="fas fa-user-plus me-1"></i> Nuevo Usuario
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                <tr>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Sitio Web</th>
                    <th style="width: 150px;" class="text-center">Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr class="align-middle">
                        <td>
                            <?php if (isset($user['extension'])): ?>
                                <img style="width: 45px; height: 45px; object-fit: cover;" 
                                     class="rounded-circle border" 
                                     src="<?php echo "users/images/${user['id']}.${user['extension']}" ?>" 
                                     alt="Avatar">
                            <?php else: ?>
                                <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                    <i class="fas fa-user text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold"><?php echo $user['name'] ?></td>
                        <td><?php echo $user['username'] ?></td>
                        <td><?php echo $user['email'] ?></td>
                        <td><?php echo $user['phone'] ?></td>
                        <td>
                            <a target="_blank" href="http://<?php echo $user['website'] ?>" class="text-decoration-none text-primary">
                                <i class="fas fa-external-link-alt fa-xs me-1"></i><?php echo $user['website'] ?>
                            </a>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="view.php?id=<?php echo $user['id'] ?>" 
                                   class="btn btn-sm btn-outline-info" 
                                   title="Ver detalle">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                <a href="update.php?id=<?php echo $user['id'] ?>" 
                                   class="btn btn-sm btn-outline-warning" 
                                   title="Editar usuario">
                                    <i class="fas fa-user-edit"></i>
                                </a>
                                
                                <form method="POST" action="delete.php" style="display: inline-block" 
                                      onsubmit="return confirm('¿Estás seguro de que deseas eliminar este usuario?');">
                                    <input type="hidden" name="id" value="<?php echo $user['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger" title="Eliminar usuario">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'partials/footer.php' ?>