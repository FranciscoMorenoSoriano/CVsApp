@extends('app.bootstrap.template')

@section('content')

<form action="{{ route('curriculums.update',$curriculum->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('put')
    <div class="espacio">
        <label for="nombre">Nombre:</label>
        <input class="form-control" minlength="2" maxlength="60" required id="nombre" name="nombre" placeholder="Nombre del alumno" value="{{old('nombre', $curriculum->nombre)}}" type="text">
    </div>
    <div class="espacio">
        <label for="apellidos">Apellidos:</label>
        <input class="form-control" minlength="3" maxlength="150" required id="apellidos" name="apellidos" placeholder="Apellidos del alumno" value="{{old('apellidos', $curriculum->apellidos)}}" type="text">
    </div>
    <div class="espacio">
        <label for="telefono">Telefono:</label>
        <input class="form-control" minlength="3" maxlength="15" required id="telefono" name="telefono" placeholder="Telefono del alumno" value="{{old('telefono', $curriculum->telefono)}}" type="text">
    </div>
    <div class="espacio">
        <label for="correo">correo:</label>
        <input class="form-control" minlength="3" maxlength="60" required id="correo" name="correo" placeholder="Correo del alumno" value="{{old('correo', $curriculum->correo)}}" type="email">
    </div>
    <div class="espacio">
        <label for="fecha_nacimiento">Fecha de nacimiento:</label>
        <input class="form-control" required id="fecha_nacimiento" name="fecha_nacimiento" placeholder="Fecha de nacimiento del alumno" value="{{old('fecha_nacimiento', $curriculum->fecha_nacimiento)}}" type="date">
    </div>
    <div class="espacio">
        <label for="nota_media">Nota media:</label>
        <input class="form-control" step="0.01" min="0" max="10" required id="nota_media" name="nota_media" placeholder="Nota media del alumno" value="{{old('nota_media', $curriculum->nota_media)}}" type="number">
    </div>
    <div class="espacio">
        <label for="experiencia">experiencia:</label>
        <textarea class="form-control" minlength="50" required id="experiencia" name="experiencia" placeholder="experiencia del alumno" cols="60" rows="8" >{{old('experiencia', $curriculum->experiencia)}}</textarea>
    </div>
    <div class="espacio">
        <label for="formacion">formacion:</label>
        <textarea class="form-control" minlength="30" required id="formacion" name="formacion" placeholder="formacion del alumno" cols="60" rows="8" >{{old('formacion', $curriculum->formacion)}}</textarea>
    </div>
    <div class="espacio">
        <label for="habilidades">habilidades:</label>
        <textarea class="form-control" minlength="20" required id="habilidades" name="habilidades" placeholder="habilidades del alumno" cols="60" rows="8" >{{old('habilidades', $curriculum->habilidades)}}</textarea>
    </div>

     @if($curriculum->fotografia != null)
    <div class="espacio">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="true" name="deleteImage" id="deleteImage">
            <label class="form-check-label" for="deleteImage">
                Delete image
            </label>
        </div>
        <img src="{{$curriculum->getPath() }}" width="200px">
    </div>
    @endif
    <div class="espacio">
        <label for="fotografia">Picture of the hairstyle:</label>
        <input class="form-control"  id="fotografia" name="fotografia" type="file">

    </div>
    <div class="espacio">
        <input class="btn btn-primary" value="Editar curriculum" type="submit">
    </div>
</form>

@endsection