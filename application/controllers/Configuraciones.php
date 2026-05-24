<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Configuraciones extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    if($this->session->userdata('rol')!=1){
      redirect(base_url());
    }
  }


  public function index($msj=0)
  {
    $idUser = $this->session->userdata('idUser');
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
    $rol= $this->session->userdata('rol');
    $user=$this->consultas->getUsers($idUser);
    $data = array();
    $departamentos = $this->consultas->getDepartamentos();
    $dataHeader['titulo']="Configuraciones";
    $dataSidebar = $this->helper->datosSidebar();
    $dataSidebar['classConfiguraciones']="active";
    $dataSidebar['usuario']=$user;
    $data['departamentos']=$departamentos;
    $data['departamentos']=$this->consultas->getDepartamentos();
    $data['nombreEmpresa']=$this->consultas->configNombreEmpresaById($miSucursal);
    $data['logo'] = $this->consultas->configLogoBySucursal($miSucursal);
    $data['impresoras']=$this->consultas->getTablaWhere("tb_impresoras",array('idSucursal'=>$miSucursal));
    $data['configs']=$this->consultas->getConfigsBySucursal($miSucursal);
    $dataSidebar['tema']=$data['configs']->tema;

    if ($data['configs']->impuesto==1) {
      $data['impuesto_si']="active";
      $data['impuesto_no']="notActive";
      $data['impuesto_ok']="impuesto_ok";
    }
    else {
      $data['impuesto_si']="notActive";
      $data['impuesto_no']="active";
      $data['impuesto_ok']="impuesto_ok hide";
    }

    $this->load->view('header',$dataHeader);
    $this->load->view('sidebar',$dataSidebar);
    $this->load->view('inventario/configuraciones',$data);
    $this->load->view('main-footer');
    $dataFooter=array(
      'scripts'=> "<script src='".base_url()."js/configs.js'></script>"
    );
    $dataFooter['scripts'].="<script src='".base_url()."js/tema.js'></script>";
    $this->load->view('footer',$dataFooter);
  }

  public function addImpresora()
  {
    $impresora = $this->input->post('impresora');
    // -------------------
    $idUser = $this->session->userdata('idUser');
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
    // -------------------
    // verificar si existe impresora en esta sucursales
    $existeImpresora = $this->consultas->compruebaImpresoraBySucursal($miSucursal);
    // -------------------
    $data = array('impresora' => $impresora );
    if($existeImpresora){
      $where = array(
        'idSucursal' => $miSucursal
      );
      //$this->insertar->insertarGral("tb_impresoras",$data);
      $this->insertar->updateGral("tb_impresoras",$data,$where);
    }
    else{
      // si no existe impresora creala
      $data['idSucursal']=$miSucursal;
      $this->insertar->insertarGral("tb_impresoras",$data);
    }
  }




  public function depHtml($idDep=0)
  {
    $nombre="";
    $textoBoton="Agregar";
    $idForm="formAddDep";
    if($idDep>0){
      $myDepartamento = $this->consultas->getDepartamentos($idDep);
      $nombre=$myDepartamento['departamento'];
      $textoBoton="Modificar";
      $idForm="formModDep";
    }
    $data=array(
      'idForm'=>$idForm,
      'idDep'=>$idDep,
      'nombre'=>$nombre,
      'textoBoton'=>$textoBoton,
    );
    $this->load->view('_departamento',$data);
  }



  public function addDepartamento()
  {
    $nombre = $this->input->post('nombre');
    $datos = array(
      'departamento' => strtoupper($nombre),
    );

    $DepartamentoS = $this->consultas->getDepartamentos();
    foreach ($DepartamentoS as $key) {
      if($key['departamento']==$nombre){
        die("2");
      }
    }

    $this->insertar->newDepartamento($datos);
    echo "1";
  }



  public function saveImpuesto()
  {
    $impuesto = $this->input->post('impuesto'); // 0=no | 1=si

    if($impuesto){
      $datosImpuestos=array(
        'impuesto' => $impuesto,
        'nombreImpuesto' => $this->input->post('nombreImpuesto'),
        'impuestoPorciento' => $this->input->post('impuestoPorciento')
      );
    }
    else{
      $datosImpuestos=array(
        'impuesto' => $impuesto
      );
    }
    // -------------------
    $idUser = $this->session->userdata('idUser');
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
    // -------------------
    $this->insertar->setConfigBySucursal($datosImpuestos,$miSucursal);

    echo "1";
  }



  public function modDep()
  {
    $idDep = $this->input->post('idDep');
    $nombre = $this->input->post('nombre');
    $datos = array(
      'departamento' => $nombre,
    );
    $where = array(
      'id'=>$idDep
    );
    $MyDepartamento = $this->consultas->getDepartamentos($idDep);
    $DepartamentoS = $this->consultas->getDepartamentos();

    foreach ($DepartamentoS as $key) {
      if($key['departamento']==$nombre && $nombre!=$MyDepartamento['departamento']){
        die("2");
      }
    }

    $this->insertar->setDepartamento($datos,$where);
    echo "1";
  }

  public function delDep()
  {
    $idDep = $this->input->post('idDep');
    $this->delete->delDepartamento($idDep);
  }



  public function saveName()
  {
    $nombre = $this->input->post('nombre');
    $datos=array(
      'nombreEmpresa'=>$nombre
    );
    // -------------------
    $idUser = $this->session->userdata('idUser');
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
    // -------------------
    $this->insertar->setConfigBySucursal($datos,$miSucursal);
    echo "$nombre"; // codigo 1 significa que termino con normalidad
  }



  //
  // public function saveTiketera()
  // {
  //   $tiketera = $this->input->post('tiketera');
  //   $datos=array(
  //     'tiketera'=>$tiketera
  //   );
  //   $this->insertar->setConfig($datos);
  //   //echo "$nombre"; // codigo 1 significa que termino con normalidad
  // }




  public function saveLogo()
  {
    $file_name = $_FILES['logo']['name'];
    $file_size = $_FILES['logo']['size'];
    $file_tmp = $_FILES['logo']['tmp_name'];
    $file_type = $_FILES['logo']['type'];

    //este es el nombre del archivo
    $nombre = $file_name;
    //este es el archivo temporal
    $imagen_temporal = $file_tmp;
    //este es el tipo de archivo
    $tipo = $file_type;
    //leer el archivo temporal en binario
    $fp = fopen($imagen_temporal, 'r+b');
    $binario_misc = fread($fp, filesize($imagen_temporal));
    fclose($fp);


    $datos=array(
      'logo'=>$binario_misc
    );
    $where=array(
      'id'=>1
    );
    // -------------------
    $idUser = $this->session->userdata('idUser');
    $miSucursal = $this->consultas->getIdSucursalByUser($idUser);
    // -------------------
    $this->insertar->setConfigBySucursal($datos,$miSucursal);
    echo "1"; // codigo 1 significa que termino con normalidad
  }



  public function textoticketHTML()
  {
    $suc = $this->input->post('suc');
    $tx = $this->input->post('tx');
    $data = array(
      'texto' => $this->consultas->getTextoTicket($suc,$tx),
      'suc' => $suc,
      'tx' => $tx
    );
    $this->load->view('_editTextoTicket',$data);
  }

  public function saveTextoTicket()
  {
    $suc = $this->input->post('suc');
    $tx = $this->input->post('tx');
    $texto = $this->input->post('texto');

    $campo = "textoTicket1";
		if($tx == '2'){
			$campo = "textoTicket2";
		}

    $data = array(
      "$campo" => $texto
    );
    $where = array(
      "idSucursal" => $suc
    );
    $this->insertar->updateGral("tb_config",$data,$where);
  }










}
