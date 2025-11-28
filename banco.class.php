<?php
class Banco{

    public function conectar(){
        try{
            $dbname = "mysql:dbname=caixaeletronico; host:localhost";
            $dbUser = "root";
            $dbPass = "";
           $this->pdo = new PDO($dbname, $dbUser, $dbPass);
            return true;

        } catch (exception $e){
            return false;
            exit;
        }
    }

    public function localizarTitular( $id ){
        $sql = "SELECT * FROM contas where id = :id";
        $sql = $this->pdo->prepare($sql);
        $sql->bindValue(":id", $id); // sempre que se coloca dois pontos nas variáveis, indica o bindValue

        $sql->execute();

        if($sql->rowCount() > 0){
            $dados = $sql->fetch();
            return $dados; // retorna com os dados 
        }else{
            $dados = array(); //retorna array vazio
        }
        return $dados;
    }
}