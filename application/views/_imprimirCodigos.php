<table style="width:100% !important" cellpadding="0" cellspacing=0 border=1>
  <?php
  $numCodigos = count($codigosTemporales);
  $numCodigos2 = $numCodigos;
  for ($i=0;$i<$numCodigos;true){
    if($numCodigos2>=4){
      if($i%28 == 0 && $i>25){
        ?>
        <tr>
          <td colspan="4"><font size="5">&nbsp;</font></td>
        </tr>
        <?php
      }
      ?>
      <tr>
        <td style="width:24% !important"><img style="width:95% !important" src="<?=base_url("codbarras/makeBarCode/")?><?=$codigosTemporales[$i]['codigo']?>"></img></td>
        <td style="width:24% !important"><img style="width:95% !important" src="<?=base_url("codbarras/makeBarCode/")?><?=$codigosTemporales[$i+1]['codigo']?>"></img></td>
        <td style="width:24% !important"><img style="width:95% !important" src="<?=base_url("codbarras/makeBarCode/")?><?=$codigosTemporales[$i+2]['codigo']?>"></img></td>
        <td style="width:24% !important"><img style="width:95% !important" src="<?=base_url("codbarras/makeBarCode/")?><?=$codigosTemporales[$i+3]['codigo']?>"></img></td>
      </tr>
      <?php
      $i += 4;
      $numCodigos2 -=4;
    }
    else if($numCodigos2>=3){
      ?>
      <tr>
        <td style="width:24% !important"><img style="width:95% !important" src="<?=base_url("codbarras/makeBarCode/")?><?=$codigosTemporales[$i]['codigo']?>"></img></td>
        <td style="width:24% !important"><img style="width:95% !important" src="<?=base_url("codbarras/makeBarCode/")?><?=$codigosTemporales[$i+1]['codigo']?>"></img></td>
        <td style="width:24% !important"><img style="width:95% !important" src="<?=base_url("codbarras/makeBarCode/")?><?=$codigosTemporales[$i+2]['codigo']?>"></img></td>
        <td style="width:24% !important">&nbsp;</td>
      </tr>
      <?php
      $i += 3;
      $numCodigos2 -=3;
    }
    else if($numCodigos2>=2){
      ?>
      <tr>
        <td style="width:24% !important"><img style="width:95% !important" src="<?=base_url("codbarras/makeBarCode/")?><?=$codigosTemporales[$i]['codigo']?>"></img></td>
        <td style="width:24% !important"><img style="width:95% !important" src="<?=base_url("codbarras/makeBarCode/")?><?=$codigosTemporales[$i+1]['codigo']?>"></img></td>
        <td style="width:24% !important">&nbsp;</td>
        <td style="width:24% !important">&nbsp;</td>
      </tr>
      <?php
      $i += 2;
      $numCodigos2 -=2;
    }
    else if($numCodigos2>=1){
      ?>
      <tr>
        <td style="width:24% !important"><img style="width:95% !important" src="<?=base_url("codbarras/makeBarCode/")?><?=$codigosTemporales[$i]['codigo']?>"></img></td>
        <td style="width:24% !important">&nbsp;</td>
        <td style="width:24% !important">&nbsp;</td>
        <td style="width:24% !important">&nbsp;</td>
      </tr>
      <?php
      $i += 1;
      $numCodigos2 -=1;
    }
  }
  ?>
</table>


<script type="text/javascript">
  function ready(callback){
    // in case the document is already rendered
    if (document.readyState!='loading') callback();
    // modern browsers
    else if (document.addEventListener) document.addEventListener('DOMContentLoaded', callback);
    // IE <= 8
    else document.attachEvent('onreadystatechange', function(){
      if (document.readyState=='complete') callback();
    });
  }

  ready(function(){
      window.print();
      setTimeout(function() {
        window.close();
      }, 5000);
  });
</script>
