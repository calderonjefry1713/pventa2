<form class='form' id='formAddSucursal' autocomplete='off'>
  <div class='form-group'>
    <label>Nombre de la sucursal</label>
    <input type='text' class='form-control' placeholder='Nombre' name='nombre' maxlength='50' required='required' value=''/>
  </div>

  <div class='form-group'>
    <label>Teléfono</label>
    <input type='text' class='form-control' placeholder='0000000000' name='tel' maxlength='15' value=''/>
  </div>

  <div class='form-group'>
    <label>Administrador</label>
    <select name="idAdmin" class="form-control">
      <?php
      foreach ($administradores as $admin) {
        if($admin['rol']>1) continue;
        ?>
        <option value="<?=$admin['id']?>" ><?=$admin['nombre']?> | <?=$admin['username']?></option>';
        <?php
      }
      ?>
    </select>
  </div>



  <br/><br/>
  <button type='submit' class='btn btn-success pull-right'>Agregar</button>
  <div class='pull-right'>&nbsp;&nbsp;&nbsp;&nbsp;</div>
  <button type='button' class='btn btn-default pull-right' data-dismiss='modal'>Cancelar</button>
</form>
