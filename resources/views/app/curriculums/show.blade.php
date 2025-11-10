

@extends('app.bootstrap.template')

@section('content')

            {{-- Datos personales y profesionales --}}
                    <h2>
                        {{ $curriculum->nombre }} {{ $curriculum->apellidos }}
                    </h2>
                    <p class="lead">
                        <img src="{{ $curriculum -> getPath() }}" width="20%">
                    </p>

                    <p><strong> Correo:</strong> 
                        <a href="mailto:{{ $curriculum->correo }}">{{ $curriculum->correo }}</a>
                    </p>
                    <p><strong> Teléfono:</strong> {{ $curriculum->telefono }}</p>
                    <p><strong> Fecha de nacimiento:</strong> 
                        {{ \Carbon\Carbon::parse($curriculum->fecha_nacimiento)->format('d/m/Y') }}
                    </p>
                    <p><strong> Nota media:</strong> {{ $curriculum->nota_media }}</p>

                    <hr>

                    <div>
                        <h4> Formación</h4>
                        <p>{{ $curriculum->formacion }}</p>
                    </div>

                    <div>
                        <h4> Experiencia</h4>
                        <p >{{ $curriculum->experiencia }}</p>
                    </div>

                    <div class="mb-4">
                        <h4 >Habilidades</h4>
                        <p >{{ $curriculum->habilidades }}</p>
                    </div>

                    <div>
                        </a>
                        <a href="{{ route('main') }}" class="btn btn-secondary">
                             Volver
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
