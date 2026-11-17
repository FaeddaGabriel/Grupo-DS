<table border="1"> 
    @foreach($nomeUsuario as $n) 
    <tr> 
        <td> 
            {{$n->idUsuario}} 
        </td>

        <td> 
            {{$n->nomeUsuario}} 
        </td> 
    </tr> 
    @endforeach 
</table>