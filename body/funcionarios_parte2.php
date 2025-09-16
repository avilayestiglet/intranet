<?php
// ...si necesitas código PHP aquí, agrégalo...
?>
<div class="row justify-content-center" style="margin-top:40px;">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>Gestión de Funcionarios</h4>
            </div>
            <div class="card-body">
                <?php if(isset($ejecucion['mensaje'])): ?>
                    <div class="alert <?php echo $ejecucion['proceso'] ? 'alert-success' : 'alert-danger'; ?>">
                        <?php echo $ejecucion['mensaje']; ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="cedula">Cédula</label>
                            <select class="form-control" id="cedula" name="cedula" required>
                                <option value="">Seleccione...</option>
                                <?php foreach($Rqueryrp3 as $usuario): ?>
                                    <option value="<?php echo $usuario['cedula']; ?>">
                                        <?php echo $usuario['cedula'].' - '.$usuario['nombre'].' '.$usuario['apellido']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="apellido">Apellido</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="emailInstu">Correo Institucional</label>
                            <input type="email" class="form-control" id="emailInstu" name="emailInstu">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="emailPerson">Correo Personal</label>
                            <input type="email" class="form-control" id="emailPerson" name="emailPerson">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="usuario">Usuario</label>
                            <input type="text" class="form-control" id="usuario" name="usuario" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="claveUsuario">Clave</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="claveInput" name="claveUsuario" required>
                                <div class="input-group-append">
                                    <span class="input-group-text" onclick="toggleClave()" style="cursor:pointer;">
                                        <i class="fa fa-eye-slash" id="ojoClave"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-2">
                            <label for="estatus">Estatus</label>
                            <select class="form-control" id="estatus" name="estatus" required>
                                <option value="A">Activo</option>
                                <option value="I">Inactivo</option>
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="tel_cel">Teléfono Celular</label>
                            <input type="text" class="form-control" id="tel_cel" name="tel_cel">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="tel_loc">Teléfono Local</label>
                            <input type="text" class="form-control" id="tel_loc" name="tel_loc">
                        </div>
                    </div>
                    <button type="submit" name="boton" value="guardar" class="btn btn-success">Guardar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include_once('funcionarios_parte3.php'); ?>