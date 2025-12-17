<div>
    <div class="card">
        <div class="card-header">
            <input id="search" name="search" wire:model="search" class="form-control" placeholder="Ingrese nombre o correo de un usuario">
        </div>
    @if($users->count())
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Opciones</th>
                        <th>Cedula</th>
                        <th>Id Vendedor</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($asesores as $user)
                        <tr>
                            <td>{{$user->zona}}</td>
                            <td>{{$user->cedula}}</td>
                            <td>{{$user->nombre}}</td>
                            <td>{{$user->email}}</td>
                            <td>{{$user->telefono}}</td>
                            <td width="10px">
                                <a class="btn btn-primary" href="{{route('admin.users.edit', $user)}}">Editar</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{$users->links()}}
        </div>
    @else
        <div class="card-body">
            No hay registros
        </div>
    @endif
    </div>
</div>
