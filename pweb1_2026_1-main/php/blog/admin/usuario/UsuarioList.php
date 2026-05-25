<?php
include '../header.php';
include_once "../database/db.class.php";

$db = new db('usuario');

if(!empty($_GET['id'])){
    $db->destroy(id: $_GET['id']);
}

if (!empty($_POST)) {
    // var_dump($_POST);
    //exit;
    $dados = $db->search($_POST);
} else {
    $dados = $db->all();
}

?>
<div class="row">
    <form action="usuarioList.php" method="post">
    <div class="row">sario</h3>
            <div class="col-2">
                <label for="nome">Tipo</label>
                <select name="tipo" class="form-select">
                    <option value="nome">Nome</option>
                    <option value="telefone">telefono</option>
                    <option value="email">email</option>
                </select>
            </div>
        <div class="col-5">
            <label for="valor">valor</label>
            <input type="text" name="valor" placeholder="pesquisar..."class="formulario">
        </div>
        <div class="col-5">
            <button type="submit" class="btn btn-primary">Buscar</button>
            <a href="./UsuarioForm.php" class="btn btn-sucess">novo</a>
        </div>
        </div>
    </form>
</div>


<div class="row mt-4">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Nome</th>
                <th scope="col">Telefone</th>
                <th scope="col">Email</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($dados as $item) {
                echo "<tr>
                <th scope='row'>$item->id</th>
                <td>$item->nome</td>
                <td>$item->telefone</td>
                <td>$item->email</td>
                                <td><a
                    class='btn btn-warning' titles='Excluir' 
                href'./UsuarioForm.php?id=$item->id'>Editar</a>>
                </td>
                <td><a
                    class='btn btn-danger' titles='Excluir' 
                    onclick='return confirm(\"Deseja excluir?????\")'
                href'./UsuarioList.php?id=$item->id'>Deletar</a>></td>
            </tr>";
            }
            ?>
        </tbody>
    </table>
</div>



<?php
include '../footer.php';
?>