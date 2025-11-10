@extends('app.bootstrap.template')

@section('content')
<div class="container px-4 py-5" id="custom-cards">
    <h2 class="pb-2 border-bottom text-center">Curriculums</h2>

    {{-- Tres columnas por fila desde pantallas medianas --}}
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
        @foreach($curriculums as $curriculum)
        <div class="col">
            <div class="card shadow-sm h-100 border-0 rounded-4">
                <img class="card-img-top" src="{{ $curriculum -> getPath() }}" data-holder-rendered="true" style="height: 225px; width: 100%; display: block; ">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-primary">
                        {{ $curriculum->nombre }} {{ $curriculum->apellidos }}
                    </h5>
                    <p class="card-text text-muted small mb-3">
                        {{ Str::limit($curriculum->experiencia, 100, '...') }}
                    </p>

                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <div class="btn-group">
                            <a href="{{ route('curriculums.show', $curriculum->id) }}" 
                               class="btn btn-sm btn-outline-primary">
                               Ver
                            </a>
                            <a href="{{ route('curriculums.edit', $curriculum->id) }}" 
                               class="btn btn-sm btn-outline-secondary">
                               Editar
                            </a>
                        </div>
                        <small class="text-body-secondary">
                            {{ $curriculum->nota_media }}/10
                        </small>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection