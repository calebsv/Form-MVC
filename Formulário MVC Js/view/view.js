//A View controla todos os elementos da tela.
class UserView {
    constructor() {
        this.msg = document.getElementById("message");
    }

    exibirMensagem(texto){
        this.msg.textContent = texto;   
    }   
}