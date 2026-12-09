<!-- Modal BRACKET para registrar y editar usuarios -->
<div id="modalmantenimiento" class="modal fade" tabindex="-1" data-backdrop="static">
  <div class="modal-dialog" role="document">
    <div class="modal-content bd-0">

      <div class="modal-header pd-y-20 pd-x-25">
        <h6 id="mdltitulo" class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Nuevo Registro</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
      </div>

      <form method="post" id="usuario_form" autocomplete="off" novalidate>
        <div class="modal-body pd-25">
          <input type="hidden" id="usu_id" name="usu_id">

          <div class="form-group">
            <label class="form-control-label lbl-req" for="usu_nom">Nombre</label>
            <input type="text" class="form-control" id="usu_nom" name="usu_nom" maxlength="150" placeholder="Ingrese Nombre">
          </div>

          <div class="form-group">
            <label class="form-control-label lbl-req" for="usu_sesion">Usuario (Sesión)</label>
            <input type="text" class="form-control" id="usu_sesion" name="usu_sesion" maxlength="150" placeholder="Ingrese Usuario">
          </div>

          <div class="form-group mg-b-0">
            <label class="form-control-label lbl-req" for="usu_clave" id="lbl_clave">Contraseña</label>
            <div class="input-group">
              <input type="password" class="form-control" id="usu_clave" name="usu_clave" placeholder="Ingrese Contraseña" autocomplete="new-password">
              <span class="input-group-btn">
                <button class="btn bd bg-white tx-gray-600 btn-ver-clave" type="button" data-target="#usu_clave" title="Mostrar/ocultar"><i class="fa fa-eye"></i></button>
              </span>
            </div>
            <small id="ayuda_clave" class="form-text text-muted d-none">Deje en blanco si no desea cambiar la contraseña.</small>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" data-dismiss="modal">Cerrar</button>
          <button type="submit" id="btnGuardar" class="btn btn-primary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium">Guardar</button>
        </div>
      </form>

    </div>
  </div>
</div>
