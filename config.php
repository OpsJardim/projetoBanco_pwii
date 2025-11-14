<?php
class Banco{

    public function conectar(){
        try{
            $dbname = "mysql:dbname = caixaeletronico; host:localhost";
            $dbUser = "root";
            $dbPass = "";
            $pdo = new PDO($dbname, $dbUser, $dbPass);
            return true;
        } catch exception($e){
            return false;
            exit;
        }
    }

    public function localizarTitular( $id ){
        $sql = "SELECT * FROM contas where id = :id";
        $cmd = $pdo->prepare($sql);
        $cmd->bindValue(":id", $id); // sempre que se coloca dois pontos nas variáveis, indica o bindValue

        $cmd->execute();

        if($cmd->rowCOunt() > 0){
            $dados = $cmd->fetch();
            return $dados; // retorna com os dados 
        }else{
            return array(); //retorna array vazio
        }
    }
}