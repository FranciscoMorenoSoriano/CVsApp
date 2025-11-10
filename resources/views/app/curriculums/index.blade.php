@extends('app.bootstrap.template')

@section('content')

<div class="modal fade" id="destroyModal" tabindex="-1" aria-labelledby="destroyModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="destroyModalLabel">Confirmar el borrado del curriculum</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="destroyModalContent"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button form="form-delete" type="submit" class="btn btn-primary">Borrar</button>
      </div>
    </div>
  </div>
</div>

<hr>

<table class="table table-hover">
  <thead>
    <tr>
        <th>#</th>
        <th>Nombre</th>
        <th>Apellidos</th>
        <th>Correo</th>
    </tr>
  </thead>
  <tbody>
    @foreach($curriculums as $curriculum)
        <tr>
            <td>{{ $curriculum->id }}</td>
            <td>{{ $curriculum->nombre }}</td>
            <td>{{ $curriculum->apellidos }}</td>
            <td>{{ $curriculum->correo }}</td>
            <td>
                <a href="{{ route('curriculums.show', $curriculum->id) }}" class="btn btn-success btn-sm">Ver</a>
                <a href="{{ route('curriculums.edit', $curriculum->id) }}" class="btn btn-warning btn-sm text-white">Editar</a>
                <a 
                class="btn btn-danger btn-sm" 
                data-bs-toggle="modal" 
                data-bs-target="#destroyModal"
                data-href="{{ route('curriculums.destroy', $curriculum->id)}}" 
                data-peinado="{{ $curriculum->nombre }}">Borrar</a>
            </td>
        </tr>
    @endforeach
  </tbody>
  <tfoot>
    <tr>
        <th colspan="3">Número de curriculums:</th>
        <th>{{ count($curriculums) }}</th>
    </tr>
  </tfoot>
</table>

<form action="" method="post" id="form-delete">
    @csrf
    @method('delete')

  </form>


@endsection