<?php
$login=$_POST["login"];
$senha=$_POST["senha"];
if(($login=='Leandro') && ($senha=='123')){
    header('Location:inscricao.html');
}
else{
    header('Location:att.html');

}
?>