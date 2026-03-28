@extends('layouts/main')

<div class="container mt-4">
    <h2>Mostrar la informacion de: {{  $item->name}}</h2>
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <table class="table table-sm text-center">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>{{ $item->ID }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <a href="{{ route ('index') }}" class="btn btn-secondary mt-4">Cancelar</a>
                </div>
            </div>
        </div>
    </div>
</div>
