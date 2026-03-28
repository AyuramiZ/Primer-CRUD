@extends('layouts/main')

@section('content')
    <div class="container mt-4">
        <h2>Registro de Personas</h2>
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <a class="btn btn-primary" href="{{ route ('create') }}" role ="button">
                            <i class="fa-solid fa-plus"></i>Agregar</a>
                            <hr>
                            <table class="table table-sm table-bordered text-center">
                                <thead>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Correo</th>
                                    <th>Opciones</th>
                                </thead>
                                <tbody>
                                    @forelse ($items as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>
                                            <form action="{{ route('destroy', $item->id) }}" method="post">
                                                @csrf
                                                @method('DELETE')
                                            <a href="{{ route('show', $item->id) }}" class="btn btn-info">
                                                <i class="fa-solid fa-table-list"></i>Mostrar</a>
                                            <a href="{{ route('edit', $item->id) }}" class="btn btn-warning">
                                                <i class="fa-solid fa-pen-to-square"></i>Editar</a>
                                            <button class="btn btn-danger">
                                                <i class="fa-solid fa-trash-can"></i>Borrar</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td>No se encuentras datos en la tabla...</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-end">
                                {{ $items->links() }}
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
