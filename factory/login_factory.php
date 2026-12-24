<?php 
class LoginFactory
{
    public function createFromRequest(array $data): Login
    {
        $login = new Login();
        // los nombres que estan en el data son los nombre que tiene la propiedad de name en el formulario
        $login->username = $data['username'] ?? ''; // esta es una asignacion
        $login->password = $data['password'] ?? ''; // esta es una asignacion
        return $login;
    }
}

?>