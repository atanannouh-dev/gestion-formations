<div>
   @props(['users'])
   <table border='1'>
    <tr>
        <th>id</th>
        <th>nom</th>
        <th>metier</th>
    </tr>
    
        @foreach ($users as $user)
            
       <tr>
        <td>{{$user['id']}}</td>
        <td>{{$user['nom']}}</td>
        <td>{{$user['profitional']}}</td> </tr>
        @endforeach
    
   </table>
</div>