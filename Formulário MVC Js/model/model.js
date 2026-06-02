//Model é a fase em que os dados são guardados e manipulados.
//O objetivo do Model é manipular dados que o controller enviou.
class UserModel {
    constructor(name, senha) {
        this.name = name;
        this.senha = senha;
        //"this.name" significa que o nome foi guardado dentro do objeto, com o mesmo se aplicando ao "this.senha"
    }

    validarNome(){
        if(this.name.trim().length === 0){
            return "Campo Vazio";
        }
        else if(this.name.length < 3){
            return "Nome muito pequeno";
        }
        else if( 
        this.name.includes("@") ||
        this.name.includes("#") ||
        this.name.includes("$") ||
        this.name.includes("%") ||
        this.name.includes("&") ||
        this.name.includes("*")
    )
       {
            return "Nome inválido";
        }
        return "Nome válido";
    }

    validarSenha(){
        if(this.senha.trim().length === 0){
            return "Campo Vazio";
        }
        else if(this.senha.length < 3){
            return "Senha muito pequena ";
        }
        else if( 
        this.senha.includes("@") ||
        this.senha.includes("#") ||
        this.senha.includes("$") ||
        this.senha.includes("%") ||
        this.senha.includes("&") ||
        this.senha.includes("*")
    ){
            return "Senha válida";
        }
        return "Senha inválida";
    }


}
