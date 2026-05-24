<form class='form' id='formModSucursal' autocomplete='off'>
  <input type='hidden' name='idSucursal' value='<?=$miSucursal['idSucursal']?>'/>
  <div class='form-group'>
    <label>Nombre de la sucursal</label>
    <input type='text' class='form-control' placeholder='Nombre' name='nombre' maxlength='50' required='required' value='<?=$miSucursal['nombre'] ?>'/>
  </div>

  <div class='form-group'>
    <label>Teléfono</label>
    <input type='text' class='form-control' placeholder='0000000000' name='tel' maxlength='15' value='<?=$miSucursal['telefono'] ?>'/>
  </div>

  <div class='form-group'>
    <label>Administrador</label>
    <select name="idAdmin" class="form-control">
      <?php
      foreach ($administradores as $admin) {
        $selected = "";
        if($admin['id'] == $miSucursal['idAdmin']){
          $selected = "selected";
        }
        ?>
        <option value="<?=$admin['id']?>" <?=$selected?> ><?=$admin['nombre']?> | <?=$admin['username']?></option>';
        <?php
      }
      ?>
    </select>
  </div>



  <br/><br/>
  <button type='submit' class='btn btn-success pull-right'>Modificar</button>
  <div class='pull-right'>&nbsp;&nbsp;&nbsp;&nbsp;</div>
  <button type='button' class='btn btn-default pull-right' data-dismiss='modal'>Cancelar</button>
</form>
