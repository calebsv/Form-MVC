<?php

require "model/model.php";
require "view/view.php";
require "controller/control.php";

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário MVC</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-indigo-950">

    <form method="post" class="flex justify-center items-center min-h-screen" id="Form" autocomplete="off">
        <div class="w-[450px] bg-white p-8 rounded-lg shadow-lg">
            <h1 class="font-bold text-center text-2xl">Formulário</h1>

            <div class="flex flex-col">
                <label for="name" class="font-bold mt-5">Usuário</label>
                <input type="text" class="mt-2 w-full p-3 border-2 solid border-blue-500 rounded-lg ring-2" id="name" name="name">

                <label for="name" class="mt-5 font-bold">Senha</label>
                <input type="password" class="mt-2 w-full p-3 border-2 solid border-blue-500 rounded-lg ring-2"
                    id="senha" name="senha">

                <button type="submit"
                    class="w-full bg-sky-700 text-white cursor-pointer hover:bg-sky-800 transition duration-300 ease-in-out rounded-lg mt-5 p-3 font-bold">Enviar</button>
            </div>

            <p id="message" class="text-black text-lg text-center font-bold"><?= $message ?></p>
        </div>
    </form>
</body>

</html>