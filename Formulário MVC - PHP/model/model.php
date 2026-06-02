<?php
//Model é a fase em que os dados são guardados e manipulados.
//O objetivo do Model é manipular dados que o controller enviou. 
class UserModel {
     private $name;

    private $senha;

    public function __construct($name, $senha){

        $this->name = $name;

        $this->senha = $senha;

    }

    public function validarNome(){
        if(strlen(trim($this->name)) == 0){
            return "Campo Vazio";
        }
        else if(strlen(trim($this->name)) < 3){
            return "Nome muito pequeno";
        }
        else if( 
        str_contains($this->name,"@") ||
            str_contains($this->name,"#") ||
            str_contains($this->name,"$") ||
            str_contains($this->name,"%") ||
            str_contains($this->name,"&") ||
            str_contains($this->name,"*")
    )
       {
            return "Nome inválido";
        }
        return "Nome válido";
    }

    public function validarSenha(){
        if(strlen(trim($this->senha)) == 0){
            return "Campo Vazio";
        }
        else if(strlen(trim($this->senha)) < 3){
            return "Senha muito pequena ";
        }
        else if( 
            str_contains($this->name,"@") ||
            str_contains($this->name,"#") ||
            str_contains($this->name,"$") ||
            str_contains($this->name,"%") ||
            str_contains($this->name,"&") ||
            str_contains($this->name,"*")
       
    ){
            return "Senha válida";
        }
        return "Senha inválida";
    }


}
?>
