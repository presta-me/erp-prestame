 
<?php

class conexion{
      
      private $host;
      private $bd;
      private $bd_user;
      private $bd_pass;
      private $prm_complete;
      private $obj_PDO;
      private $engine;
      
      public function __construct($prm_host=null,$prm_bd=null,$prm_user=null,$prm_pass=null,$prm_eng=null){
	  if($prm_host!=null && $prm_bd!=null && $prm_user=null && $prm_pass=null){
	    $this->set_host($prm_host);
	    $this->set_bd($prm_bd);
	    $this->set_bdpass($prm_user);
	    $this->set_bdpass($prm_pass);
	    $this->set_engine($prm_eng);
	    $this->prm_complete = true;
	  }else{
	    $this->prm_complete = false;
	  }
      }
      
      public function set_host($prm_host){
	$this->host = $prm_host;
      }
      
      public function set_bd($prm_bd){
	$this->bd = $prm_bd;
      }
      
      public function set_bduser($prm_bduser){
	$this->bd_user = $prm_bduser;
      }
      
      public function set_bdpass($prm_bdpass){
	$this->bd_pass = $prm_bdpass;
      }
      
      public function set_engine($prm_engine){
	$this->engine = $prm_engine;
      }
      
      public function conectar(){
	 $dsn = $this->engine.':host='.$this->host.';dbname='.$this->bd;
	 try{
	    $this->obj_PDO = new PDO($dsn,$this->bd_user,$this->bd_pass);
	 }catch(PDOException $e){
	    print 'Error: '.$e->getMessage().'</br>';
	 }
      }
      
      public function exec_sql($sql=""){
	if(empty($sql)){
	  return null;
	}else{
	  $array_result = $this->obj_PDO->query($sql);
	  if(!empty($array_result)){
	      return $array_result->fetchAll();
	  }else{
	      return null;
	  }
	}
      }
}

?>
