<form class='form' id='formTextoTicket' autocomplete='off'>
<input type='hidden' name='suc' value='<?=$suc?>'/>
<input type='hidden' name='tx' value='<?=$tx?>'/>
<div class='form-group'>
  <label>Ingresar nuevo texto:</label><br>
  <span>(Para un salto de linea usar: #%#)</span>
  <textarea class='form-control' rows="4" maxlength="250" name='texto'><?=$texto?></textarea>
</div>

<button type='submit' class='btn btn-success pull-right'>Actualizar</button>
<div class='pull-right'>&nbsp;&nbsp;&nbsp;&nbsp;</div>
<button type='button' class='btn btn-default pull-right' data-dismiss='modal'>Cancelar</button>
</form>
