<?php
class Authenticator {
    //define as senhas
  public static $username = "root";
  public static $password = "1234";
    //compara as senhas para ver se estao como definidas
  public static function check() {
    if (
      isset($_SERVER['PHP_AUTH_USER']) &&
      isset($_SERVER['PHP_AUTH_PW']) &&
      $_SERVER['PHP_AUTH_USER'] == self::$username &&
      $_SERVER['PHP_AUTH_PW'] == self::$password
    ) {
      return true;
      //se a senha estiver incorreta
    } else {
      header('WWW-Authenticate: Basic realm="Please login."');
      header('HTTP/1.0 401 Unauthorized');
      die("Usuário ou senha incorretos!");
    }
  }

}
//se a senha estiver correto o ADM tem acesso a pagina ADM.php
if(Authenticator::check()){
  header("Location: adm.php");
  $pagina = "adm.php";
  if(isset($_POST)){
    if(isset($_POST["conteudo"])){
      $fopen = fopen($pagina,"w+");
      fwrite($fopen,$_POST["conteudo"]);
      fclose($fopen);
    }
  }
}
else return null;
?>
</html>