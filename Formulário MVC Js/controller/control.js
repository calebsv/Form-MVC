//Faz a comunicação entre o Model e o View
const form = document.getElementById("Form");
const name = document.getElementById("name");
const pass = document.getElementById("senha");
const view = new UserView();

form.addEventListener("submit", (event) => {
    event.preventDefault();

    const user = new UserModel(
        name.value,
        pass.value
    );

    const resultadoNome = user.validarNome();
    const resultadoSenha = user.validarSenha();

    view.exibirMensagem(
        resultadoNome + " | " +
        resultadoSenha
    );
});